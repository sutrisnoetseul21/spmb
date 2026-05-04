# 03 — Panduan Menjalankan di Lokal

## Prasyarat

- PHP 8.2+
- Composer
- Node.js & npm
- MySQL
- Google Cloud Console Project (sudah dibuat)

---

## Langkah 1: Install Dependency

```bash
# PHP dependencies (termasuk laravel/socialite)
composer install

# Node dependencies (Tailwind, Alpine, Vite)
npm install
```

---

## Langkah 2: Konfigurasi `.env`

Pastikan isi `.env` sudah seperti ini:

```env
APP_URL=http://localhost:8000

GOOGLE_CLIENT_ID=xxxx.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-xxxx
GOOGLE_REDIRECT_URL=http://localhost:8000/auth/google/callback
```

---

## Langkah 3: Jalankan Migrasi

> ⚠️ **PERHATIAN**: Jalankan migration hanya sekali. Jika sudah dijalankan sebelumnya, skip langkah ini.

```bash
# Cek dulu apakah kolom google_id sudah ada di tabel students
php artisan migrate:status

# Jika migration 2026_05_04_020910 belum dijalankan:
php artisan migrate --path=database/migrations/2026_05_04_020910_add_google_auth_to_students_table.php
```

---

## Langkah 4: Buat Storage Link

```bash
php artisan storage:link
```

---

## Langkah 5: Build Aset

```bash
npm run build
```

---

## Langkah 6: Jalankan Server

```bash
php artisan serve
```

Akses di browser: `http://localhost:8000`

---

## Langkah 7: Konfigurasi Google Cloud Console (Lokal)

1. Buka [console.cloud.google.com](https://console.cloud.google.com)
2. Pilih project → **APIs & Services** → **Credentials**
3. Klik nama OAuth Client ID Anda
4. Di bagian **Authorized JavaScript origins**, tambahkan:
   ```
   http://localhost:8000
   ```
5. Di bagian **Authorized redirect URIs**, tambahkan:
   ```
   http://localhost:8000/auth/google/callback
   ```
6. Klik **Save**

---

## Uji Coba

1. Buka `http://localhost:8000/login-siswa`
2. Klik **Masuk dengan Google**
3. Pilih akun Google
4. Jika email belum terdaftar → masuk Dashboard Siswa (menu "Daftar Siswa" aktif)
5. Jika email sudah terdaftar → langsung masuk Dashboard Siswa dengan data lengkap
