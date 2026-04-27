# Dokumentasi Instalasi & Konfigurasi PPDB App

## 1. Spesifikasi Sistem
- **OS**: Linux (Ubuntu/Debian)
- **Bahasa Pemrograman**: PHP 8.4
- **Framework**: Laravel 12
- **Database**: PostgreSQL
- **Frontend/Admin**: FilamentPHP v3 + Tailwind CSS
- **Asset Bundler**: Vite (membutuhkan Node.js v20+, saat ini terinstall Node.js v22)

## 2. Fitur Utama (Saat Ini)
- **Admin Panel**: Dashboard admin yang siap pakai.
- **Access Control (ACL)**: Menggunakan Filament Shield (Spatie Permission).
  - **Role Super Admin**: Akses penuh.
  - **Role Panitia Input**: (Belum dikonfigurasi resources-nya).
  - **Role Panitia Verifikator**: (Belum dikonfigurasi resources-nya).

## 3. Langkah Instalasi (Localhost)

### A. Persiapan Lingkungan
Pastikan module PHP lengkap dan PostgreSQL berjalan.
```bash
# Install PHP 8.4 dan Ekstensi
sudo apt install php8.4 php8.4-cli php8.4-pgsql php8.4-zip php8.4-gd ...

# Install Node.js v22 (PENTING untuk Vite 7)
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -
sudo apt install -y nodejs
```

### B. Konfigurasi Project
1. Clone atau masuk ke direktori project.
2. Install dependensi PHP:
   ```bash
   composer install
   ```
3. Install dependensi JS & Build Assets:
   ```bash
   npm install
   npm run build
   ```
4. Setup `.env`:
   - Copy `.env.example` ke `.env`.
   - Set database driver ke `pgsql`.
   - Set `APP_URL=http://localhost:8000` (PENTING agar aset CSS ter-load dengan benar).
5. Generate Key & Migrasi Database:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```
   *Perintah `migrate --seed` akan menjalankan `RoleSeeder` dan `AdminSeeder`. Perintah `storage:link` wajib dijalankan agar file/gambar yang diupload bisa diakses.*

## 4. Akses Aplikasi
Jalankan server development:
```bash
php artisan serve
```

Buka browser:
- **URL**: [http://localhost:8000/admin](http://localhost:8000/admin)
- **Email Pevill**: `admin@example.com`
- **Password**: `password`

## 5. Troubleshooting Aset (CSS Hilang)
Jika tampilan Admin berantakan (CSS hilang):
1. Pastikan Node.js versi 22+.
2. Jalankan `npm run build`.
3. Pastikan `APP_URL` di `.env` ada port-nya (misal `:8000`).
4. Jalankan:
   ```bash
   php artisan optimize:clear
   php artisan filament:upgrade
   ```
