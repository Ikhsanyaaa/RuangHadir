<?php

namespace App\Console\Commands;

use App\Enums\ApprovalStatus;
use App\Enums\AttendanceStatus;
use App\Enums\ScheduleStatus;
use App\Models\Attendance;
use App\Models\EmployeeSchedule;
use App\Models\LeaveRequest;
use Illuminate\Console\Command;

class ReconcileAbsence extends Command
{
    protected $signature = 'attendance:reconcile {--date= : Tanggal yang direkonsiliasi (Y-m-d)}';

    protected $description = 'Menandai karyawan yang tidak absen setelah shift berakhir sebagai Tidak Hadir, dan absen keluar hilang sebagai Belum Lengkap.';

    public function handle(): int
    {
        $date = $this->option('date') ?: now()->toDateString();
        $now = now();

        $schedules = EmployeeSchedule::with(['attendance', 'shift'])
            ->where('schedule_status', ScheduleStatus::Scheduled)
            ->whereDate('work_date', $date)
            ->where('end_at', '<', $now)
            ->get();

        $absent = 0;
        $incomplete = 0;

        foreach ($schedules as $schedule) {
            $onLeave = LeaveRequest::where('employee_id', $schedule->employee_id)
                ->where('approval_status', ApprovalStatus::Approved)
                ->where('start_date', '<=', $date)
                ->where('end_date', '>=', $date)
                ->exists();

            $attendance = $schedule->attendance;

            if (! $attendance) {
                if ($onLeave) {
                    continue;
                }
                Attendance::create([
                    'employee_id' => $schedule->employee_id,
                    'schedule_id' => $schedule->id,
                    'work_date' => $date,
                    'attendance_status' => AttendanceStatus::Absent,
                ]);
                $absent++;
                continue;
            }

            if ($attendance->check_in_at && ! $attendance->check_out_at) {
                $graceEnd = $schedule->end_at->copy()->addMinutes($schedule->shift->checkout_grace_minutes);
                if ($now->greaterThan($graceEnd) && $attendance->attendance_status !== AttendanceStatus::Incomplete) {
                    $attendance->update(['attendance_status' => AttendanceStatus::Incomplete]);
                    $incomplete++;
                }
            }
        }

        $this->info("Rekonsiliasi {$date}: {$absent} tidak hadir, {$incomplete} belum lengkap.");

        return self::SUCCESS;
    }
}