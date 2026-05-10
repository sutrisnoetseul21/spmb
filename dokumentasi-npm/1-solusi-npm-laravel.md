# Dokumentasi Troubleshoot: Livewire.js ERR_EMPTY_RESPONSE di Nginx Proxy Manager

**Tanggal:** 09 Mei 2026  
**Domain:** spmb.haflaitsolution.my.id  
**Aplikasi:** Laravel + Livewire v3.7.8  

---

## Arsitektur Server

```
Browser → NPM/OpenResty (port 80/443, Docker) → Nginx Host (port 8092) → Laravel + PHP-FPM (php8.4-fpm.sock)
```

| Komponen | Detail |
|---|---|
| NPM | `jc21/nginx-proxy-manager:latest` v2.12.6 (berbasis OpenResty) |
| Container NPM | `npm_app` |
| Backend | Nginx host langsung di VPS, port 8092 |
| Aplikasi | Laravel, root di `/home/sutris/spmb/spmb-test/public` |
| PHP | PHP 8.4 FPM via Unix socket |
| DNS | Cloudflare DNS only (tidak proxy) |

---

## Gejala Error

```
GET https://spmb.haflaitsolution.my.id/vendor/livewire/livewire.js?id=61e33937
net::ERR_EMPTY_RESPONSE
```

- Tanpa `?id=` → ✅ file berhasil diakses
- Dengan `?id=61e33937` → ❌ `ERR_EMPTY_RESPONSE` / `Empty reply from server`
- Curl langsung ke backend `:8092` dengan `?id=` → ✅ HTTP 200 OK
- Error log NPM tidak mencatat blocked request ini

---

## Root Cause

File `/data/nginx/custom/server_proxy.conf` di dalam container NPM berisi rule keamanan:

```nginx
if ($args ~* "^[a-zA-Z]{2,4}=[a-zA-Z0-9]{8,}$") {
    return 444;
}
```

`return 444` = koneksi diputus tanpa response apapun (bukan 403/404).

Query string `?id=61e33937` cocok dengan pattern regex:
- `id` = 2 huruf (sesuai `[a-zA-Z]{2,4}`)
- `61e33937` = 8 karakter alphanumeric (sesuai `[a-zA-Z0-9]{8,}`)

Rule ini dibuat untuk blokir serangan query string acak, tapi tanpa sengaja juga memblokir parameter `?id=` yang digunakan Livewire v3 sebagai cache-busting identifier.

### Kenapa Sulit Dilacak

- Backend direct curl → OK (bypass NPM)
- NPM tanpa `?id=` → OK
- `return 444` tidak menulis ke access log maupun error log NPM
- Error tidak muncul di Cloudflare karena DNS only
- Tidak ada ModSecurity di NPM versi ini

---

## Fix yang Diterapkan

### 1. Masuk ke container NPM

```bash
docker exec -it npm_app bash
```

### 2. Backup file original

```bash
cp /data/nginx/custom/server_proxy.conf \
   /data/nginx/custom/server_proxy.conf.bak.$(date +%Y%m%d_%H%M%S)
```

### 3. Edit file, tambahkan whitelist Livewire

Ganti bagian rule blokir query string dari:

```nginx
if ($args ~* "^[a-zA-Z]{2,4}=[a-zA-Z0-9]{8,}$") {
    return 444;
}
```

Menjadi:

```nginx
set $block_qs 0;
if ($args ~* "^[a-zA-Z]{2,4}=[a-zA-Z0-9]{8,}$") {
    set $block_qs 1;
}
if ($request_uri ~* "^/vendor/livewire/|^/livewire/") {
    set $block_qs 0;
}
if ($block_qs = 1) {
    return 444;
}
```

### 4. Reload Nginx di dalam container

```bash
nginx -t && nginx -s reload
```

### 5. Test

```bash
curl -sk "https://spmb.haflaitsolution.my.id/vendor/livewire/livewire.js?id=61e33937" | head -5
# Harus muncul: (() => { var __create = Object.create; ...
```

---

## Isi Lengkap server_proxy.conf (Final)

```nginx
# === RATE LIMITING ===
limit_req zone=general burst=15 nodelay;
limit_conn conn_limit 5;

# === BLOCK RANDOM QUERY STRING ATTACKS (whitelist livewire) ===
set $block_qs 0;
if ($args ~* "^[a-zA-Z]{2,4}=[a-zA-Z0-9]{8,}$") {
    set $block_qs 1;
}
if ($request_uri ~* "^/vendor/livewire/|^/livewire/") {
    set $block_qs 0;
}
if ($block_qs = 1) {
    return 444;
}

# === BLOCK FAKE/MALICIOUS USER AGENTS ===
if ($http_user_agent ~* "(Windows Me|bot|crawl|spider|scan|sqlmap|nikto|havij)") {
    return 444;
}

# === BLOCK XMLRPC (common attack vector) ===
location = /xmlrpc.php {
    deny all;
    return 444;
}
```

---

## Setting NPM yang Benar (Proxy Host)

### Tab Details

| Setting | Nilai |
|---|---|
| Cache Assets | **OFF** |
| Block Common Exploits | **OFF** |
| Websockets Support | **ON** |

### Tab Advanced — Custom Nginx Configuration

```nginx
# Vendor livewire (file statis, proxy_buffering off agar tidak di-buffer)
location ^~ /vendor/livewire {
    proxy_pass http://10.77.77.1:8092;
    proxy_http_version 1.1;
    proxy_buffering off;
    proxy_cache off;
    proxy_set_header Host $host;
    proxy_set_header X-Real-IP $remote_addr;
    proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    proxy_set_header X-Forwarded-Proto $scheme;
}

# Livewire dynamic route (update, upload, dll)
location ^~ /livewire {
    proxy_pass http://10.77.77.1:8092;
    proxy_http_version 1.1;
    proxy_buffering off;
    proxy_cache off;
    proxy_set_header Host $host;
    proxy_set_header X-Real-IP $remote_addr;
    proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    proxy_set_header X-Forwarded-Proto $scheme;
    proxy_set_header Upgrade $http_upgrade;
    proxy_set_header Connection "upgrade";
}

# Global settings
proxy_buffering off;
proxy_cache off;
proxy_read_timeout 300;
proxy_send_timeout 300;
proxy_set_header X-Forwarded-Proto $scheme;
proxy_set_header X-Forwarded-Host $host;
```

---

## Setting Laravel

### .env

```env
APP_URL=https://spmb.haflaitsolution.my.id
LIVEWIRE_UPDATE_PATH=livewire/update
```

### TrustProxies

File `app/Http/Middleware/TrustProxies.php`:

```php
protected $proxies = '*';
protected $headers = Request::HEADER_X_FORWARDED_FOR |
                     Request::HEADER_X_FORWARDED_HOST |
                     Request::HEADER_X_FORWARDED_PORT |
                     Request::HEADER_X_FORWARDED_PROTO;
```

---

## Catatan Penting untuk Server Ini

1. **`server_proxy.conf`** di dalam container NPM adalah sumber security rules level global. Setiap perubahan wajib backup dulu.

2. **Jika ada aplikasi lain** yang pakai query string pendek (`?v=`, `?t=`, `?key=`, dll) dan mengalami `ERR_EMPTY_RESPONSE`, tambahkan path-nya ke whitelist di baris:
   ```nginx
   if ($request_uri ~* "^/vendor/livewire/|^/livewire/|^/PATH/LAIN/") {
       set $block_qs 0;
   }
   ```

3. **Jangan hapus `http_top.conf`** di folder yang sama — berisi definisi `zone=general` dan `conn_limit` yang direferensikan oleh `server_proxy.conf`.

4. **Nginx host** (PID master: 970646) mengelola semua port 8030–8099 untuk berbagai aplikasi. Config-nya di `/etc/nginx/sites-enabled/`. NPM hanya manage port 80 dan 443.

5. **Struktur folder custom NPM:**
   ```
   /data/nginx/custom/
   ├── http_top.conf       ← rate limit zone definition (jangan dihapus)
   └── server_proxy.conf   ← security rules per server block
   ```

---

## Perintah Berguna

```bash
# Masuk container NPM
docker exec -it npm_app bash

# Lihat config proxy host aktif
cat /data/nginx/proxy_host/80.conf

# Lihat security rules
cat /data/nginx/custom/server_proxy.conf

# Test dan reload nginx di NPM
nginx -t && nginx -s reload

# Lihat error log NPM untuk domain ini
tail -50 /data/logs/proxy-host-80_error.log

# Test endpoint Livewire dari luar
curl -sk "https://spmb.haflaitsolution.my.id/vendor/livewire/livewire.js?id=test1234" | head -3

# Test backend langsung (bypass NPM)
curl -s "http://10.77.77.1:8092/vendor/livewire/livewire.js?id=test1234" | head -3
```

---

*Dokumentasi dibuat berdasarkan sesi debugging 09 Mei 2026.*