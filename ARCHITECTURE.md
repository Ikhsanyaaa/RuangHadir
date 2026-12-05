# Arsitektur Aplikasi

RuangHadir adalah aplikasi monolit Laravel 13 dengan dua area utama: **PWA Karyawan** dan **Dashboard Admin**, dipisahkan lewat middleware role.

## Lapisan

```
HTTP (Controllers)  →  Services (domain)  →  Eloquent Models  →  Database
                                   │
                                   ├── AuditService (audit log)
                                   └── PhotoStorageInterface (foto privat)
```

### Controllers (`app/Http/Controllers`)
- `Auth/*` — login, lupa password.
- `Employee/*` — dashboard, attendance (check-in/out), history, schedule, leave, profile.
- `Admin/*` — dashboard, employees, departments, positions, shifts, locations, users, schedules, attendance (koreksi), leave (approve/reject), reports, audit logs, settings.
- `HomeController` — redirect sesuai role.

### Services (`app/Services`)
- `AttendanceService` — check-in/out, validasi GPS & swafoto, perhitungan keterlambatan, idempotency, pencatatan event + audit.
- `SchedulingService` — pembuatan jadwal, perhitungan `start_at`/`end_at` (mendukung shift overnight).
- `LeaveService` — pengajuan & persetujuan cuti.
- `ReportingService` — statistik dashboard, tren mingguan, filter laporan, ringkasan bulanan.
- `Reporting/ExcelReportService` — ekspor `.xlsx` via PhpSpreadsheet.
- `AuditService` — pencatatan audit.
- `Storage/PhotoStorageInterface` + `LocalPrivatePhotoStorage` — penyimpanan foto privat.

### Models (`app/Models`)
Semua model domain memakai ULID (`HasUlids`). Enum dipakai sebagai cast pada kolom status/role.

### Enums (`app/Enums`)
Role, AttendanceStatus, AttendanceEventType, ScheduleStatus, LeaveType, ApprovalStatus.

## Routing

- `routes/web.php` — seluruh rute HTTP; grup `employee.*` (middleware `auth`,`employee`) dan `admin.*` (middleware `auth`,`admin`).
- `routes/console.php` — penjadwalan `attendance:reconcile` tiap 30 menit.

### Middleware
Didaftarkan di `bootstrap/app.php`: alias `admin` dan `employee` untuk pembatasan akses berbasis role.

## Frontend

- **CSS** — Tailwind v4 dengan token desain warisan Sulawesi di `resources/css/` (`design-tokens`, `components`, `employee`, `admin`, `app`).
- **JS** — `resources/js/app.js` (bootstrap), `resources/js/employee/attendance.js` (Geolocation API, MediaDevices untuk swafoto, idempotency key).
- **PWA** — `public/manifest.json`, `public/service-worker.js`, ikon di `public/icons/`.
- **Charts** — Chart.js; kalender jadwal memakai FullCalendar; notifikasi memakai SweetAlert2.

## Penanganan Kesalahan

`App\Exceptions\AttendanceException` membawa pesan (Bahasa Indonesia) dan kode HTTP opsional (mis. 409 konflik) untuk pelanggaran aturan absensi.

## Pengujian

- `tests/Concerns/BuildsAttendanceWorld.php` — factory dunia (employee, location, shift, schedule, admin).
- `tests/Feature/*` — Auth, Attendance, Leave, Scheduling, Report, EmployeeAccess.
- Database: SQLite in-memory (`phpunit.xml`).