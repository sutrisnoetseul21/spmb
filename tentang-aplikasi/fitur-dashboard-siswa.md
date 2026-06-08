# Fitur Dashboard Siswa

Dashboard Siswa adalah portal area anggota khusus yang dirancang untuk calon pendaftar. Akses ke menu-menu di dalamnya sangat bergantung pada *timeline* (jadwal) yang diatur oleh Panitia.

## 1. Beranda Siswa (Status & Timeline)
*   **Deskripsi:** Halaman pertama setelah login. Menampilkan grafik progres pendaftaran (misal: "Langkah 1: Isi Biodata -> Langkah 2: Upload Berkas").
*   **Logika Waktu (Kapan bisa mendaftar?):** Siswa hanya dapat menekan tombol "Lengkapi Data" jika periode gelombang pendaftaran (Tanggal Buka - Tanggal Tutup) masih berlaku. Jika waktu pendaftaran sudah lewat, semua form akan di-*lock* (kunci) dengan status *Read-only*.

## 2. Formulir Biodata
*   **Deskripsi:** Terdiri dari pengisian data diri (Nama, NIK, Tempat/Tgl Lahir, Alamat) dan data Orang Tua / Wali.
*   **Fitur:** Form dinamis berbasis Livewire (misal: saat memilih Provinsi, opsi Kabupaten/Kota otomatis menyesuaikan tanpa perlu reload halaman).

## 3. Unggah Dokumen (Persyaratan)
*   **Deskripsi:** Area bagi siswa untuk mengunggah scan file Ijazah, Kartu Keluarga, dan Pas Foto.
*   **Fitur:** Validasi *real-time* untuk ukuran file (misal maksimal 2MB) dan jenis ekstensi (PDF/JPG/PNG).

## 4. Riwayat Verifikasi
*   **Deskripsi:** Siswa dapat melihat riwayat status berkasnya. Apakah "Menunggu Verifikasi", "Revisi", atau "Disetujui". Jika statusnya "Revisi", siswa akan mendapatkan catatan dari panitia berkas mana yang salah dan harus di-upload ulang.

## 5. Cetak Bukti Pendaftaran
*   **Deskripsi:** Tombol *download* atau cetak.
*   **Logika:** Tombol ini hanya akan aktif atau dapat di-klik *setelah* status verifikasi keseluruhan bernilai "Disetujui / Valid". Jika berkas belum valid, siswa tidak dapat mencetak kartu ujian/bukti daftar.
