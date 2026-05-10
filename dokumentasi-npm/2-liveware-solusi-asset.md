# Solusi Livewire.js Query String (?id=) di Balik Nginx Proxy Manager

**Konteks:** Livewire v3 menambahkan `?id=xxxxxxxx` pada setiap request `livewire.js`  
sebagai cache-busting. Format ini bisa diblokir rule keamanan Nginx.

---

## Perbandingan Cepat

| | Opsi 1 — Publish Asset | Opsi 2 — Override URL | Opsi 3 — Vite Bundle |
|---|---|---|---|
| Kompleksitas | Rendah | Menengah | Menengah |
| Query string hilang | ✅ Ya | ✅ Format berubah | ✅ Ya |
| Perlu npm di server | Tidak | Tidak | **Ya** |
| Aman untuk multi-instance | ✅ Ya (dengan auto-publish) | ✅ Ya | ❌ Risiko lupa build |
| **Rekomendasi** | ⭐ Terbaik untuk setup ini | Alternatif | Hindari untuk multi-instance |

---

## Opsi 1 — Publish Asset (Rekomendasi)

### Cara Kerja
File `livewire.js` di-copy dari `vendor/` ke `public/vendor/livewire/` sebagai file statis.  
Browser load file statis langsung — tidak ada `?id=` sama sekali.

### Langkah Setup

**1. Publish asset**
```bash
php artisan vendor:publish --tag=livewire:assets --force
```

**2. Matikan inject otomatis di `config/livewire.php`**
```php
'inject_assets' => false,
```

**3. Load manual di file layout blade (misal `resources/views/layouts/app.blade.php`)**
```html
<script src="/vendor/livewire/livewire.js"></script>
```

**4. Otomasi publish di `composer.json` agar tidak lupa saat update**
```json
"scripts": {
    "post-update-cmd": [
        "@php artisan vendor:publish --tag=livewire:assets --force"
    ]
}
```

### Kenapa Perlu `post-update-cmd`

Tanpa baris ini, setiap `composer update livewire/livewire`:
```
vendor/livewire/   → versi baru  ✅
public/vendor/livewire/ → masih versi lama ❌ → browser error
```

Dengan baris ini, setiap `composer update` otomatis publish ulang:
```
composer update livewire/livewire
    ↓
vendor/livewire/ diupdate
    ↓ (otomatis)
public/vendor/livewire/ ikut diupdate ✅
```

### Script Update Semua Instance Sekaligus (untuk multi-instance)

Simpan sebagai `/home/sutris/update-all-livewire.sh`:

```bash
#!/bin/bash
for dir in /home/sutris/*/; do
    if [ -f "$dir/artisan" ]; then
        echo "Updating: $dir"
        cd "$dir"
        composer update livewire/livewire --no-interaction
    fi
done
```

Jalankan:
```bash
chmod +x /home/sutris/update-all-livewire.sh
bash /home/sutris/update-all-livewire.sh
```

---

## Opsi 2 — Override Asset URL

### Cara Kerja
Mengubah format query string dari `?id=xx` (2 huruf, cocok regex blokir)  
menjadi `?version=xxxxxxxxxxxxxxxx` (7 huruf, tidak cocok regex blokir).

### Langkah Setup

**1. Buat file `app/Providers/LivewireAssetProvider.php`**
```php
<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Mechanisms\FrontendAssets\FrontendAssets;

class LivewireAssetProvider extends ServiceProvider
{
    public function boot(): void
    {
        app(FrontendAssets::class)->setAssetUrl(
            url('/vendor/livewire/livewire.js?version=' . md5(app()->version()))
        );
    }
}
```

**2. Daftarkan di `bootstrap/providers.php`**
```php
App\Providers\LivewireAssetProvider::class,
```

### Hasilnya
```
Sebelum: /vendor/livewire/livewire.js?id=61e33937      ← diblokir (id = 2 huruf)
Sesudah: /vendor/livewire/livewire.js?version=5d41402a ← lolos (version = 7 huruf)
```

### Catatan
- Tidak perlu publish asset manual
- Tidak perlu ubah layout blade
- Kalau regex blokir di NPM diubah suatu saat, solusi ini bisa kena juga

---

## Opsi 3 — Vite Bundle ⚠️ Hindari untuk Multi-Instance

### Cara Kerja
Livewire diimport langsung ke bundle Vite — tidak ada request terpisah ke `livewire.js`.

### Kenapa Berbahaya untuk Setup Ini

Setup server ini punya banyak instance (30+ sekolah, port 8030–8092).  
Setiap update Livewire **wajib** jalankan `npm run build` di **setiap instance**:

```
composer update livewire/livewire  (di instance A)
    ↓
vendor/ berubah di instance A ✅
    ↓
npm run build harus dijalankan manual di instance A, B, C, D, E... ❌
    ↓
Kalau lupa 1 instance → error production di jam pelajaran
```

### Kapan Boleh Dipakai
Hanya jika satu server = satu aplikasi, dan ada CI/CD yang otomatis build setiap deploy.

---

## Keputusan Final untuk Server Ini

```
Pakai Opsi 1 + post-update-cmd
```

Alasan:
- Setup multi-instance (30+ sekolah) → otomasi wajib
- Tidak perlu Node.js/npm di server production
- Satu `composer update` → semua selesai
- Tidak ada file build yang bisa ketinggalan versi

---

## File yang Perlu Diperhatikan

| File | Lokasi | Fungsi |
|---|---|---|
| `composer.json` | root project | Tambahkan `post-update-cmd` |
| `config/livewire.php` | root project | Set `inject_assets => false` |
| Layout blade | `resources/views/layouts/` | Load `livewire.js` manual |
| `update-all-livewire.sh` | `/home/sutris/` | Update semua instance sekaligus |

---
Untuk setting NPM, jawabannya tergantung opsi yang dipilih:

---

## Opsi 1 — Publish Asset

Setting NPM bisa **lebih simpel** karena `livewire.js` sudah jadi file statis murni, tidak perlu location block khusus.

**Tab Advanced bisa dikosongkan atau cukup:**
```nginx
proxy_buffering off;
proxy_read_timeout 300;
proxy_send_timeout 300;
proxy_set_header X-Forwarded-Proto $scheme;
proxy_set_header X-Forwarded-Host $host;
```

Location block `^~ /vendor/livewire` dan `^~ /livewire` **tidak perlu lagi** untuk urusan asset — tapi `/livewire` tetap perlu kalau mau handle WebSocket/update request Livewire.

---

## Opsi 2 — Override URL

Setting NPM **sama persis** seperti sekarang — tidak ada yang perlu diubah. Solusi ini murni di sisi Laravel.

---

## Opsi 3 — Vite Bundle

Setting NPM **sama persis**, bahkan bisa lebih simpel karena tidak ada request ke `livewire.js` sama sekali.

---

## Kesimpulan

| Opsi | Perlu ubah NPM? |
|---|---|
| Opsi 1 | Sedikit — bisa hapus location `/vendor/livewire` |
| Opsi 2 | Tidak sama sekali |
| Opsi 3 | Tidak sama sekali |

Kalau pilih **Opsi 1**, yang paling aman tetap biarkan config NPM seperti sekarang — tidak ada ruginya, justru jaga-jaga kalau ada path lain yang butuh di-proxy dengan benar. Tidak perlu dihapus kecuali ingin bebersih.

*Dokumentasi dibuat 09 Mei 2026. Livewire v3.7.8, NPM v2.12.6.*