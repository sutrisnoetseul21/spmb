# Dokumentasi Implementasi: Solusi Livewire Asset URL (Opsi 2 - Final)

**Tanggal:** 10 Mei 2026  
**Status:** Terimplementasi di Branch `main` (Versi 1.1)

---

## 1. Masalah yang Diselesaikan
Nginx Proxy Manager (NPM) memiliki aturan keamanan (regex) yang memblokir parameter query string dengan format:
- **Key**: 2 hingga 4 huruf (misal: `id`).
- **Value**: 8 atau lebih karakter alphanumeric (misal: `61e33937`).

Livewire v3 secara default menggunakan format `?id=xxxxxxxx` untuk cache-busting `livewire.js`. Hal ini memicu aturan keamanan NPM tersebut dan menyebabkan error `ERR_EMPTY_RESPONSE` atau `return 444`.

## 2. Solusi yang Dipilih
Dipilih **Opsi 2 (Override Asset URL via Config)** karena:
- **Paling Bersih**: Tidak memerlukan penambahan file Service Provider baru.
- **Paling Aman**: Menghilangkan parameter `id` yang bermasalah.
- **Portabilitas**: Saat projek dikloning, pengaturan ini otomatis terbawa di dalam file konfigurasi.

## 3. Langkah Implementasi

### A. Publish Asset Livewire
Memastikan file `livewire.js` tersedia di folder public sebagai file statis:
```bash
php artisan vendor:publish --tag=livewire:assets --force
```

### B. Konfigurasi `config/livewire.php`
Mengubah nilai `asset_url` untuk menggunakan parameter versi kustom (`v`) yang hanya terdiri dari 1 huruf, sehingga tidak akan memicu regex NPM (yang minimal 2 huruf).

```php
// config/livewire.php

'asset_url' => '/vendor/livewire/livewire.js?v=v1.1.0',
```

*Catatan: Parameter `v` (1 huruf) tidak memenuhi kriteria regex NPM `[a-zA-Z]{2,4}`, sehingga request akan diloloskan.*

## 4. Hasil Verifikasi
- **URL Lama**: `/vendor/livewire/livewire.js?id=61e33937` (DIBLOKIR)
- **URL Baru**: `/vendor/livewire/livewire.js?v=v1.1.0` (LOLOS/SUKSES)

## 5. Keuntungan untuk Multi-Instance / Kloning
1. **Zero Server Modification**: Anda tidak perlu lagi mengedit file `/data/nginx/custom/server_proxy.conf` di dalam container Docker NPM setiap kali ada sekolah baru.
2. **Standard Blade**: Tidak perlu mengubah file layout Blade (tetap bisa menggunakan `@livewireScripts` atau auto-injection).
3. **Cache Control**: Kita tetap memiliki kendali atas cache-busting melalui parameter `?v=`. Jika ada update besar, kita cukup mengubah string versi tersebut di file config.

---
*Dokumentasi ini dibuat sebagai referensi standar untuk seluruh instance SPMB.*
