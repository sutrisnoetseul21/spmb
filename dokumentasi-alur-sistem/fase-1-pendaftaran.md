# Fase 1: Tahap Pendaftaran (Pengumpulan Data)

## Definisi Fase
Masa aktif di mana sekolah secara resmi membuka pintu bagi calon peserta didik untuk mendaftar, baik secara mandiri (online) maupun dibantu oleh panitia loket (offline/manual).

## Kondisi Sistem Utama
- **Status Fase ID**: `1`
- **Penerimaan Data Baru**: **Terbuka Penuh**

## Aturan Akses (UI & Backend)

### 1. Panel Admin (Superadmin / Admin Sekolah)
- **Monitor Real-time**: Admin memantau jumlah pendaftar per hari melalui halaman statistik atau rekapitulasi.
- **Batasan**: Sebaiknya Admin tidak mengubah "Dasar Seleksi" atau "Kuota" di tengah Fase 1 agar tidak membingungkan pendaftar.

### 2. Dashboard Panitia (Inputer)
- **Menu Terbuka Penuh**: Menu "Registrasi", "Data Siswa", "Berkas Siswa" menyala dan berfungsi normal.
- **Aksi Diizinkan**: 
  - Menginput data peserta baru secara manual.
  - Mengedit formulir pendaftar yang statusnya masih "Draft" (belum difinalisasi).
- **Aksi Dinonaktifkan**: Menu "Verifikasi", "Pengumuman", dan "Daftar Ulang" belum bisa digunakan.

### 3. Portal Publik (Frontend / Home Page)
- **Home (http://localhost:8000/)**:
    - **Bagian Registrasi**: Tombol "Daftar Sekarang" dan "Login" aktif sepenuhnya.
    - **Statistik Pendaftaran**: Ditampilkan secara real-time.
    - **Kuota Per Jalur**: Progress bar dan persentase pendaftar ditampilkan.
- **Halaman Informasi (http://localhost:8000/informasi)**: Tetap aktif.
- **Halaman Rekapitulasi & Peringkat**: **Mulai Aktif** dan dapat diakses oleh publik.
- **Halaman Pengumuman**: Menampilkan pesan: **"Pengumuman hasil seleksi dibuka pada tanggal [Tanggal Pengumuman]."**
- **Keamanan Route**: Route POST untuk pendaftaran dibuka.
