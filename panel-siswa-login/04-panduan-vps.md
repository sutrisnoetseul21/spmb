# 04 — Panduan Deploy di VPS (Produksi)

## Informasi Server

> Sesuaikan dengan konfigurasi VPS Bapak. Contoh domain: `ujispmb.haflaitsolution.my.id`

---

## A. Yang Perlu Diinstall di VPS

### 1. PHP & Ekstensi Wajib

```bash
sudo apt update
sudo apt install -y php8.2 php8.2-fpm php8.2-cli php8.2-mysql \
  php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip \
  php8.2-bcmath php8.2-intl php8.2-redis
```

> **Ekstensi kritis untuk Socialite/Google OAuth:**
> - `php8.2-curl` — untuk request HTTP ke server Google
> - `php8.2-json` — untuk parsing response Google
> - `php8.2-mbstring` — untuk string encoding

### 2. Composer

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### 3. Node.js & npm

```bash
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs
```

### 4. Git

```bash
sudo apt install -y git
```

---

## B. Deploy Kode ke VPS

```bash
# Clone atau pull dari GitHub
cd /var/www/html  # atau direktori web Anda
git clone https://github.com/USERNAME/REPO.git ppdb-app
cd ppdb-app

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Install Node dependencies & build aset
npm install
npm run build

# Set permission
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## C. Konfigurasi `.env` di VPS

```bash
cp .env.example .env
php artisan key:generate
nano .env
```

Ubah bagian berikut di `.env`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://ujispmb.haflaitsolution.my.id

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_vps
DB_USERNAME=user_database_vps
DB_PASSWORD=password_database_vps

# Google OAuth — WAJIB diganti ke domain VPS
GOOGLE_CLIENT_ID=xxxx.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-xxxx
GOOGLE_REDIRECT_URL=https://ujispmb.haflaitsolution.my.id/auth/google/callback
```

---

## D. Konfigurasi Google Cloud Console untuk VPS

> ⚠️ **LANGKAH INI WAJIB** — tanpa ini login Google akan error `redirect_uri_mismatch`

1. Buka [console.cloud.google.com](https://console.cloud.google.com)
2. Pilih project → **APIs & Services** → **Credentials**
3. Klik nama **OAuth 2.0 Client ID** Anda
4. Tambahkan di **Authorized JavaScript origins**:
   ```
   https://ujispmb.haflaitsolution.my.id
   ```
5. Tambahkan di **Authorized redirect URIs**:
   ```
   https://ujispmb.haflaitsolution.my.id/auth/google/callback
   ```
6. Klik **Save**

> 💡 **Tip**: Anda bisa menambahkan LEBIH DARI SATU URI. Jadi tambahkan sekaligus URI localhost dan URI VPS agar bisa dipakai di kedua lingkungan.

---

## E. Jalankan Migrasi di VPS

```bash
# Cek status migrasi dulu
php artisan migrate:status

# Jalankan hanya migration baru (google auth columns)
php artisan migrate --path=database/migrations/2026_05_04_020910_add_google_auth_to_students_table.php

# Atau jalankan semua migration yang belum jalan
php artisan migrate
```

---

## F. Perintah Penting Setelah Deploy

```bash
# Storage link
php artisan storage:link

# Clear & cache config untuk produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Cache queue (jika menggunakan queue)
php artisan queue:restart
```

---

## G. Konfigurasi Nginx (Contoh)

```nginx
server {
    listen 80;
    server_name ujispmb.haflaitsolution.my.id;
    root /var/www/html/ppdb-app/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

Aktifkan HTTPS dengan Certbot:

```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d ujispmb.haflaitsolution.my.id
```

---

## H. Checklist Sebelum Go-Live

- [ ] `APP_ENV=production` dan `APP_DEBUG=false` di `.env`
- [ ] `GOOGLE_REDIRECT_URL` sudah menggunakan domain VPS
- [ ] URI VPS sudah ditambahkan di Google Cloud Console
- [ ] `php artisan config:cache` sudah dijalankan
- [ ] `php artisan storage:link` sudah dijalankan
- [ ] Migration `add_google_auth_to_students_table` sudah dijalankan
- [ ] Uji login Google di domain VPS berhasil
- [ ] Uji form pendaftaran mandiri siswa berfungsi
