# Solusi Masalah Backup pada Lingkungan Docker

## Masalah: `mysqldump: not found`
Saat menjalankan fitur backup database, sistem mungkin memunculkan error atau peringatan bahwa `mysqldump` tidak ditemukan. Hal ini umum terjadi jika:
1.  Database MySQL/MariaDB berjalan di dalam container Docker.
2.  Aplikasi Laravel berjalan di Host (luar container) atau di container terpisah yang tidak memiliki client database.

## Gejala
- Peringatan merah muncul di halaman Backup & Restore.
- File backup yang dihasilkan berukuran 0 KB atau tidak muncul di riwayat.
- Muncul pesan error "Command not found" di log Laravel.

## Solusi 1: Aplikasi Berjalan di Host (Luar Docker)
Jika Anda menjalankan aplikasi dengan `php artisan serve` di komputer utama, Anda harus menginstal client database di komputer tersebut agar perintah PHP bisa memanggil `mysqldump`.

**Perintah (Ubuntu/Debian/Ubuntu Noble):**
```bash
sudo apt-get update
sudo apt-get install -y mariadb-client
```

## Solusi 2: Aplikasi Berjalan di Container Docker
Jika aplikasi Anda berjalan di dalam container (misal: `docker-setup-app-1`), Anda harus menginstal client database di dalam container tersebut.

**Perintah:**
```bash
# Ganti [NAMA_CONTAINER_APP] dengan nama container aplikasi Anda
docker exec -it [NAMA_CONTAINER_APP] apt-get update
docker exec -it [NAMA_CONTAINER_APP] apt-get install -y mariadb-client
```

## Cara Kerja Backup dengan Docker
Sistem backup ini menggunakan library `spatie/laravel-backup` yang secara teknis melakukan hal berikut:
1.  Membaca konfigurasi `.env` (`DB_HOST`, `DB_PORT`, dll).
2.  Memanggil perintah `mysqldump` atau `mariadb-dump` yang terinstal di lingkungan tempat PHP berjalan.
3.  Menghubungkan ke `DB_HOST` (biasanya `127.0.0.1` jika port di-mapping ke host atau nama service jika dalam network docker) untuk mengambil data.

## Catatan Penting
*   **Keamanan**: Pastikan port database (`3306`) sudah di-mapping dari container ke host jika aplikasi berjalan di luar Docker.
*   **Ukuran File**: File SQL sangat ringan saat dikompresi ke format ZIP. Jangan panik jika ukuran file terlihat kecil (misal: 10-50 KB untuk data awal), itu tandanya kompresi bekerja dengan baik.
*   **Verifikasi**: Selalu coba unduh (download) dan buka file ZIP tersebut secara manual untuk memastikan file `.sql` di dalamnya ada dan berisi data.

---
*Dibuat pada: 11 Mei 2026*
