<?php

namespace App\Services;

use App\Enums\AttendanceEventType;
use App\Enums\AttendanceStatus;
use App\Enums\ScheduleStatus;
use App\Exceptions\AttendanceException;
use App\Models\Attendance;
use App\Models\AttendanceEvent;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Services\Storage\PhotoStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    public function __construct(
        private PhotoStorageInterface $photos,
        private AuditService $audit,
    ) {}

    /**
     * Haversine distance in meters between two coordinates.
     */
    public static function distanceMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $R = 6371000;
        $toRad = fn (float $d) => $d * M_PI / 180;
        $dLat = $toRad($lat2 - $lat1);
        $dLon = $toRad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos($toRad($lat1)) * cos($toRad($lat2)) * sin($dLon / 2) ** 2;

        return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    public function checkIn(Employee $employee, array $data): array
    {
        $now = now();
        $idempotency = $data['idempotency_key'];

        return DB::transaction(function () use ($employee, $data, $now, $idempotency) {
            // Idempotency: replay of an already-processed request
            if ($idempotency) {
                $existing = AttendanceEvent::where('idempotency_key', $idempotency)
                    ->where('result', 'success')
                    ->first();
                if ($existing && $existing->attendance) {
                    return $this->result('check_in', $existing->attendance, true);
                }
            }

            $schedule = $this->resolveCheckInSchedule($employee, $now);
            if (! $schedule) {
                throw new AttendanceException('Tidak ada jadwal kerja yang berlaku untuk Anda saat ini.');
            }

            $attendance = Attendance::where('schedule_id', $schedule->id)->lockForUpdate()->first();
            if ($attendance && $attendance->hasCheckedIn()) {
                throw new AttendanceException('Anda sudah melakukan absen masuk untuk jadwal ini.', 409);
            }

            $selfiePath = $this->validateAndStoreSelfie($data['selfie'] ?? null);
            $location = $schedule->workLocation;
            $distance = $this->validateGps($location, $data);

            $lateMinutes = 0;
            $status = AttendanceStatus::Present;
            if ($now->greaterThan($schedule->start_at)) {
                $lateMinutes = (int) $schedule->start_at->diffInMinutes($now);
                if ($lateMinutes > $schedule->shift->late_tolerance_minutes) {
                    $status = AttendanceStatus::Late;
                }
            }

            if ($attendance) {
                $attendance->update([
                    'check_in_at' => $now,
                    'check_in_latitude' => $data['latitude'],
                    'check_in_longitude' => $data['longitude'],
                    'check_in_accuracy' => $data['accuracy'],
                    'check_in_distance_meters' => $distance,
                    'check_in_photo_path' => $selfiePath,
                    'attendance_status' => $status,
                    'late_minutes' => $lateMinutes,
                ]);
            } else {
                $attendance = Attendance::create([
                    'employee_id' => $employee->id,
                    'schedule_id' => $schedule->id,
                    'work_date' => $schedule->work_date,
                    'check_in_at' => $now,
                    'check_in_latitude' => $data['latitude'],
                    'check_in_longitude' => $data['longitude'],
                    'check_in_accuracy' => $data['accuracy'],
                    'check_in_distance_meters' => $distance,
                    'check_in_photo_path' => $selfiePath,
                    'attendance_status' => $status,
                    'late_minutes' => $lateMinutes,
                ]);
            }

            AttendanceEvent::create([
                'attendance_id' => $attendance->id,
                'employee_id' => $employee->id,
                'event_type' => AttendanceEventType::CheckIn,
                'event_at' => $now,
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'gps_accuracy' => $data['accuracy'],
                'distance_meters' => $distance,
                'photo_path' => $selfiePath,
                'result' => 'success',
                'idempotency_key' => $idempotency,
            ]);

            $this->audit->log('attendance.check_in', 'Attendance', $attendance->id, null, [
                'status' => $status->value,
                'late_minutes' => $lateMinutes,
            ]);

            return $this->result('check_in', $attendance);
        });
    }

    public function checkOut(Employee $employee, array $data): array
    {
        $now = now();
        $idempotency = $data['idempotency_key'];

        return DB::transaction(function () use ($employee, $data, $now, $idempotency) {
            if ($idempotency) {
                $existing = AttendanceEvent::where('idempotency_key', $idempotency)
                    ->where('result', 'success')
                    ->first();
                if ($existing && $existing->attendance) {
                    return $this->result('check_out', $existing->attendance, true);
                }
            }

            $schedule = $this->resolveCheckOutSchedule($employee, $now);
            if (! $schedule) {
                throw new AttendanceException('Tidak ada jadwal kerja aktif untuk absen keluar saat ini.');
            }

            $attendance = Attendance::where('schedule_id', $schedule->id)->lockForUpdate()->first();
            if (! $attendance || ! $attendance->hasCheckedIn()) {
                throw new AttendanceException('Belum ada catatan absen masuk untuk jadwal ini.', 409);
            }
            if ($attendance->hasCheckedOut()) {
                throw new AttendanceException('Anda sudah melakukan absen keluar untuk jadwal ini.', 409);
            }

            $selfiePath = $this->validateAndStoreSelfie($data['selfie'] ?? null);
            $distance = $this->validateGps($schedule->workLocation, $data);

            $duration = (int) $attendance->check_in_at->diffInMinutes($now);

            $attendance->update([
                'check_out_at' => $now,
                'check_out_latitude' => $data['latitude'],
                'check_out_longitude' => $data['longitude'],
                'check_out_accuracy' => $data['accuracy'],
                'check_out_distance_meters' => $distance,
                'check_out_photo_path' => $selfiePath,
                'work_duration_minutes' => $duration,
            ]);

            AttendanceEvent::create([
                'attendance_id' => $attendance->id,
                'employee_id' => $employee->id,
                'event_type' => AttendanceEventType::CheckOut,
                'event_at' => $now,
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'gps_accuracy' => $data['accuracy'],
                'distance_meters' => $distance,
                'photo_path' => $selfiePath,
                'result' => 'success',
                'idempotency_key' => $idempotency,
            ]);

            $this->audit->log('attendance.check_out', 'Attendance', $attendance->id, null, [
                'work_duration_minutes' => $duration,
            ]);

            return $this->result('check_out', $attendance);
        });
    }

    private function resolveCheckInSchedule(Employee $employee, $now): ?EmployeeSchedule
    {
        $candidates = EmployeeSchedule::with(['shift', 'workLocation'])
            ->where('employee_id', $employee->id)
            ->where('schedule_status', ScheduleStatus::Scheduled)
            ->whereBetween('work_date', [$now->copy()->subDay()->toDateString(), $now->copy()->addDay()->toDateString()])
            ->get();

        $match = null;
        foreach ($candidates as $s) {
            $opensAt = $s->start_at->copy()->subMinutes($s->shift->checkin_open_minutes);
            if ($now->greaterThanOrEqualTo($opensAt) && $now->lessThanOrEqualTo($s->end_at)) {
                if ($match === null || $s->start_at->greaterThan($match->start_at)) {
                    $match = $s;
                }
            }
        }

        return $match;
    }

    private function resolveCheckOutSchedule(Employee $employee, $now): ?EmployeeSchedule
    {
        $candidates = EmployeeSchedule::with(['shift', 'workLocation'])
            ->where('employee_id', $employee->id)
            ->where('schedule_status', ScheduleStatus::Scheduled)
            ->whereBetween('work_date', [$now->copy()->subDay()->toDateString(), $now->copy()->addDay()->toDateString()])
            ->get();

        $match = null;
        foreach ($candidates as $s) {
            $graceEnd = $s->end_at->copy()->addMinutes($s->shift->checkout_grace_minutes);
            if ($now->greaterThanOrEqualTo($s->start_at) && $now->lessThanOrEqualTo($graceEnd)) {
                if ($match === null || $s->start_at->greaterThan($match->start_at)) {
                    $match = $s;
                }
            }
        }

        return $match;
    }

    private function validateGps($location, array $data): float
    {
        if ($location === null) {
            throw new AttendanceException('Lokasi kerja tidak diatur untuk jadwal ini.');
        }
        $lat = $data['latitude'] ?? null;
        $lng = $data['longitude'] ?? null;
        $accuracy = $data['accuracy'] ?? null;

        if ($lat === null || $lng === null) {
            throw new AttendanceException('Koordinat GPS tidak valid.');
        }
        if ($accuracy === null || $accuracy <= 0) {
            throw new AttendanceException('Akurasi GPS tidak valid.');
        }
        if ($accuracy > $location->max_gps_accuracy_meters) {
            throw new AttendanceException("Akurasi GPS terlalu rendah (±{$accuracy} m). Maksimal {$location->max_gps_accuracy_meters} m.");
        }

        $distance = self::distanceMeters((float) $lat, (float) $lng, (float) $location->latitude, (float) $location->longitude);
        if ($distance > $location->allowed_radius_meters) {
            throw new AttendanceException('Anda berada di luar radius kantor (' . round($distance) . ' m). Maksimal ' . $location->allowed_radius_meters . ' m.');
        }

        return round($distance, 2);
    }

    private function validateAndStoreSelfie(?UploadedFile $file): string
    {
        if (! $file || ! $file->isValid()) {
            throw new AttendanceException('Swafoto wajib diambil sebagai bukti kehadiran.');
        }
        $allowed = ['image/jpeg', 'image/webp', 'image/png'];
        if (! in_array($file->getMimeType(), $allowed, true)) {
            throw new AttendanceException('Format swafoto harus JPG, PNG, atau WebP.');
        }
        if ($file->getSize() > 2 * 1024 * 1024) {
            throw new AttendanceException('Ukuran swafoto maksimal 2 MB.');
        }

        return $this->photos->storeSelfie($file);
    }

    private function result(string $type, Attendance $attendance, bool $replayed = false): array
    {
        $verb = $type === 'check_in' ? 'Absen Masuk' : 'Absen Keluar';
        $time = $type === 'check_in' ? $attendance->check_in_at : $attendance->check_out_at;
        $location = $attendance->schedule?->workLocation?->location_name ?? 'kantor';

        return [
            'success' => true,
            'replayed' => $replayed,
            'detail' => $replayed
                ? "{$verb} sudah tercatat sebelumnya pada {$time->format('H:i:s')} WITA."
                : "{$verb} tercatat pada {$time->format('H:i:s')} WITA di {$location}.",
            'redirect' => '/employee/dashboard',
        ];
    }
}