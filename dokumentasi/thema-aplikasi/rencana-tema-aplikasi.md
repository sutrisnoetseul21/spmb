# 🎨 Sistem Tema Aplikasi PPDB/SPMB

> **Status Implementasi:** ✅ Fase 1-3 Selesai | 🔄 Fase 4 (Isian Konten) Pending  
> **Commit Awal:** `v7.2-pre-theme`  
> **Commit Implementasi:** `d127ac2`  
> **Tanggal:** 2026-05-18

---

## 📋 Ringkasan

Sistem tema memungkinkan tampilan visual aplikasi PPDB/SPMB diubah tanpa menyentuh logika program. Tema disimpan di database settings menggunakan key `app_theme` dan di-inject ke setiap halaman melalui class CSS di tag `<body>`.

**Prinsip yang dijaga:**
- ✅ Logika PHP/Livewire **tidak diubah sama sekali**
- ✅ Tema DEFAULT (`ocean-blue`) identik 100% dengan tampilan sebelumnya
- ✅ Halaman **print** tidak terpengaruh tema (sengaja dibiarkan)
- ✅ **Filament Admin** tidak terpengaruh tema (sistem terpisah)

---

## 🎨 Daftar Tema

| ID Tema | Nama | Warna Utama | Status |
|---------|------|-------------|--------|
| `ocean-blue` | 🌊 Ocean Blue | `#0077b6 → #00b4d8` | ✅ **DEFAULT** |
| `forest-green` | 🌿 Forest Green | `#065f46 → #10b981` | ✅ Aktif |
| `royal-purple` | 💜 Royal Purple | `#4c1d95 → #7c3aed` | ✅ Aktif |
| `crimson-red` | ❤️ Crimson Red | `#7f1d1d → #dc2626` | ✅ Aktif |
| `midnight-dark` | 🌙 Midnight Dark | `#0f172a → #1e293b` | ✅ Aktif (basic) |

### Detail Token CSS Per Tema

```css
/* ocean-blue (DEFAULT) */
--header-from: #0077b6;  --header-to: #00b4d8;
--primary: #2563eb;       --primary-light: #eff6ff;
--banner-from: #0077b6;  --banner-mid: #00b4d8;  --banner-to: #48cae4;
--marquee-bg: #0077b6;   --marquee-label-bg: #ffcc00;
--body-bg: #f8fafc;      --card-bg: #ffffff;    --accent-btn: #0f5bd7;

/* forest-green */
--header-from: #065f46;  --header-to: #10b981;
--primary: #059669;       --primary-light: #ecfdf5;
--banner-from: #065f46;  --banner-mid: #10b981;  --banner-to: #34d399;
--body-bg: #f0fdf4;      --accent-btn: #059669;

/* royal-purple */
--header-from: #4c1d95;  --header-to: #7c3aed;
--primary: #7c3aed;       --primary-light: #f5f3ff;
--body-bg: #faf5ff;      --accent-btn: #7c3aed;

/* crimson-red */
--header-from: #7f1d1d;  --header-to: #dc2626;
--primary: #dc2626;       --primary-light: #fef2f2;
--body-bg: #fff5f5;      --accent-btn: #dc2626;

/* midnight-dark */
--header-from: #0f172a;  --header-to: #1e293b;
--primary: #818cf8;       --primary-light: #1e1b4b;
--body-bg: #0f172a;      --card-bg: #1e293b;    --accent-btn: #818cf8;
```

---

## ⚙️ Cara Kerja Sistem

### 1. CSS Variables (Definisi Tema)
**File:** `resources/css/app.css`

Setiap tema didefinisikan sebagai CSS class dengan custom properties:
```css
.theme-ocean-blue {
    --header-from: #0077b6;
    /* ... dll */
}
```

### 2. Inject Class ke `<body>`
Setiap halaman menyertakan class tema dari database:
```blade
<body class="... theme-{{ get_setting('app_theme', 'ocean-blue') }}">
```
Default ke `ocean-blue` jika belum diset di database.

### 3. CSS Header Menggunakan Variables
`public/css/panitia-header.css` dan `frontend-header.css` sudah menggunakan:
```css
.hdr {
    background: linear-gradient(135deg, var(--header-from) 0%, var(--header-to) 100%);
}
```

### 4. Pilih Tema via UI Admin
**URL:** `/pengaturan-aplikasi` → Tab **🎨 Tema**

Klik kartu tema → tersimpan otomatis ke database → refresh halaman untuk melihat perubahan.

### 5. Simpan ke Database
```php
// Key: 'app_theme', Default: 'ocean-blue'
AppSetting::updateOrCreate(['key' => 'app_theme'], ['value' => $theme, 'type' => 'string']);
Cache::flush();
```

---

## 📁 File Yang Diubah

### Baru Dibuat
| File | Keterangan |
|------|------------|
| `resources/views/livewire/panitia/tabs-pengaturan/tab-tema.blade.php` | UI card preview pilih tema |

### Dimodifikasi
| File | Perubahan |
|------|-----------|
| `resources/css/app.css` | Definisi 5 tema (CSS custom properties) |
| `public/css/panitia-header.css` | Hapus `:root` hardcode (sudah pakai var) |
| `public/css/frontend-header.css` | Hapus `:root` hardcode (sudah pakai var) |
| `resources/views/layouts/panitia.blade.php` | Inject class tema di `<body>` |
| `resources/views/welcome.blade.php` | Inject tema + ganti hardcode inline |
| `resources/views/dashboard-panitia.blade.php` | Inject tema + ganti hardcode banner |
| `resources/views/livewire/panitia/pengaturan-aplikasi.blade.php` | Tambah tab Tema |
| `app/Livewire/Panitia/PengaturanAplikasi.php` | Tambah method `saveTheme()` |
| **36 halaman lainnya** | Inject class tema di `<body>` |

### Halaman Yang Sudah Terupdate (36 total)
**Panitia:** pendaftaranv3, daftar-peserta, ukur-jarak, pindah-jalur, pengaturan-aplikasi, verifikasi-pengumuman, rekap-laporan, live-ranking, cabut-berkas, cetak-berkas, pengaturan-spmb, verification/index

**Frontend Publik:** welcome, kuota-pendaftaran, rekapitulasi, statistik, informasi, peringkat, pengumuman, pengumuman-active, pengumuman-disabled

**Lainnya:** dashboard-panitia, pendaftaran-edit, login-siswa, pendaftaran-siswa-edit, pendaftaran-berkas-index, pendaftaran-view, jalur-pendaftaran, pendaftaran-siswa, informasi-sekolah, student-dashboard-page, pendaftaran-berkas, login-panitia, layouts/panitia

### Yang TIDAK Disentuh (Sengaja)
| Folder/File | Alasan |
|-------------|--------|
| `resources/views/print/` | Halaman cetak harus putih bersih |
| Filament Admin | Sistem terpisah dengan tema sendiri |
| File `.bak` | Backup lama, tidak dipakai |
| File `.php` Livewire logic | Zero perubahan logika |

---

## 🔄 Status Pekerjaan

### ✅ Selesai
- [x] Definisi 5 tema di `app.css`
- [x] Refactor header CSS (hapus hardcode `:root`)
- [x] Inject class tema ke 36 halaman (`<body>`)
- [x] UI pemilihan tema di Pengaturan Aplikasi
- [x] Method `saveTheme()` di Livewire controller
- [x] npm build + cache clear

### 🔄 Belum Selesai (Fase 4 — Isian Konten)
- [ ] **Isian konten dalam halaman** — warna hardcode di dalam body halaman (tabel, card, badge) belum ikut variabel tema
- [ ] **Dark mode** (`midnight-dark`) — perlu override lebih banyak class Tailwind untuk komponen kompleks seperti tabel data, form input, dan modal
- [ ] **Tema otomatis setelah pilih** — saat ini butuh refresh manual; bisa ditingkatkan dengan `window.location.reload()` via Livewire dispatch
- [ ] **Student dashboard** — halaman `/student` area belum dicek menyeluruh

---

## 🚀 Panduan Pengembangan Ke Depan

### Cara Menambah Tema Baru

**Langkah 1:** Tambah definisi di `resources/css/app.css`
```css
.theme-nama-baru {
    --header-from: #WARNA1;
    --header-to: #WARNA2;
    --primary: #WARNA3;
    --primary-light: #WARNA_LIGHT;
    --banner-from: #WARNA1;
    --banner-mid: #WARNA2;
    --banner-to: #WARNA_TERANG;
    --marquee-bg: #WARNA1;
    --marquee-label-bg: #LABEL_COLOR;
    --marquee-label-color: #000;
    --body-bg: #BG_COLOR;
    --card-bg: #ffffff;
    --card-border: #BORDER_COLOR;
    --text-primary: #TEXT_COLOR;
    --text-secondary: #6b7280;
    --card-hover-border: #HOVER_COLOR;
    --accent-btn: #BTN_COLOR;
}
```

**Langkah 2:** Tambah ID ke whitelist di `PengaturanAplikasi.php`
```php
$allowedThemes = ['ocean-blue', 'forest-green', 'royal-purple', 'crimson-red', 'midnight-dark', 'nama-baru'];
```

**Langkah 3:** Tambah kartu preview di `tab-tema.blade.php`

**Langkah 4:** `npm run build` + `php artisan cache:clear`

---

### Cara Memperdalam Dark Mode

Untuk `theme-midnight-dark`, tambah override di `app.css`:
```css
/* Override komponen spesifik */
.theme-midnight-dark .nama-class-tailwind {
    background: #1e293b !important;
    color: #f1f5f9 !important;
    border-color: #334155 !important;
}
```

Daftar komponen yang perlu dioverride:
- Tabel data (th, td, tr:hover)
- Form input (input, select, textarea)
- Modal/dialog
- Flash alert (success, error)
- Badge status
- Dropdown menu

---

### Cara Membuat Tema Dapat Refresh Otomatis

Di `tab-tema.blade.php`, tambah listener setelah klik:
```blade
<button wire:click="saveTheme('nama-tema')" 
        x-on:livewire:navigated.window="window.location.reload()">
```

Atau di `PengaturanAplikasi.php` setelah save:
```php
$this->dispatch('theme-changed');
// Di frontend, JS menangkap event dan reload
```

---

### Cara Restore ke Tampilan Default

Jika ada masalah dengan tema, restore ke default via:

**Option 1 — Via UI Admin:**
Buka `/pengaturan-aplikasi` → Tab Tema → Klik Ocean Blue

**Option 2 — Via Database:**
```sql
UPDATE app_settings SET value = 'ocean-blue' WHERE key = 'app_theme';
```

**Option 3 — Via Git:**
```bash
# Kembali ke kondisi sebelum tema
git checkout v7.2-pre-theme

# Atau reset hard
git reset --hard v7.2-pre-theme
```

---

### CSS Variables Lengkap (Referensi)

| Variable | Digunakan Untuk |
|----------|-----------------|
| `--header-from` | Warna awal gradient header |
| `--header-to` | Warna akhir gradient header |
| `--primary` | Warna utama tombol & aksen |
| `--primary-light` | Background light untuk elemen primer |
| `--banner-from` | Warna awal banner dashboard |
| `--banner-mid` | Warna tengah banner dashboard |
| `--banner-to` | Warna akhir banner dashboard |
| `--marquee-bg` | Background running text |
| `--marquee-label-bg` | Background label "INFO" di marquee |
| `--marquee-label-color` | Warna teks label marquee |
| `--body-bg` | Background halaman utama |
| `--card-bg` | Background card/panel |
| `--card-border` | Border warna card |
| `--text-primary` | Warna teks utama |
| `--text-secondary` | Warna teks sekunder |
| `--card-hover-border` | Border card saat hover |
| `--accent-btn` | Warna tombol aksi utama |

---

## 🐛 Diketahui — Belum Diperbaiki

1. **Warna konten dalam halaman** — Warna di dalam konten (tabel, form, badge) masih hardcoded Tailwind, tidak ikut tema. Ini pekerjaan besar (Fase 4) yang bisa dilakukan bertahap.

2. **Dark mode tidak sempurna** — `midnight-dark` hanya override sebagian Tailwind class. Komponen kompleks seperti tabel data peserta bisa kurang kontras.

3. **Livewire component views** — File besar seperti `frontend-participant-list.blade.php` (96KB) dan `mandiri-registration-form-v2.blade.php` (53KB) belum dicek apakah semua konten di dalamnya menggunakan CSS var atau masih hardcode.

4. **Reload manual** — Setelah ganti tema, user perlu refresh halaman secara manual untuk melihat perubahan (bisa diperbaiki dengan JS dispatch).

---

*Dokumentasi ini dibuat 2026-05-18. Update setiap ada perubahan sistem tema.*
