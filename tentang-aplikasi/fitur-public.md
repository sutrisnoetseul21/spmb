# Fitur Area Publik

Area Publik adalah halaman situs web yang dapat diakses pengunjung (publik) tanpa memerlukan proses otentikasi (login). Berikut adalah penjelasan tautan (link) dan logikanya:

## 1. Beranda (Home) / Landing Page
*   **Fungsi:** Menampilkan sambutan, *Call to Action* (tombol Daftar Sekarang), serta ringkasan jadwal dan program.
*   **Logika:** Sistem mengambil data pengaturan pendaftaran yang sedang berstatus "Aktif" di database untuk menentukan apakah tombol pendaftaran dimunculkan atau disembunyikan.

## 2. Informasi Jalur Pendaftaran & Persyaratan
*   **Fungsi:** Menjelaskan kepada pengunjung mengenai jalur apa saja yang dibuka (misal: Prestasi, Zonasi, Reguler) beserta syarat-syaratnya.
*   **Logika:** Melakukan *query* ke tabel jalur pendaftaran. Hanya jalur yang masa aktifnya sesuai dengan tanggal hari ini yang akan ditampilkan ke publik.

## 3. Fitur Cari / Cek Status Pendaftaran
*   **Fungsi:** Memudahkan pendaftar mengecek progres berkas atau kelulusan mereka dengan cepat.
*   **Logika:** 
    *   Pengunjung memasukkan nomor unik (seperti Nomor Registrasi atau NISN) pada *input box*.
    *   Sistem (via Livewire) mengirimkan *request* pencarian ke tabel pendaftar secara langsung (tanpa reload).
    *   Jika cocok, sistem me-return data berupa: Nama yang disamarkan sebagian (demi privasi), dan Status (misal: "Sedang Diverifikasi" atau "LULUS").
    *   Jika tidak ada, muncul pesan "Data tidak ditemukan".

## 4. Halaman Pendaftaran (Register)
*   **Fungsi:** Gerbang awal calon siswa untuk mendapatkan hak akses ke sistem.
*   **Logika:** Form registrasi memvalidasi email, password, dan NISN. Jika valid, *user* baru dibuat dengan *role* "Siswa", dan pengguna akan langsung di-redirect (diarahkan) ke Dashboard Siswa untuk melengkapi tahap selanjutnya.
