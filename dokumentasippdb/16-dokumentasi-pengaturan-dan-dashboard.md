# Dokumentasi Pengerjaan: Pengaturan Aplikasi & Dashboard Publik

> **Tanggal Pengerjaan:** 30 April 2026  
> **Nomor Dokumen:** 16  
> **Status:** ✅ Selesai (Tahap 1–3), 🔄 Verifikasi Akhir

---

## Ringkasan Pekerjaan

Pada sesi ini telah dilakukan implementasi dua fitur utama:
1. **Modul Pengaturan Aplikasi** — Halaman admin untuk mengkonfigurasi identitas sekolah, logo, warna tema, dan konten halaman informasi secara dinamis melalui database.
2. **Dashboard Publik (Landing Page)** — Perombakan total `welcome.blade.php` dari tampilan bawaan Laravel menjadi desain modern minimalis.
3. **Halaman Informasi Publik** — Halaman `/informasi` yang menampilkan informasi PPDB lengkap (jadwal, persyaratan, jalur, prosedur) yang kontennya diambil dari database.

---

## Tahap 1: Persiapan Database & Model

### File yang Dibuat/Diubah:

| File | Aksi | Keterangan |
|------|------|------------|
| `database/migrations/2026_04_30_..._create_app_settings_table.php` | **Baru** | Tabel `app_settings` dengan kolom `key` (unique), `value` (text, nullable), `type` (string, default 'string') |
| `app/Models/AppSetting.php` | **Baru** | Model Eloquent dengan `$fillable = ['key', 'value', 'type']` |
| `app/Helpers/SettingHelper.php` | **Baru** | Fungsi `get_setting($key, $default)` dengan Cache dan `get_setting_array($key)` untuk data JSON |
| `composer.json` | **Diubah** | Ditambahkan `autoload.files` → `app/Helpers/SettingHelper.php` |

### Struktur Tabel `app_settings`:

```
+----+---------------------+------------------+--------+
| id | key                 | value            | type   |
+----+---------------------+------------------+--------+
|  1 | site_name           | SMP Negeri 3 ... | string |
|  2 | site_logo           | settings/xxx.png | string |
|  3 | primary_color       | #6366f1          | string |
|  4 | info_jadwal         | [{...}, {...}]   | json   |
|  5 | info_persyaratan    | <html content>   | string |
|  6 | info_jalur          | <html content>   | string |
|  7 | info_prosedur       | <html content>   | string |
|  8 | info_catatan        | Teks peringatan  | string |
|  9 | informasi_judul     | Informasi ...    | string |
+----+---------------------+------------------+--------+
```

### Helper Functions:

```php
// Mengambil setting biasa (string)
get_setting('site_name', 'Default Value');

// Mengambil setting JSON sebagai array (untuk Repeater/jadwal)
get_setting_array('info_jadwal', []);
```

---

## Tahap 2: Integrasi Halaman Admin (Filament)

### File yang Diubah:

| File | Aksi | Keterangan |
|------|------|------------|
| `app/Filament/Pages/PengaturanAplikasi.php` | **Diubah Total** | Implementasi form interaktif dengan 4 tab |
| `resources/views/filament/pages/pengaturan-aplikasi.blade.php` | **Diubah** | View form dengan tombol Simpan |
| `app/Providers/Filament/AdminPanelProvider.php` | **Diubah** | `brandName()`, `brandLogo()`, dan `colors()` mengambil dari database |

### Struktur Tab Pengaturan (`/admin/pengaturan-aplikasi`):

```
Tab 1: Umum
  └── Nama Aplikasi / Nama Sekolah (TextInput)

Tab 2: Media (Logo)
  └── Logo Header Admin & Dashboard (FileUpload)

Tab 3: Tema Admin
  └── Warna Utama Admin / Primary Color (ColorPicker)

Tab 4: Halaman Informasi
  ├── Judul Halaman Informasi (TextInput)
  ├── Section 1: Alur dan Jadwal Pendaftaran
  │   └── Repeater (Kegiatan + Tanggal) — bisa tambah/hapus/urutkan baris
  ├── Section 2: Persyaratan Umum (RichEditor — bullet list)
  ├── Section 3: Jalur Pendaftaran (RichEditor — bullet list)
  ├── Section 4: Prosedur Pendaftaran Online (RichEditor — ordered list)
  └── Section 5: Catatan Penting (Textarea)
```

### Fitur `AdminPanelProvider` Dinamis:

```php
->brandName(get_setting('site_name', 'PPDB Admin'))
->brandLogo(get_setting('site_logo') ? asset('storage/...') : null)
->colors(['primary' => Color::hex(get_setting('primary_color'))])
```

---

## Tahap 3: Dashboard Publik & Halaman Informasi

### File yang Dibuat/Diubah:

| File | Aksi | Keterangan |
|------|------|------------|
| `resources/views/welcome.blade.php` | **Diubah Total** | Landing page modern minimalis |
| `resources/views/informasi.blade.php` | **Baru** | Halaman informasi PPDB lengkap |
| `routes/web.php` | **Diubah** | Ditambahkan route `GET /informasi` |

### Desain Dashboard (`/` — welcome.blade.php):

**Komponen Utama:**
- **Header/Navbar** — Background gradien biru, logo dalam kotak putih, menu navigasi (Beranda, Informasi, Kuota Pendaftaran, Peringkat, Statistik), tombol kuning "🔒 Login SPMB"
- **Hero Section** — 4 baris teks bertingkat:
  1. "Selamat Datang" — `clamp(1.875rem, 5.5vw, 3.25rem)`, hitam tebal
  2. "Sistem Penerimaan Murid Baru (SPMB)" — `clamp(1.5rem, 3.5vw, 2.25rem)`
  3. "Tahun 2026" — `clamp(1.5rem, 3.5vw, 2.25rem)`
  4. Nama Sekolah (dari DB) — `clamp(1.875rem, 5.5vw, 3.25rem)`, gradient warna
- **Kartu Info** — Grid 4 kolom (Jadwal, Pengumuman, Persyaratan, Cetak Kartu) dengan ikon SVG dan hover effects
- **Tombol Google Login** — Di bawah kartu info
- **Background** — Gradien pastel halus, floating orbs, dot pattern

**Teknologi:**
- Font: Plus Jakarta Sans (Google Fonts)
- CSS: Vanilla CSS dengan `clamp()` responsif, `color-mix()`, animasi `fade-up`
- Tidak menggunakan framework CSS (tanpa Tailwind CDN)

### Desain Halaman Informasi (`/informasi` — informasi.blade.php):

**Komponen Utama:**
- **Header** — Identik dengan dashboard (sticky)
- **Section 1: Jadwal** — Tabel HTML dengan header biru gradien, data dari Repeater (`get_setting_array`)
- **Section 2: Persyaratan** — Rich HTML content, `<ul>` otomatis pakai ikon 👉
- **Section 3: Jalur Pendaftaran** — Rich HTML content, `<ul>` otomatis pakai ikon 👉
- **Section 4: Prosedur** — Rich HTML content, `<ol>` otomatis pakai lingkaran biru bernomor
- **Catatan Penting** — Alert box kuning dengan ikon ⚠️
- **CTA** — Tombol hijau "Hubungi Layanan Pengaduan SPMB"
- **Empty State** — Pesan informatif jika semua konten masih kosong

---

## Daftar Semua Route Baru

| Method | URL | View | Keterangan |
|--------|-----|------|------------|
| GET | `/` | `welcome.blade.php` | Dashboard publik / landing page |
| GET | `/informasi` | `informasi.blade.php` | Halaman informasi PPDB |
| GET | `/admin/pengaturan-aplikasi` | Filament Page | Form pengaturan (admin only) |

---

## Keputusan Desain

1. **Arsitektur Key-Value** — Tabel `app_settings` menggunakan pola *key-value* agar fleksibel tanpa perlu migrasi setiap ada field baru.
2. **Cache** — Fungsi `get_setting()` menggunakan `Cache::rememberForever()` untuk performa. Cache di-*flush* setiap kali admin menyimpan pengaturan.
3. **JSON untuk Repeater** — Data jadwal (Repeater) disimpan sebagai JSON string di kolom `value`, di-*decode* saat ditampilkan menggunakan `get_setting_array()`.
4. **Tema Light** — Dipilih tema terang sesuai permintaan user, dengan aksen gradien biru pada header.
5. **Responsif** — Semua ukuran font menggunakan `clamp()` agar otomatis menyesuaikan di layar HP hingga desktop.
6. **Navbar** — Menu navigasi di-*hide* di layar mobile (`@media min-width: 768px`).

---

## Catatan & Hal yang Belum Dikerjakan

- [ ] Tombol "Masuk dengan Google" saat ini mengarah ke `/login` (OAuth Google belum dikonfigurasi)
- [ ] Menu navbar "Kuota Pendaftaran", "Peringkat", dan "Statistik" masih `href="#"` (belum ada halaman)
- [ ] Tombol "Hubungi Layanan Pengaduan SPMB" di halaman informasi belum diarahkan ke WhatsApp/kontak
- [ ] Belum ada hamburger menu untuk navigasi mobile
- [ ] Verifikasi akhir tampilan responsif di perangkat HP
