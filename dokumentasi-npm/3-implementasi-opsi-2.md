# Dokumentasi Implementasi: Solusi Livewire Asset URL (Opsi 2)

**Tanggal:** 10 Mei 2026  
**Status:** Terimplementasi di Branch `main`  

---

## 1. Masalah yang Diselesaikan
Nginx Proxy Manager (NPM) memiliki aturan keamanan yang memblokir parameter query string dengan format 2 huruf diikuti 8+ karakter alphanumeric (misal: `?id=xxxxxxxx`). Livewire v3 menggunakan format ini untuk cache-busting `livewire.js`, sehingga menyebabkan error `ERR_EMPTY_RESPONSE`.

## 2. Solusi yang Dipilih
Dipilih **Opsi 2 (Override Asset URL)** karena alasan berikut:
- **Portabilitas**: Mudah saat melakukan kloning projek ke instance baru.
- **Minim Intervensi**: Tidak perlu mengubah file layout blade satu per satu.
- **Otomatis**: Langsung bekerja secara global di seluruh aplikasi.

## 3. Langkah Implementasi

### A. Membuat Service Provider
Dibuat file `app/Providers/LivewireAssetServiceProvider.php` untuk meng-override URL asset Livewire:

```php
// app/Providers/LivewireAssetServiceProvider.php
public function boot(): void
{
    app(FrontendAssets::class)->setAssetUrl(
        url('/vendor/livewire/livewire.js?version=' . md5('livewire-v3-fix'))
    );
}
```

### B. Registrasi Provider
Daftarkan di `bootstrap/providers.php` agar aktif secara global:

```php
// bootstrap/providers.php
return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    App\Providers\LivewireAssetServiceProvider::class, // ← Ditambahkan
];
```

## 4. Hasil yang Diharapkan
- Sebelum: `/vendor/livewire/livewire.js?id=61e33937` (DIBLOKIR NPM)
- Sesudah: `/vendor/livewire/livewire.js?version=91157...` (LOLOS NPM)

## 5. Keuntungan untuk Kloning (Clone Project)
Saat projek ini dikloning ke VPS baru atau sekolah baru:
1. Tidak perlu mengedit file `/data/nginx/custom/server_proxy.conf` di dalam Docker NPM.
2. Tidak perlu menjalankan perintah `vendor:publish` tambahan.
3. Langsung bisa dijalankan (out of the box) meskipun NPM di server baru memiliki aturan keamanan yang sama.

---
*Dokumentasi ini dibuat sebagai panduan untuk proses kloning instance di masa depan.*
