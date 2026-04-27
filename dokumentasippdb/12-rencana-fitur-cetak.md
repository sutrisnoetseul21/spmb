# Rencana Pengembangan Fitur Cetak Berkas

Dokumen ini merinci rencana implementasi fitur pencetakan dokumen PDF untuk kebutuhan administrasi PPDB. Fitur ini akan dikelompokkan dalam satu halaman sentral dengan antarmuka berbasis kartu aksi.

## 1. Konsep Antarmuka (UI)
Mengikuti gaya halaman "Pencabutan Berkas", halaman Cetak Berkas akan menggunakan tata letak yang bersih dan terorganisir:
- **Kartu Menu:** Setiap jenis dokumen akan memiliki boks/kartu tersendiri yang tersusun dalam grid.
- **Elemen Kartu:** Berisi Ikon, Judul Laporan, Deskripsi Singkat, dan Tombol Aksi (Cetak/Download).
- **Interaktivitas:** Menggunakan modal Filament untuk input parameter tambahan (seperti pilih siswa, pilih tanggal, atau filter jalur) sebelum proses cetak dimulai.

## 2. Daftar Menu Cetak
Berikut adalah daftar dokumen yang direncanakan untuk dapat dicetak:

### A. Cetak Pendaftaran (Bukti Registrasi)
- **Fungsi:** Mencetak formulir bukti pendaftaran siswa sebagai tanda terima resmi.
- **Input:** Pencarian siswa (NISN, No Pendaftaran, atau Nama).
- **Output:** File PDF berisi biodata lengkap, jalur yang dipilih, koordinat lokasi, dan pernyataan kebenaran data.

### B. Cetak Laporan Harian
- **Fungsi:** Mencetak ringkasan aktivitas pendaftaran pada hari tertentu.
- **Input:** Pemilih Tanggal (*Date Picker*).
- **Output:** PDF berisi tabel statistik pendaftaran per jalur pada tanggal tersebut, sangat berguna untuk pelaporan harian ke pimpinan.

### C. Cetak Rekapitulasi Total (Per Sekolah)
- **Fungsi:** Mencetak akumulasi data pendaftaran dari awal hingga saat laporan dicetak.
- **Input:** Dropdown Sekolah (Khusus Superadmin) dan Pilihan Jalur.
- **Output:** Laporan komprehensif berisi total pendaftar, sebaran kategori (jarak/nilai), dan rekapitulasi akhir per sekolah.

### D. Cetak Pengumuman (Hasil Seleksi)
- **Fungsi:** Mencetak daftar siswa yang dinyatakan diterima atau masuk dalam daftar cadangan.
- **Input:** Pilihan Sekolah dan Jalur Pendaftaran.
- **Output:** Daftar nama resmi yang dapat digunakan sebagai lampiran Surat Keputusan (SK) atau untuk ditempel di papan pengumuman sekolah.

## 3. Rencana Teknis
- **Library:** Direncanakan menggunakan `barryvdh/laravel-dompdf` untuk menghasilkan dokumen PDF berkualitas dari template Blade.
- **Template:** Setiap jenis dokumen akan memiliki desain Blade khusus agar sesuai dengan format dokumen resmi (Kop Surat, Tanda Tangan, dll).
- **Keamanan:** Seluruh proses cetak akan tetap mematuhi aturan isolasi data (Admin Sekolah hanya memiliki hak cetak untuk data di sekolah mereka sendiri).
