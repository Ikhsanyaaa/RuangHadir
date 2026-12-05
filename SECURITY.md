# Keamanan

## Autentikasi & Otorisasi

- Login berbasis session Laravel (`Auth`), password di-hash bcrypt.
- Lupa password via `ForgotPasswordController` (token reset).
- Otorisasi berbasis role melalui middleware:
  - `employee` — hanya role `employee`.
  - `admin` — role `super_admin`, `hrd`, `supervisor`.
- Role disimpan di kolom `users.role` (enum `Role`).

## Audit Log

Setiap aksi penting (check-in/out, koreksi, persetujuan cuti, perubahan data) dicatat melalui `AuditService` ke tabel `audit_logs` (user, aksi, objek, perubahan JSON). Admin dapat melihat log di `/admin/audit-logs`.

## Penyimpanan Foto Privat

Foto selfie dan lampiran cuti disimpan di luar direktori publik melalui `PhotoStorageInterface` (`LocalPrivatePhotoStorage`). Akses hanya melalui controller ber-middleware yang memverifikasi kepemilikan/otorisasi (mis. `attendance.photo`, `leave.attachment`).

## Validasi Input

- Semua request divalidasi (Form Request / inline validation).
- Swafoto: tipe MIME (JPG/PNG/WebP) & ukuran maksimal 2 MB.
- GPS: rentang koordinat, akurasi, dan radius divalidasi di `AttendanceService`.

## Idempotency

Check-in/out memakai `idempotency_key` untuk mencegah duplikasi akibat retry jaringan pada PWA.

## CSRF & Session

- Proteksi CSRF aktif pada semua rute POST/PUT/DELETE.
- Session cookie aman (`http_only`, `same_site`), `APP_KEY` wajib di-set.

## Rekomendasi Produksi

- Jalankan di HTTPS; set `SESSION_SECURE_COOKIE=true`.
- Batasi akses direktori foto via konfigurasi web server.
- Simpan `DB_PASSWORD` di secret manager, bukan di VCS.
- Aktifkan rate limiting pada rute login.
- Backup database & direktori foto secara berkala.