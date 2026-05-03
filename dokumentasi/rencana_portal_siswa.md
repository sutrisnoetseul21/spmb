# Rencana Pengembangan Portal Mandiri Siswa (PPDB)

Dokumen ini merinci konsep dan alur kerja untuk fitur **Login Siswa Baru** yang akan diintegrasikan dengan sistem pendaftaran yang sudah ada.

## 1. Konsep Utama
Memberikan akses bagi calon peserta didik untuk mengelola data pendaftaran mereka sendiri secara mandiri setelah didaftarkan oleh panitia atau melakukan pendaftaran mandiri pertama kali.

## 2. Alur Autentikasi (Google Login)
- **Email sebagai Kunci**: Sistem menggunakan Email (Google) sebagai identitas unik.
- **Auto-Account Creation**: 
  - Jika Panitia mendaftarkan siswa dengan mencantumkan Email Google, siswa tersebut otomatis memiliki akun.
  - Saat siswa login via Google untuk pertama kali, sistem akan mencocokkan email tersebut dengan data di tabel `students`.
- **Aturan Pendaftaran**:
  - Satu akun Google hanya diperbolehkan memiliki **Satu Data Pendaftaran**.
  - Jika belum terdaftar, siswa diarahkan ke formulir pendaftaran.
  - Jika sudah terdaftar, siswa diarahkan ke Dashboard Biodata.

## 3. Manajemen Status & Validasi
- **Status Draft**: Pendaftaran mandiri oleh siswa akan memiliki status awal `draft` atau `pending`.
- **Verifikasi Berkas**: Siswa harus menyerahkan berkas fisik ke sekolah. Setelah divalidasi oleh Panitia, status berubah menjadi `verified`.
- **Edit Data dengan Persetujuan**:
  - Siswa dapat mengedit biodata mereka.
  - **PENTING**: Perubahan data penting (Nama, NISN, Nilai, dll) tidak langsung tersimpan ke data utama, melainkan masuk ke antrean "Perlu Persetujuan Panitia".
  - Panitia akan mendapatkan notifikasi untuk menyetujui atau menolak perubahan tersebut.

## 4. Struktur Folder & File (Wadah)
- **Route**: `/login-siswa` (Public), `/siswa/dashboard` (Auth).
- **Controller**: `StudentAuthController`, `StudentDashboardController`.
- **View**: 
  - `resources/views/login-siswa.blade.php` (Halaman Login)
  - `resources/views/siswa/dashboard.blade.php` (Dashboard Siswa)
  - `resources/views/siswa/edit-biodata.blade.php` (Form Edit)

## 5. Tugas Saat Ini
- [x] Perbaikan link mati di Halaman Beranda.
- [x] Penggantian tombol CTA di Beranda menjadi "Login Siswa Baru".
- [x] Pembuatan file placeholder `login-siswa.blade.php`.
- [x] Pendaftaran rute `/login-siswa` di `web.php`.

---
*Catatan: Fase ini hanya fokus pada penyiapan wadah dan perbaikan link. Logika backend akan dikerjakan pada tahap selanjutnya.*
