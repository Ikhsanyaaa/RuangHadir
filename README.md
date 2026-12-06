# RuangHadir

RuangHadir adalah platform manajemen kehadiran (absensi) karyawan yang dibangun dengan Laravel 13. Aplikasi menargetkan perusahaan dengan banyak lokasi kerja dan shift, dengan antarmuka PWA untuk karyawan dan dashboard admin/HRD, mengusung nuansa warisan Sulawesi (motif Lipa', Pinisi).

## Fitur Utama

- **PWA Karyawan** — absen masuk/keluar dengan swafoto, validasi GPS (radius + akurasi), riwayat, jadwal, pengajuan cuti/izin/sakit, dan profil.
- **Dashboard Admin/HRD/Supervisor** — ringkasan kehadiran, pengelolaan karyawan, departemen, posisi, shift, lokasi, jadwal, koreksi absensi, persetujuan cuti, laporan, audit log, dan pengaturan.
- **Aturan absensi** — toleransi keterlambatan, jendela buka absen, grace period keluar, radius & akurasi GPS, rekonsiliasi otomatis ketidakhadiran.
- **Laporan** — filter tanggal/karyawan/departemen/status, ekspor Excel (.xlsx) via PhpSpreadsheet.
- **Keamanan** — role-based access (super_admin, hrd, supervisor, employee), audit log, penyimpanan foto privat, idempotency check-in/out.

## Prasyarat

- PHP 8.4+ (direkomendasikan 8.5), Composer 2.7+
- Node.js 24+ dan npm 11+
- PostgreSQL 17+ (produksi) atau SQLite (testing)
- Ekstensi PHP: `zip`, `pdo_pgsql`, `gd`, `mbstring`

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

## Konfigurasi Lingkungan

Variabel penting pada `.env`:

```
APP_TIMEZONE=Asia/Makassar
APP_LOCALE=id
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ruanghadir
DB_USERNAME=ruanghadir
DB_PASSWORD=...
```

## Akun Demo (seed)

Password untuk semua akun: `password`

| Email | Role |
| --- | --- |
| admin@celebeskarya.id | super_admin |
| hrd@celebeskarya.id | hrd |
| supervisor@celebeskarya.id | supervisor |
| (RH-024 … RH-029) | employee |

## Pengujian

```bash
php artisan test
```

Suite menggunakan SQLite in-memory (lihat `phpunit.xml`).

## Penjadwalan

`routes/console.php` menjadwalkan rekonsiliasi tiap 30 menit:

```bash
php artisan schedule:work
```

## Google Maps (opsional)

Fitur lokasi (lokasi kantor & posisi karyawan) menampilkan peta bila kunci API
diisi. Tanpa kunci, peta menampilkan fallback koordinat.

```env
GOOGLE_MAPS_API_KEY=
GOOGLE_MAPS_MAP_ID=
```

- Aktifkan **Maps JavaScript API** di Google Cloud Console (Geocoding API hanya
  bila diperlukan).
- Batasi kunci berdasarkan **HTTP referrer** (domain aplikasi) dan **API** yang
  digunakan. Jangan commit kunci ke repositori.
- Posisi karyawan diambil dari geolokasi browser/perangkat (dengan persetujuan);
  Google Maps hanya menyediakan peta. Validasi jarak/geofence dilakukan di backend.

## Dokumentasi Lanjutan

- [docs/ACCESS_MATRIX.md](docs/ACCESS_MATRIX.md) — matriks hak akses.
- [DATABASE.md](DATABASE.md) — skema database.
- [ARCHITECTURE.md](ARCHITECTURE.md) — struktur aplikasi.
- [ATTENDANCE_RULES.md](ATTENDANCE_RULES.md) — aturan absensi.
- [SECURITY.md](SECURITY.md) — model keamanan.
- [DEPLOYMENT.md](DEPLOYMENT.md) — panduan deployment.