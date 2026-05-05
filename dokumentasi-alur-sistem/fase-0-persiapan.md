# Fase 0: Persiapan (Belum Dimulai)

## Definisi Fase
Kondisi di mana sistem SPMB baru saja dipasang atau berada dalam jeda waktu sebelum pendaftaran tahun ajaran baru resmi dibuka untuk publik.

## Kondisi Sistem Utama
- **Status Fase ID**: `0`
- **Penerimaan Data Baru**: Tertutup/Ditolak

## Aturan Akses (UI & Backend)

### 1. Panel Admin (Superadmin / Admin Sekolah)
- **Akses Penuh**: Bisa mengatur semua konfigurasi (Profil Sekolah, Jalur, Kuota, Rentang Nilai/Jarak, dan Jadwal).
- **Aksi Uji Coba**: Admin masih bisa melakukan simulasi input data jika masuk menggunakan metode *bypass* tertentu, namun secara default UI pendaftaran ditutup.

### 2. Dashboard Panitia (Inputer)
- **Menu Terlihat**: Data Siswa (kosong), Pengaturan SPMB (Read Only), Jalur & Kuota.
- **Menu Dinonaktifkan**: Registrasi, Verifikasi, Pengumuman, Cabut Berkas.
- **Fungsi**: Panitia hanya bisa melihat persiapan tanpa bisa memasukkan data peserta.

### 3. Portal Publik (Frontend / Home Page)
- **Home (http://localhost:8000/)**:
    - **Bagian "Siap Mendaftar?" & Login**: Diubah menjadi pesan **"Pendaftaran Belum Dibuka"** dan menampilkan tanggal pembukaan pendaftaran sesuai jadwal SPMB.
    - **Statistik Pendaftaran**: Disembunyikan (Hidden).
    - **Kuota Per Jalur**: Progress bar/persentase pendaftar disembunyikan. Diganti dengan **Informasi Singkat** daftar kuota tiap jalur (hanya angka kuota, tanpa data pendaftar).
    - **Timeline Pendaftaran**: Tetap ditampilkan untuk informasi jadwal.
- **Halaman Informasi (http://localhost:8000/informasi)**: Tetap aktif dan dapat diakses.
- **Halaman Rekapitulasi & Peringkat**: Dinonaktifkan atau diarahkan kembali ke home.
- **Halaman Pengumuman**: Disembunyikan (Hidden).
- **Keamanan Route**: Segala bentuk HTTP POST ke rute pendaftaran akan menghasilkan respon `403 Forbidden`.
