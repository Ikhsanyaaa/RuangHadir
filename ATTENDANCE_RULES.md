# Aturan Absensi

Aturan diimplementasikan di `AttendanceService` dan direkonsiliasi oleh `attendance:reconcile`. Semua waktu memakai zona `Asia/Makassar` (WITA).

## Konfigurasi per Shift

| Field | Default | Fungsi |
| --- | --- | --- |
| `late_tolerance_minutes` | 10 | Toleransi keterlambatan (menit). |
| `checkin_open_minutes` | 120 | Jendela buka absen masuk sebelum `start_at`. |
| `checkout_grace_minutes` | 60 | Grace period absen keluar setelah `end_at`. |
| `is_overnight` | false | Shift melewati tengah malam. |

## Konfigurasi per Lokasi

| Field | Default | Fungsi |
| --- | --- | --- |
| `allowed_radius_meters` | 100 | Radius maksimum dari titik kantor. |
| `max_gps_accuracy_meters` | 50 | Akurasi GPS maksimum yang diterima. |

## Absen Masuk (Check-In)

1. **Jadwal aktif** — karyawan harus punya `employee_schedule` berstatus `scheduled` yang jendelanya mencakup waktu sekarang: `now >= start_at - checkin_open_minutes` dan `now <= end_at`. Jika tidak ada → ditolak.
2. **Swafoto wajib** — file JPG/PNG/WebP, maksimal 2 MB, diambil via kamera.
3. **GPS** — koordinat & akurasi wajib; akurasi ≤ `max_gps_accuracy_meters`; jarak (Haversine) ke lokasi ≤ `allowed_radius_meters`.
4. **Status keterlambatan**:
   - `late_minutes = start_at.diffInMinutes(now)` bila `now > start_at`.
   - Jika `late_minutes > late_tolerance_minutes` → status **Late**, selain itu **Present**.
5. **Idempotency** — `idempotency_key` yang sama mengembalikan hasil lama tanpa duplikasi.
6. **Anti-duplikasi** — check-in kedua untuk jadwal yang sama ditolak (409).

## Absen Keluar (Check-Out)

1. **Jadwal aktif** — `now >= start_at` dan `now <= end_at + checkout_grace_minutes`.
2. **Prasyarat** — sudah ada check-in pada jadwal tersebut (jika belum → 409).
3. **Swafoto & GPS** — validasi sama seperti check-in.
4. **Durasi kerja** — `work_duration_minutes = check_in_at.diffInMinutes(now)`.
5. **Idempotency & anti-duplikasi** — sama seperti check-in.

## Status Kehadiran

| Status | Keterangan |
| --- | --- |
| present | Hadir tepat waktu (dalam toleransi). |
| late | Hadir melewati toleransi keterlambatan. |
| permission | Izin. |
| sick | Sakit. |
| leave | Cuti. |
| absent | Tidak hadir (tanpa keterangan). |
| incomplete | Absen masuk tanpa absen keluar. |
| pending_review | Menunggu koreksi/review. |

## Rekonsiliasi Otomatis

`attendance:reconcile` berjalan tiap 30 menit (`routes/console.php`):
- Absen masuk tanpa absen keluar setelah shift berakhir → **incomplete** (Belum Lengkap).
- Karyawan terjadwal tanpa absen sama sekali setelah shift berakhir → **absent** (Tidak Hadir).

## Koreksi oleh Admin

Admin/HRD dapat mengoreksi catatan absensi (`attendance.correct`); perubahan dicatat di `audit_logs` dan `corrected_by`/`corrected_at`.