# Analisis dan Rencana Pembuatan Dashboard Utama (Minimalis Tanpa Navbar)

## 1. Analisis Kondisi Saat Ini
- **File Target**: `resources/views/welcome.blade.php`
- **Kondisi Saat Ini**: Akan dirancang ulang sepenuhnya dari bawaan Laravel menjadi tampilan satu layar penuh yang super simpel.
- **Sistem Autentikasi**: Pendaftaran diwajibkan menggunakan **Login with Google** (SSO - Single Sign-On).

## 2. Tujuan
Membuat *Landing Page* (Dashboard Publik) yang bertindak layaknya "Kiosk" atau layar sentuh informasi: terpusat, bersih, tanpa distraksi navigasi atas (navbar), dan langsung mengarahkan pengguna pada aksi utama (Login Google atau melihat Info).

---

## 3. Rencana Struktur Halaman (Center-Aligned / Satu Layar Penuh)

Karena tidak memerlukan Navbar konvensional, struktur halamannya akan sangat fokus ke tengah:

### A. Bagian Atas (Header Tersembunyi/Sangat Tipis)
- **Kiri Atas**: Logo Sekolah (Kecil/Menengah) bersanding dengan Nama Aplikasi "SPMB".
- *Tidak ada deretan menu (Home, About, dll)*.
- **Kanan Atas**: Tombol kecil atau ikon gembok samar untuk **Login Admin/Panitia** (agar tidak mencolok bagi pendaftar).

### B. Konten Utama (Tengah Layar)
1. **Teks Sambutan Besar (Hero Text)**:
   - "Selamat Datang di SPMB" (Sistem Penerimaan Murid Baru).
   - "[Nama Sekolah]" (contoh: SMA Negeri 1 LOBALAIN) dicetak tebal. Data ini nantinya dinamis dari pengaturan admin.

2. **Tombol Call-to-Action Utama (Standout Button)**:
   - Karena pendaftaran wajib via Google, kita buat satu tombol utama yang paling mencolok dan berbeda dari tombol lainnya:
   - 🔴 **"Daftar / Masuk dengan Google"** (Dilengkapi ikon logo Google).

3. **Menu Informasi (Tombol Grid Tambahan)**:
   - Di bawah tombol Google, terdapat deretan tombol/kartu sekunder untuk informasi (ukuran lebih kecil dari tombol utama):
     - 🗓️ **Jadwal PPDB**
     - 📢 **Pengumuman Seleksi**
     - ℹ️ **Persyaratan & Alur**
     - 🖨️ **Cetak Kartu Peserta**

### C. Footer (Bawah)
- Alamat singkat atau teks hak cipta (*Copyright*).

---

## 4. Desain & Teknologi (Aesthetics)
- **Penghilangan Navbar**: Membuat pendaftar tidak bingung klik sana-sini. Mereka hanya punya dua pilihan: Membaca Info (Jadwal/Pengumuman) atau Langsung Login Google.
- **Warna & Layout**: 
  - Background bersih (putih/abu-abu terang atau gradien halus warna sekolah).
  - Menggunakan `min-h-screen flex flex-col items-center justify-center` di TailwindCSS agar semuanya pas di tengah layar.
- **Login Flow**: Tombol Google akan mengarah ke route OAuth Google (`/auth/google/redirect`), menyederhanakan alur pendaftaran tanpa perlu form register manual di awal.

---

## 5. Rencana Eksekusi (Langkah Kerja)
1. Menyiapkan kerangka HTML tanpa elemen `<nav>` konvensional.
2. Membuat desain tombol "Login with Google" yang *eye-catching*.
3. Menyusun tombol informasi pendukung dalam bentuk grid (*grid-cols-2* atau flex *wrap*).
4. Menambahkan animasi *hover* membesar pada tombol agar terasa interaktif.
