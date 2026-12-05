# Skema Database

Seluruh tabel menggunakan primary key **ULID** (`char26`) kecuali tabel bawaan Laravel (users/sessions/cache/jobs) yang memakai tipe standar. Migrasi diberi prefiks tanggal `2026_01_01_0000NN` agar urut.

## Diagram Relasi (ringkas)

```
departments ──< employees ──< employee_schedules >── shifts
                    │                  │
                    │                  └── work_locations
                    │
                    ├──< attendances ──< attendance_events
                    └──< leave_requests
users (auth) ── employee_id (opsional) ; corrected_by → users
notifications, holidays, settings, audit_logs  (pendukung)
```

## Tabel

### users (`0001_01_01_000000`)
- `id`, `name`, `email`, `password`, `employee_number` (unik, nullable), `employee_id` (char26, nullable), `role` (enum: super_admin|hrd|supervisor|employee), `is_active`, `last_login_at`, timestamps.

### departments (`000001`)
- `id`, `department_name`, `is_active`, timestamps.

### positions (`000002`)
- `id`, `position_name`, `is_active`, timestamps.

### work_locations (`000003`)
- `id`, `location_name`, `address`, `latitude` decimal(10,7), `longitude` decimal(10,7), `allowed_radius_meters` (default 100), `max_gps_accuracy_meters` (default 50), `is_active`, timestamps.

### employees (`000004`)
- `id`, `user_id` (nullable), `employee_number` (unik), `full_name`, `email`, `phone`, `department_id`, `position_id`, `employment_status` (default active), `photo_path`, timestamps.

### shifts (`000005`)
- `id`, `shift_name`, `start_time` time, `end_time` time, `late_tolerance_minutes` (default 10), `checkin_open_minutes` (default 120), `checkout_grace_minutes` (default 60), `is_overnight`, `is_active`, timestamps.

### employee_schedules (`000006`)
- `id`, `employee_id`, `shift_id`, `work_location_id`, `work_date` date, `start_at` datetime, `end_at` datetime, `schedule_status` (scheduled|completed|cancelled), timestamps.
- Index: `(employee_id, work_date)`, `(work_date, schedule_status)`.

### attendances (`000007`)
- `id`, `employee_id`, `schedule_id`, `work_date` date.
- Check-in: `check_in_at`, `check_in_latitude/longitude`, `check_in_accuracy`, `check_in_distance_meters`, `check_in_photo_path`.
- Check-out: `check_out_at`, `check_out_latitude/longitude`, `check_out_accuracy`, `check_out_distance_meters`, `check_out_photo_path`.
- `attendance_status` (present|late|permission|sick|leave|absent|incomplete|pending_review), `late_minutes`, `work_duration_minutes`, `review_status`, `notes`, `corrected_by` → users, `corrected_at`, timestamps.
- Index: `(employee_id, work_date)`, `work_date`.

### attendance_events (`000008`)
- `id`, `attendance_id`, `employee_id`, `event_type` (check_in|check_out), `event_at`, `latitude`, `longitude`, `gps_accuracy`, `distance_meters`, `photo_path`, `result`, `idempotency_key` (nullable, untuk idempotency), timestamps.

### leave_requests (`000009`)
- `id`, `employee_id`, `leave_type` (cuti|sakit|izin), `start_date`, `end_date`, `duration_days`, `reason`, `attachment_path`, `approval_status` (pending|approved|rejected), `approved_by`, `approved_at`, timestamps.

### holidays (`000010`)
- `id`, `holiday_name`, `holiday_date`, timestamps.

### notifications (`000011`)
- `id`, `user_id`, `title`, `body`, `read_at`, timestamps.

### audit_logs (`000012`)
- `id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `changes` (json), timestamps.

### settings (`000013`)
- `id`, `key` (unik), `value`, timestamps.

## Enum

| Enum | Nilai |
| --- | --- |
| Role | super_admin, hrd, supervisor, employee |
| AttendanceStatus | present, late, permission, sick, leave, absent, incomplete, pending_review |
| AttendanceEventType | check_in, check_out |
| ScheduleStatus | scheduled, completed, cancelled |
| LeaveType | cuti, sakit, izin |
| ApprovalStatus | pending, approved, rejected |

## Catatan

- `work_date` adalah kolom `date`. Pada SQLite nilai tersimpan sebagai `YYYY-MM-DD HH:MM:SS`; gunakan `whereDate()` agar perbandingan konsisten lintas database.
- Foto selfie & lampiran disimpan privat (bukan direktori publik) melalui `PhotoStorageInterface`.