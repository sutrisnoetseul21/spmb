# 🎨 Rencana Implementasi Sistem Tema Aplikasi PPDB/SPMB

> **Status:** Draft - Menunggu Persetujuan  
> **Dibuat:** 2026-05-18  
> **Versi App:** v5.0  
> **Prioritas:** Tidak merusak logika program yang sudah berjalan

---

## 📋 Ringkasan

Tujuan dokumen ini adalah merencanakan penambahan sistem tema (theme switcher) pada aplikasi PPDB/SPMB tanpa mengubah **logika program, struktur database, Livewire component, routing, maupun alur pendaftaran**. Semua perubahan hanya menyentuh **CSS dan tampilan visual** saja.

**Prinsip utama:**
- ✅ Tema DEFAULT (biru ocean, yang sudah ada sekarang) harus tetap ada
- ✅ Tidak mengubah logika PHP/Livewire sama sekali
- ✅ Tidak mengubah struktur HTML secara besar-besaran
- ✅ Cukup ganti variabel CSS dan class saja
- ✅ Tema bisa dipilih dari Pengaturan Aplikasi (admin only)
- ✅ Disimpan di database settings (menggunakan sistem `get_setting()` yang sudah ada)

---

## 🗺️ Area Yang Akan Diubah (Visual Only)

### Bagian 1: CSS Variables (Root Token)

**File utama:**
- `resources/css/app.css` — tambah token CSS per tema
- `public/css/panitia-header.css` — ganti hardcode warna dengan CSS var
- `public/css/frontend-header.css` — ganti hardcode warna dengan CSS var

**Yang diubah:**
- Warna gradien header (`--header-from`, `--header-to`)
- Warna primer tombol dan aksen (`--primary`, `--primary-light`)
- Warna background banner dashboard panitia
- Warna aksen progress bar, badge, dan card

---

### Bagian 2: File View Yang Disentuh

| No | File | Jenis Perubahan |
|----|------|-----------------|
| 1 | `resources/views/layouts/panitia.blade.php` | Inject class tema ke `<html>` atau `<body>` |
| 2 | `resources/views/welcome.blade.php` | Inject CSS variables tema |
| 3 | `resources/views/dashboard-panitia.blade.php` | Inject CSS variables tema |
| 4 | `public/css/panitia-header.css` | Ganti hardcode warna → CSS var |
| 5 | `public/css/frontend-header.css` | Ganti hardcode warna → CSS var |
| 6 | `resources/css/app.css` | Tambah definisi tema (CSS custom properties) |
| 7 | `resources/views/livewire/panitia/pengaturan-aplikasi.blade.php` | Tambah UI pilih tema (admin) |

> **TIDAK DISENTUH:**
> - Semua file PHP Livewire (`.php`)
> - Semua file routing (`routes/`)
> - Semua model dan migrasi database
> - File print (`resources/views/print/`)
> - File auth (`resources/views/auth/`)
> - Logic Filament

---

## 🎨 Daftar Tema Yang Direncanakan

### Tema 1: `ocean-blue` *(DEFAULT — Tema yang sudah ada sekarang)*

Tema biru laut yang sudah berjalan saat ini. Tidak ada perubahan apapun, hanya dikemas ulang sebagai nama tema.

| Token | Nilai |
|-------|-------|
| `--header-from` | `#0077b6` |
| `--header-to` | `#00b4d8` |
| `--primary` | `#2563eb` |
| `--primary-light` | `#eff6ff` |
| Banner gradient | `135deg, #0077b6, #00b4d8, #48cae4` |
| Marquee bg | `#0077b6` |
| Marquee label | `#ffcc00` |

---

### Tema 2: `forest-green` *(Hijau Emerald)*

Tema hijau segar, cocok untuk sekolah dengan identitas alam/lingkungan.

| Token | Nilai |
|-------|-------|
| `--header-from` | `#065f46` |
| `--header-to` | `#10b981` |
| `--primary` | `#059669` |
| `--primary-light` | `#ecfdf5` |
| Banner gradient | `135deg, #065f46, #10b981, #34d399` |
| Marquee bg | `#065f46` |
| Marquee label | `#fbbf24` |

---

### Tema 3: `royal-purple` *(Ungu Royal)*

Tema ungu elegan, memberikan kesan premium dan modern.

| Token | Nilai |
|-------|-------|
| `--header-from` | `#4c1d95` |
| `--header-to` | `#7c3aed` |
| `--primary` | `#7c3aed` |
| `--primary-light` | `#f5f3ff` |
| Banner gradient | `135deg, #4c1d95, #7c3aed, #a78bfa` |
| Marquee bg | `#4c1d95` |
| Marquee label | `#fbbf24` |

---

### Tema 4: `crimson-red` *(Merah Maroon)*

Tema merah berani, cocok untuk sekolah dengan warna identitas merah.

| Token | Nilai |
|-------|-------|
| `--header-from` | `#7f1d1d` |
| `--header-to` | `#dc2626` |
| `--primary` | `#dc2626` |
| `--primary-light` | `#fef2f2` |
| Banner gradient | `135deg, #7f1d1d, #dc2626, #f87171` |
| Marquee bg | `#7f1d1d` |
| Marquee label | `#fbbf24` |

---

### Tema 5: `midnight-dark` *(Dark Mode)*

Tema gelap elegan, modern, dan ramah mata untuk penggunaan malam hari.

| Token | Nilai |
|-------|-------|
| `--header-from` | `#0f172a` |
| `--header-to` | `#1e293b` |
| `--primary` | `#818cf8` |
| `--primary-light` | `#1e1b4b` |
| `--body-bg` | `#0f172a` |
| `--card-bg` | `#1e293b` |
| `--text-primary` | `#f1f5f9` |
| Banner gradient | `135deg, #0f172a, #1e293b, #334155` |
| Marquee bg | `#0f172a` |
| Marquee label | `#818cf8` |

---

## ⚙️ Mekanisme Implementasi

### Langkah 1: Simpan Pilihan Tema di Database Settings

Gunakan sistem `get_setting()` yang sudah ada. Tambah satu key baru:

```php
// Key: 'app_theme', Default: 'ocean-blue'
$theme = get_setting('app_theme', 'ocean-blue');
```

**Tidak perlu migrasi database baru** — sistem `settings` sudah ada dan mendukung key-value dinamis.

---

### Langkah 2: Inject Theme Class ke `<html>` atau `<body>`

Di setiap layout utama, tambahkan class tema ke tag body/html:

```blade
{{-- Di layouts/panitia.blade.php --}}
<body class="antialiased theme-{{ get_setting('app_theme', 'ocean-blue') }}">

{{-- Di welcome.blade.php --}}
<body class="theme-{{ get_setting('app_theme', 'ocean-blue') }}">
```

---

### Langkah 3: Definisikan CSS Variables Per Tema di `app.css`

```css
/* ===== TEMA: ocean-blue (DEFAULT) ===== */
.theme-ocean-blue {
    --header-from: #0077b6;
    --header-to: #00b4d8;
    --primary: #2563eb;
    --primary-light: #eff6ff;
    --banner-from: #0077b6;
    --banner-mid: #00b4d8;
    --banner-to: #48cae4;
    --marquee-bg: #0077b6;
    --marquee-label: #ffcc00;
    --body-bg: #f8fafc;
    --card-bg: #ffffff;
    --text-primary: #0f172a;
}

/* ===== TEMA: forest-green ===== */
.theme-forest-green {
    --header-from: #065f46;
    --header-to: #10b981;
    --primary: #059669;
    --primary-light: #ecfdf5;
    /* ... dst */
}

/* ===== TEMA: midnight-dark (Dark Mode) ===== */
.theme-midnight-dark {
    --header-from: #0f172a;
    --header-to: #1e293b;
    --primary: #818cf8;
    --primary-light: #1e1b4b;
    --body-bg: #0f172a;
    --card-bg: #1e293b;
    --text-primary: #f1f5f9;
    /* ... dst */
}
```

---

### Langkah 4: Refactor CSS Yang Sudah Ada — Ganti Hardcode Warna

**`public/css/panitia-header.css`** dan **`public/css/frontend-header.css`:**

Ganti bagian yang sudah menggunakan `--header-from` dan `--header-to` (sudah ada!) — tidak perlu banyak berubah. Yang perlu ditambah adalah definisi CSS var lainnya.

Contoh yang **sudah aman** (tidak perlu diubah):
```css
.hdr {
    background: linear-gradient(135deg, var(--header-from) 0%, var(--header-to) 100%);
}
```

Contoh yang **perlu di-refactor** (ganti hardcode):
```css
/* Sebelum: */
.page-banner {
    background: linear-gradient(135deg, #0077b6 0%, #00b4d8 50%, #48cae4 100%);
}

/* Sesudah: */
.page-banner {
    background: linear-gradient(135deg, var(--banner-from) 0%, var(--banner-mid) 50%, var(--banner-to) 100%);
}
```

---

### Langkah 5: UI Pemilihan Tema di Pengaturan Aplikasi

Tambahkan section "Tema Tampilan" di halaman `pengaturan-aplikasi` (hanya untuk admin).

**Tampilan:** Grid card dengan preview warna 5 tema, klik untuk memilih.

---

## 📁 Ringkasan File Yang Diubah

```
ppdb-app-one-school/
│
├── resources/
│   ├── css/
│   │   └── app.css                          ← UBAH: tambah definisi 5 tema
│   └── views/
│       ├── layouts/
│       │   └── panitia.blade.php            ← UBAH: inject class tema di <body>
│       ├── welcome.blade.php                ← UBAH: inject class tema di <body>
│       ├── dashboard-panitia.blade.php      ← UBAH: ganti hardcode warna banner
│       └── livewire/
│           └── panitia/
│               └── pengaturan-aplikasi...   ← UBAH: tambah UI pilih tema
│
└── public/
    └── css/
        ├── panitia-header.css               ← UBAH: ganti sisa hardcode dengan var
        └── frontend-header.css              ← UBAH: ganti sisa hardcode dengan var
```

**Total file yang diubah: 7 file**  
**File PHP/Logika yang diubah: 0 (NOL)**

---

## ⚠️ Hal Yang Harus Diperhatikan

### 1. Tema Dark Mode (midnight-dark)
Dark mode memerlukan lebih banyak override CSS karena banyak komponen yang menggunakan warna putih dan slate hardcoded di Tailwind. Harus extra hati-hati dengan card, tabel, dan form.

**Solusi:** Gunakan selector `.theme-midnight-dark` untuk override selektif.

### 2. Tailwind CSS Conflict
Beberapa kelas Tailwind hardcoded seperti `bg-white`, `text-slate-800`, dll tidak akan ikut berubah dengan CSS variables. 

**Solusi:** Override dengan `.theme-NAME .class-tailwind` di `app.css`. Untuk dark mode, ini paling banyak.

### 3. Warna Pada `welcome.blade.php`
Ada beberapa warna yang masih hardcoded di `<style>` inline. Perlu diubah ke CSS variables.

### 4. `filament-custom.css`
Filament Admin Panel (superadmin) — **TIDAK DISENTUH** karena berbeda sistem dan tidak memerlukan tema.

### 5. Halaman Print
File di `resources/views/print/` — **TIDAK DISENTUH**. Halaman cetak harus tetap bersih/putih untuk hasil print.

---

## 🔄 Urutan Pelaksanaan (Bila Disetujui)

```
Fase 1: Setup Token CSS
├── [1] Refactor app.css → tambah definisi 5 tema
├── [2] Refactor panitia-header.css → ganti sisa hardcode
└── [3] Refactor frontend-header.css → ganti sisa hardcode

Fase 2: Inject Tema ke Layout
├── [4] layouts/panitia.blade.php → tambah class tema di body
├── [5] welcome.blade.php → tambah class tema + ganti inline hardcode
└── [6] dashboard-panitia.blade.php → ganti hardcode banner color

Fase 3: UI Pemilihan Tema
└── [7] pengaturan-aplikasi view → tambah card grid pilih tema

Fase 4: Verifikasi
├── Test tema ocean-blue (default) — harus identik dengan sekarang
├── Test tema forest-green
├── Test tema royal-purple
├── Test tema crimson-red
└── Test tema midnight-dark
```

---

## ✅ Kriteria Selesai

- [ ] Tema `ocean-blue` (default) tampil identik dengan kondisi sekarang
- [ ] 4 tema baru dapat dipilih dari halaman Pengaturan Aplikasi
- [ ] Perubahan tema tersimpan di database dan persisten
- [ ] Tidak ada error PHP/Livewire setelah perubahan
- [ ] Halaman Print tidak terpengaruh tema
- [ ] Filament Admin tidak terpengaruh tema
- [ ] Mobile responsive tetap bekerja di semua tema
- [ ] Tidak ada perubahan pada alur registrasi, verifikasi, atau pengumuman

---

## 📝 Catatan Tambahan

- Sistem ini menggunakan **CSS Custom Properties (CSS Variables)** — kompatibel dengan semua browser modern
- Tidak memerlukan build ulang jika hanya mengubah file di `public/css/`
- Untuk perubahan di `resources/css/app.css`, perlu jalankan `npm run dev` atau `npm run build`
- Tidak ada library JavaScript tambahan yang diperlukan

---

*Dokumen ini dibuat sebagai rencana — implementasi hanya dilakukan setelah mendapat persetujuan.*
