# Analisis dan Rekomendasi Fitur Pengaturan Aplikasi PPDB

Dokumen ini berisi hasil analisis terhadap halaman **Pengaturan Aplikasi** yang saat ini masih dalam tahap pengembangan (`placeholder`) dan rekomendasi fitur untuk melengkapinya.

## 1. Analisis Kondisi Saat Ini
- **URL**: `http://localhost:8000/admin/pengaturan-aplikasi`
- **File Logic**: `app/Filament/Pages/PengaturanAplikasi.php`
- **File View**: `resources/views/filament/pages/pengaturan-aplikasi.blade.php`
- **Status**: Saat ini hanya menampilkan pesan *"Fitur kustomisasi antarmuka, logo, dan teks pengumuman sedang dalam pengembangan."*
- **Model Terkait**: Sudah ada model `SchoolInfo` (data formal sekolah) dan `PpdbSchedule` (jadwal), namun belum ada model khusus untuk pengaturan web yang bersifat dinamis/kosmetik.

---

## 2. Rekomendasi Fitur Pengaturan
Untuk membuat aplikasi PPDB yang profesional dan mudah dikelola, berikut adalah fitur-fitur yang direkomendasikan untuk ditambahkan ke halaman Pengaturan Aplikasi:

### A. Identitas & Branding (General Settings)
- **Nama Web**: Judul yang muncul di tab browser (misal: "PPDB Online - SMK Negeri 1").
- **Slogan**: Teks singkat di bawah nama sekolah pada landing page.
- **Logo Aplikasi**: Upload logo khusus untuk navbar dan footer.
- **Favicon**: Ikon kecil di tab browser.
- **Warna Utama**: Color picker untuk menentukan warna dominan website (Primary Color).

### B. Kontak & Bantuan
- **Nomor WhatsApp**: Digunakan untuk tombol "Hubungi Panitia" atau "Bantuan" di landing page.
- **Email Support**: Alamat email untuk korespondensi teknis.
- **Link Media Sosial**: Facebook, Instagram, YouTube, dan TikTok sekolah.

### C. Konten Landing Page
- **Banner/Hero Image**: Gambar utama di bagian atas website.
- **Running Text**: Pesan berjalan untuk pengumuman singkat (misal: "Pendaftaran Gelombang 1 akan ditutup dalam 3 hari").
- **Teks Footer**: Hak cipta atau informasi tambahan di bagian bawah.

### D. Fitur Sistem
- **Maintenance Mode**: Tombol untuk menutup akses pendaftaran secara manual dengan pesan kustom.
- **Auto-Registration Number**: Format penomoran otomatis untuk peserta baru.

### E. Tampilan Panel Admin (Admin Header)
- **Nama Brand Admin**: Teks yang muncul di bagian header admin (kiri atas) PPDB.
- **Logo Header Admin**: Gambar logo khusus untuk header panel admin.
- **Tema Warna Admin**: Menyesuaikan warna utama (primary color) dari dasbor Filament admin.

---

## 3. Rencana Implementasi Teknis

### Tahap 1: Database
Membuat tabel `app_settings` dengan struktur *key-value pair* agar fleksibel:
```sql
Schema::create('app_settings', function (Blueprint $table) {
    $table->id();
    $table->string('key')->unique();
    $table->text('value')->nullable();
    $table->string('type')->default('string'); // string, image, boolean, json
    $table->timestamps();
});
```

### Tahap 2: Backend (Filament)
Mengubah `PengaturanAplikasi.php` menjadi halaman form dinamis menggunakan `Filament\Forms`. Form akan dibagi menjadi beberapa *Tabs* atau *Sections*:
1. **Tab Umum**: Nama Web, Slogan, Warna Landing Page.
2. **Tab Media**: Logo, Favicon, Banner.
3. **Tab Kontak**: WA, IG, FB.
4. **Tab Panel Admin**: Nama Brand Admin, Logo Header Admin, Tema Warna Filament.

### Tahap 3: Implementasi Helper & Provider
1. **Frontend Helper**: Membuat helper function agar data setting bisa dipanggil dengan mudah di Blade (Landing Page).
2. **Filament PanelProvider**: Mengintegrasikan pengaturan Admin Header (Logo dan Brand Name) ke dalam `app/Providers/Filament/AdminPanelProvider.php` agar panel admin mengikuti pengaturan database.
Membuat helper function agar data setting bisa dipanggil dengan mudah di Blade:
```php
// Contoh pemanggilan di Blade
<title>{{ get_setting('site_name') }}</title>
<a href="https://wa.me/{{ get_setting('whatsapp_number') }}">Tanya Panitia</a>
```

---

## 4. Kesimpulan
Dengan mengimplementasikan fitur ini, admin sekolah tidak perlu lagi menyentuh kode program (coding) hanya untuk mengubah nomor WA, mengganti logo, atau mengubah teks pengumuman di halaman depan. Hal ini akan meningkatkan fleksibilitas dan kemudahan pengelolaan aplikasi.
