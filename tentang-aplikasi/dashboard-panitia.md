# Dashboard Panitia

Dashboard Panitia adalah *Admin Panel* sentral yang umumnya dibangun menggunakan Filament PHP untuk mengatur keseluruhan aktivitas penerimaan. Berikut adalah daftar menu yang tersedia secara singkat:

## 1. Dashboard Utama
Menampilkan *Widget* dan *Chart* statistik pendaftaran secara *real-time* (total pendaftar hari ini, pendaftar yang sudah verifikasi, dan sisa kuota).

## 2. Pengaturan SPMB / Master Data
*   **Jadwal & Gelombang:** Mengatur kapan tanggal mulai dan selesai suatu gelombang pendaftaran.
*   **Jalur & Jurusan:** Menambah atau mengedit jalur pendaftaran yang tersedia (Reguler, Prestasi, dsb.) dan kapasitas kuota jurusan.

## 3. Data Pendaftar (Peserta)
Tabel besar (Datatable) yang memuat semua data siswa. Panitia bisa mencari, memfilter berdasarkan jalur/status, melihat profil detail setiap siswa, atau mengedit data jika diperlukan.

## 4. Verifikasi Berkas
Halaman tempat panitia mengecek *preview* file yang diunggah siswa. Panitia memberikan keputusan/tombol aksi: **Validasi** (Setuju) atau **Tolak/Revisi** (dengan menyertakan catatan alasan).

## 5. Ranking & Kelulusan (Live Ranking)
Menu untuk melihat peringkat nilai atau skor tes pendaftar. Panitia dapat menentukan *passing grade* (batas kelulusan) dan mengubah status calon siswa menjadi "Lulus" atau "Tidak Lulus" secara spesifik atau massal.

## 6. Laporan & Cetak (Cetak Berkas)
Fitur *Export* data. Memungkinkan panitia untuk mencetak laporan rekapitulasi data pendaftar dalam bentuk format PDF, Excel, maupun *print* dokumen fisik pendaftar secara langsung.

## 7. Manajemen Pengguna (Role & Permission)
Pengaturan akun-akun panitia. Admin utama bisa menambah akun panitia baru dan membatasi hak akses mereka (misal: Panitia A hanya boleh verifikasi berkas, tidak boleh mengubah pengaturan).
