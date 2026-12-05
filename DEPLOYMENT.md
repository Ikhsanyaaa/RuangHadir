# Panduan Deployment

## Prasyarat Server

- PHP 8.4+ dengan ekstensi `pdo_pgsql`, `zip`, `gd`, `mbstring`, `bcmath`.
- Composer 2.7+, Node.js 24+ (build aset), PostgreSQL 17+.
- Web server (Nginx/Apache) dengan document root ke `public/`.

## Langkah

1. **Kode & dependensi**
   ```bash
   composer install --no-dev --optimize-autoloader
   npm install && npm run build
   ```

2. **Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan kredensial database. Set `SESSION_SECURE_COOKIE=true`.

3. **Database**
   ```bash
   php artisan migrate --force
   php artisan db:seed --force   # opsional, hanya untuk data awal
   ```

4. **Cache & optimizer**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan event:cache
   ```

5. **Storage & izin**
   - Pastikan direktori `storage/` dan `bootstrap/cache/` writable oleh web server.
   - Direktori foto privat berada di dalam `storage/` (tidak terekspos publik).

6. **Queue & Scheduler**
   ```bash
   # Queue worker (systemd/supervisor)
   php artisan queue:work
   # Scheduler (cron): * * * * * php artisan schedule:work
   ```
   Scheduler menjalankan `attendance:reconcile` tiap 30 menit.

7. **Web server**
   - Document root → `public/`.
   - Izinkan `index.php` sebagai fallback (pretty URLs).

## Nginx (contoh)

```nginx
server {
    listen 80;
    server_name ruanghadir.example.com;
    root /path/to/ruanghadir/public;
    index index.php;

    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
    }
    location ~ /\.(?!well-known).* { deny all; }
}
```

## Verifikasi Pasca-Deploy

```bash
php artisan about
php artisan migrate:status
php artisan schedule:list
curl -I https://ruanghadir.example.com
```

## Rollback

```bash
php artisan migrate:rollback --step=1
php artisan config:clear && php artisan cache:clear
```

## Catatan

- Simpan backup database dan direktori foto secara berkala.
- Jangan pernah commit `.env` atau kredensial ke repositori.