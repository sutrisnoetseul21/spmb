# Panduan Instalasi Backup & Restore (Server Baru)

Dokumen ini berisi langkah-langkah teknis untuk mengaktifkan fitur Backup, Restore, dan Export Excel pada aplikasi SPMB di lingkungan server baru.

## 1. Persyaratan Sistem
Pastikan server memiliki ekstensi dan library berikut:
- **PHP 8.2+**
- **PHP Zip Extension** (`php-zip`)
- **MySQL / PostgreSQL Client** (untuk menjalankan `mysqldump` atau `pg_dump`)
- **Owner Folder**: `www-data` (atau user web server yang digunakan)

## 2. Konfigurasi Folder & Izin Akses (PENTING)
Jalankan perintah berikut di terminal server baru Anda untuk memastikan folder yang dibutuhkan tersedia dan memiliki izin akses yang benar:

```bash
# Masuk ke direktori aplikasi
cd /path/to/your/spmb-test

# 1. Buat folder-folder yang dibutuhkan
mkdir -p storage/app/backups/restores
mkdir -p storage/app/backup-temp
mkdir -p storage/framework/cache/laravel-excel

# 2. Atur Kepemilikan (Owner) ke www-data
# Pastikan user Anda (misal: sutris) juga masuk dalam grup www-data
sudo chown -R $USER:www-data storage bootstrap/cache

# 3. Atur Izin Akses (775)
# Folder ini harus bisa ditulisi oleh Web Server (untuk download/upload)
sudo chmod -R 775 storage/app/backups
sudo chmod -R 775 storage/app/backup-temp
sudo chmod -R 775 storage/framework/cache/laravel-excel
```

## 3. Konfigurasi Filesystem
Pastikan file `config/filesystems.php` sudah memiliki disk `backups`:

```php
'backups' => [
    'driver' => 'local',
    'root' => storage_path('app/backups'),
    'throw' => false,
],
```

## 4. Konfigurasi Database (Environment)
Fitur restore membutuhkan kredensial database yang benar di file `.env`. Pastikan `DB_USERNAME` dan `DB_PASSWORD` memiliki izin untuk melakukan `DROP TABLE` dan `CREATE TABLE`.

## 5. Troubleshooting (Masalah Umum)

### Masalah: "Permission Denied" saat Backup DB
- **Penyebab**: Folder `storage/app/backup-temp` tidak bisa ditulisi.
- **Solusi**: Jalankan `sudo chmod -R 775 storage/app/backup-temp`.

### Masalah: "Unable to list contents"
- **Penyebab**: Folder `storage/app/backups` memiliki owner root.
- **Solusi**: Jalankan `sudo chown -R $USER:www-data storage/app/backups`.

### Masalah: "Trix Editor tidak muncul" (Tab Informasi)
- **Penyebab**: Koneksi internet server/client terputus saat memuat CDN.
- **Solusi**: Pastikan file `resources/views/panitia/pengaturan-aplikasi.blade.php` masih memiliki link CDN Trix di bagian `<head>`.

## 6. Perintah Rutin (Opsional)
Jika ingin menjalankan backup otomatis setiap malam, tambahkan ini ke `crontab` server:
```bash
* * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1
```

---
*Dokumentasi ini dibuat pada: 2026-05-10*
