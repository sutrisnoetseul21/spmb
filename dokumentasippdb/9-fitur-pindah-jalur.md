# Dokumentasi Fitur Pindah Jalur dan Multi-Sekolah

Dokumen ini mencatat perubahan dan implementasi fitur **Pindah Jalur** serta penyempurnaan pembatasan akses data antar sekolah (Multi-Tenant).

## 1. Halaman Khusus Pindah Jalur
Fitur perpindahan jalur yang awalnya disatukan di dalam halaman `Live Ranking` telah dipisahkan menjadi halaman mandiri untuk mencegah tumpang tindih fungsi dan mempermudah rekam jejak.
- **Lokasi:** Menu `Manajemen Pendaftaran` > `Pindah Jalur`.
- **Tampilan:** Berupa tabel daftar pendaftar (hanya siswa dengan status `verified`, `accepted`, `reserve`).
- **Filter Akses:** 
  - **Superadmin:** Terdapat filter dropdown `Sekolah Tujuan` dan `Jalur` di toolbar tabel untuk memudahkan pencarian lintas sekolah.
  - **Admin Sekolah:** Secara otomatis terkunci (ter-scope) hanya bisa melihat dan memproses siswa dari sekolahnya sendiri.

## 2. Peningkatan Keamanan & Persetujuan Form
Setiap aksi pemindahan jalur kini membutuhkan pertanggungjawaban dan persetujuan eksplisit.
- **Form Wizard Pindah Jalur:**
  1. **Konfirmasi:** Menampilkan informasi ringkas (Nama, NISN, Jalur Saat Ini, Status) dan checkbox "Yakin ingin pindah jalur?".
  2. **Pilih Jalur:**
     - `Jalur Tujuan`: Opsi disaring berdasarkan `school_info_id` dari siswa tersebut dan `academic_year_id` yang sedang aktif. Admin tidak dapat memindahkan siswa ke jalur sekolah lain.
     - `Alasan Pindah Jalur`: Wajib diisi sebagai catatan audit.
     - `Persetujuan Anak`: Checkbox wajib dicentang untuk memastikan bahwa perubahan ini diketahui dan disetujui oleh calon peserta didik.

## 3. Sistem Rekam Jejak (Audit Trail) Pindah Jalur
Untuk memastikan transparansi dan melacak penyalahgunaan, semua aksi pemindahan jalur direkam ke dalam database.
- **Tabel Baru:** `path_change_histories`. Menyimpan riwayat perubahan termasuk `student_id`, `old_path_id`, `new_path_id`, `changed_by_user_id` (admin yang bertugas), serta `alasan`.
- **Catatan Verifikasi Siswa:** Alasan dan log perubahan jalur juga otomatis ditambahkan (append) ke dalam kolom `catatan_verifikasi` milik siswa.
- **Widget Tabel Riwayat:** 
  - Ditambahkan di bagian bawah halaman `Pindah Jalur`.
  - Menampilkan waktu/tanggal, nama anak, jalur lama, jalur baru, nama admin (akun), dan alasan pindah.
  - Widget ini diatur dengan `protected static bool $isDiscovered = false;` agar tidak muncul (bocor) di halaman Dashboard utama Filament.

## 4. Perbaikan Aturan Nomor Pendaftaran
- **Constraint Unik:** Nomor pendaftaran tidak lagi wajib unik secara global. Sistem kini menggunakan index unik gabungan antara `(school_info_id, no_pendaftaran)`. Artinya, `no_pendaftaran` yang sama boleh ada asalkan berada di sekolah yang berbeda.
- **NISN:** Tetap wajib unik secara global.

## 5. Filter Multi-Sekolah pada Laporan (Rekapitulasi)
Halaman Laporan/Rekapitulasi kini mendukung filter sekolah dan jalur pendaftaran untuk konsistensi data.
- **Logika Filter:**
  - **Superadmin:** Dapat melihat statistik seluruh sekolah (default) atau memfilter ke sekolah tertentu menggunakan dropdown di bagian atas.
  - **Admin Sekolah:** Data otomatis disaring hanya untuk sekolah mereka sendiri. Dropdown pemilihan sekolah disembunyikan.
- **Dinamis:** Seluruh kartu statistik (Total Pendaftar, Statistik Harian, dan Laporan per Jalur) akan diperbarui secara otomatis saat filter diubah.

## 6. Laporan Harian
Halaman Laporan Harian memiliki format yang sama dengan Laporan (Rekapitulasi), namun difokuskan pada data per hari.
- **Filter Tanggal:** Dilengkapi dengan *date picker* untuk memilih tanggal laporan yang diinginkan.
- **Scope Data:** Secara default menampilkan data hari ini, dan mendukung filter sekolah serta jalur pendaftaran.
- **Statistik:** Menampilkan total pendaftar harian, sebaran per jalur, serta detail range (jarak/nilai) khusus untuk pendaftar pada tanggal yang dipilih.
