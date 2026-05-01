# Panduan Instalasi dan Update di VPS (Git-based)

Panduan ini menjelaskan cara melakukan instalasi awal dan alur kerja pembaruan aplikasi PPDB di VPS menggunakan metode `git pull` dari repositori GitHub.

## 1. Prasyarat Sistem
Pastikan VPS Anda sudah terinstall:
- PHP 8.2 atau lebih baru
- MySQL 8.0 atau MariaDB 10.4+
- Composer
- Node.js & NPM
- Git
- Web Server (Nginx atau Apache)

## 2. Instalasi Awal (First Time Setup)

1. **Clone Repositori**
   ```bash
   cd /var/www
   git clone https://github.com/sutrisnoetseul21/spmb-multi-schooll.git ppdb-app
   cd ppdb-app
   ```

2. **Install Dependensi PHP**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

3. **Install Dependensi Frontend**
   ```bash
   npm install
   npm run build
   ```

4. **Konfigurasi Environment**
   ```bash
   cp .env.example .env
   nano .env
   ```
   *Sesuaikan parameter berikut di dalam `.env`:*
   - `APP_URL=http://ip-vps-anda` atau `https://domainanda.com`
   - `DB_DATABASE=nama_db`
   - `DB_USERNAME=user_db`
   - `DB_PASSWORD=password_db`

5. **Generate App Key**
   ```bash
   php artisan key:generate
   ```

6. **Migrasi Database**
   ```bash
   php artisan migrate --force
   ```

7. **Storage Link**
   ```bash
   php artisan storage:link
   ```

8. **Set Izin Folder (Permissions)**
   ```bash
   sudo chown -R www-data:www-data storage bootstrap/cache
   chmod -R 775 storage bootstrap/cache
   ```

## 3. Alur Kerja Pembaruan (Workflow Update)

Gunakan langkah-langkah ini setiap kali Anda telah melakukan perubahan di lingkungan lokal/development dan ingin menerapkannya di VPS:

1. **Pull Perubahan Terbaru**
   ```bash
   git pull origin main
   ```

2. **Update Dependensi (Opsional)**
   *Lakukan jika ada perubahan di composer.json atau package.json:*
   ```bash
   composer install --no-dev --optimize-autoloader
   npm install
   npm run build
   ```

3. **Jalankan Migrasi Database**
   *Penting jika ada penambahan tabel atau kolom baru:*
   ```bash
   php artisan migrate --force
   ```

4. **Bersihkan Cache & Optimasi**
   ```bash
   php artisan optimize
   php artisan view:clear
   php artisan config:clear
   ```

## 4. Tips Tambahan
- **Artisan Serve vs Nginx**: Untuk produksi, disarankan menggunakan Nginx/Apache daripada `php artisan serve`.
- **Queue Worker**: Jika menggunakan fitur yang memerlukan background process (seperti kirim email massal), jalankan worker:
  ```bash
  php artisan queue:work --daemon
  ```
- **Cron Job**: Tambahkan scheduler ke crontab VPS:
  ```bash
  * * * * * cd /path-ke-app && php artisan schedule:run >> /dev/null 2>&1
  ```
