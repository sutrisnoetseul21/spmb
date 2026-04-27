# Dokumentasi Sistem Pelaporan dan Rekapitulasi

Dokumen ini menjelaskan implementasi fitur pelaporan pada aplikasi PPDB, yang mencakup Rekapitulasi (Laporan Ringkas) dan Laporan Harian dengan dukungan Multi-Tenancy.

## 1. Rekapitulasi (Laporan Ringkas)
Halaman ini menyajikan akumulasi data pendaftaran dari awal hingga saat ini.
- **Tujuan:** Memberikan gambaran umum statistik pendaftaran lintas jalur dan waktu.
- **Fitur Utama:**
    - **Total Pendaftar:** Angka besar yang menunjukkan total siswa terdaftar.
    - **Statistik Harian Per Jalur:** Tabel kronologis yang menunjukkan pertumbuhan pendaftar setiap harinya untuk setiap jalur.
    - **Detail Range:** Ringkasan jumlah pendaftar berdasarkan Range Jarak (untuk jalur zonasi) atau Range Nilai (untuk jalur prestasi).

## 2. Laporan Harian
Halaman ini dikhususkan untuk memantau aktivitas pendaftaran pada tanggal tertentu.
- **Filter Tanggal:** Dilengkapi dengan pemilih tanggal (*Date Picker*) yang memungkinkan admin melihat data historis per hari.
- **Fokus Data:** Berbeda dengan Rekapitulasi, seluruh angka dan tabel pada halaman ini hanya menghitung pendaftar yang melakukan registrasi pada tanggal yang dipilih.

## 3. Implementasi Multi-Tenancy (Keamanan Data)
Kedua halaman laporan di atas telah menerapkan standar keamanan data sekolah yang ketat:
- **Admin Sekolah:**
    - Hanya dapat melihat data siswa yang mendaftar di sekolah mereka sendiri.
    - Filter "Sekolah Tujuan" disembunyikan secara otomatis.
    - Query database secara otomatis dibatasi berdasarkan `school_info_id` dari user yang sedang login.
- **Superadmin:**
    - Memiliki akses penuh untuk melihat data akumulasi seluruh sekolah secara nasional/daerah.
    - Tersedia filter dropdown untuk beralih antara tampilan "Semua Sekolah" atau memilih sekolah spesifik.

## 4. Filter Dinamis
Sistem menggunakan teknologi Livewire untuk memastikan data diperbarui secara *real-time* tanpa perlu memuat ulang halaman:
- Mengubah pilihan **Sekolah**, **Jalur**, atau **Tanggal** akan langsung memperbarui seluruh kartu statistik dan tabel di bawahnya.
- Deskripsi pada kartu statistik akan menyesuaikan secara otomatis (misalnya: "Akumulasi pendaftar di SMA N 1..." vs "Akumulasi pendaftar dari semua sekolah").

## 5. Lokasi File
- **Class Laporan:** `app/Filament/Pages/Laporan.php`
- **Class Laporan Harian:** `app/Filament/Pages/LaporanHarian.php`
- **View Laporan:** `resources/views/filament/pages/laporan.blade.php`
- **View Laporan Harian:** `resources/views/filament/pages/laporan-harian.blade.php`
