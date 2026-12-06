# Matriks Hak Akses (Role-Permission)

Sumber kebenaran tunggal: `app/Support/RolePermissions.php`. Gate didaftarkan di
`AppServiceProvider::boot()`, ditegakkan di rute dengan middleware `can:` dan di
controller dengan `$this->authorize()`, serta dicerminkan di UI dengan `@can`.

## Peran

| Role | Nilai | Keterangan |
| --- | --- | --- |
| Super Admin | `super_admin` | Pemilik sistem; semua hak. |
| HRD | `hrd` | Manajemen data karyawan & organisasi, operasional kehadiran. |
| Supervisor | `supervisor` | Operasional lapangan; tanpa master data & konfigurasi. |
| Karyawan | `employee` | Hanya area karyawan (bukan admin). |

## Matriks

| Ability (Gate) | Super Admin | HRD | Supervisor | Cakupan |
| --- | :---: | :---: | :---: | --- |
| `manageUsers` | ✅ | ❌ | ❌ | Akun login, peran, aktif/nonaktif. |
| `manageEmployees` | ✅ | ✅ | ❌ | Data karyawan (lihat & ubah). |
| `manageOrganization` | ✅ | ✅ | ❌ | Departemen, jabatan, shift, lokasi kerja. |
| `manageSchedules` | ✅ | ✅ | ✅ | Jadwal kerja. |
| `correctAttendance` | ✅ | ✅ | ❌ | Koreksi absensi (audit). |
| `approveLeave` | ✅ | ✅ | ✅ | Setujui/tolak cuti/izin/sakit. |
| `viewAudit` | ✅ | ❌ | ❌ | Log audit. |
| `manageSettings` | ✅ | ❌ | ❌ | Pengaturan sistem. |

Akses baca panel admin (dasbor, daftar kehadiran, persetujuan, laporan, jadwal)
diberikan ke **semua** peran admin oleh middleware `admin`. Ability di atas
membatasi aksi/perubahan lebih lanjut.

## Endpoint & Rute

| Rute | Ability |
| --- | --- |
| `admin.users.*` | `manageUsers` |
| `admin.employees.*` | `manageEmployees` |
| `admin.departments.*`, `admin.positions.*`, `admin.shifts.*`, `admin.locations.*` | `manageOrganization` |
| `admin.schedules.*` | `manageSchedules` |
| `admin.attendance.correct` | `correctAttendance` |
| `admin.leave.approve` / `admin.leave.reject` | `approveLeave` |
| `admin.audit.index` | `viewAudit` |
| `admin.settings.*` | `manageSettings` |

## Issue #1 — Supervisor tidak boleh menonaktifkan Super Admin

- `manageUsers` hanya untuk Super Admin, sehingga Supervisor (dan HRD) ditolak
  HTTP 403 pada `DELETE /admin/users/{user}`.
- `UserController::destroy()` memiliki guard eksplisit (defense in depth):
  menonaktifkan akun Super Admin hanya boleh oleh Super Admin.
- Super Admin tidak dapat menonaktifkan akun sendiri (HTTP 422).
- Tombol aksi pada `admin/users/index.blade.php` disembunyikan bila tidak berizin.

## Catatan & Asumsi

- Tidak ada model "lingkup supervisi" eksplisit (mis. `supervisor_id` pada
  karyawan). Karena itu Supervisor diberi akses **operasional** (jadwal,
  kehadiran, persetujuan, laporan) tanpa perubahan master data — pilihan paling
  aman tanpa memberi hak berlebih. Bila lingkup per-departemen dibutuhkan,
  ini dapat ditambahkan kemudian.
- Tindakan administratif penting dicatat ke `audit_logs` melalui `AuditService`
  (create/update/deactivate pengguna, koreksi absensi, persetujuan cuti).