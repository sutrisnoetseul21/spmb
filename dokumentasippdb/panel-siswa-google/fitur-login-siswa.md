# Rencana Sistem Login & Dashboard Calon Siswa Baru (Google SSO)

Dokumen ini merinci alur logika dan aturan untuk portal login mandiri calon siswa baru, menggunakan integrasi otentikasi Google (Google OAuth / Socialite).

## 1. Alur Otentikasi (Google Login)
Sistem tidak akan menggunakan kombinasi *username/password* tradisional untuk siswa guna memudahkan akses dan mencegah lupa sandi.
*   **Integrasi Google (SSO)**: Siswa mendaftar dan masuk murni menggunakan tombol **"Login with Google"**.
*   **Pencocokan Email**: 
    *   Sistem akan mencocokkan email Google (Gmail) siswa dengan kolom `email` di database peserta pendaftaran.
    *   Jika sebelumnya Panitia mendaftarkan siswa secara manual dan memasukkan email siswa tersebut, maka saat siswa login dengan email Google yang sama, sistem akan otomatis menghubungkan akun tersebut dengan data yang sudah diinput panitia.

## 2. Alur Pasca-Login (Dashboard Siswa Utama)
Setelah siswa berhasil login via Google, terlepas apakah email mereka sudah terdaftar atau belum, mereka akan selalu diarahkan ke sebuah **Dashboard Sederhana**. Dashboard ini bertindak sebagai pusat navigasi dengan 3 menu utama:

### 1. Menu "Cek Data"
*   **Logika Jika Belum Mendaftar**: Sistem akan mendeteksi bahwa email belum terhubung ke data peserta manapun. Akan muncul peringatan: *"Anda belum mendaftar."*
*   **Logika Jika Sudah Mendaftar**: Siswa dapat melihat (atau mengedit, tergantung status) ringkasan biodata dan nilai yang telah mereka inputkan atau yang diinputkan oleh panitia.

### 2. Menu "Daftar Siswa" (Pendaftaran Baru)
*   **Logika Jika Belum Mendaftar**: Siswa diizinkan masuk ke form pengisian biodata untuk memulai pendaftaran. Setelah disimpan, data masuk ke antrean "Draft".
*   **Logika Jika Sudah Mendaftar**: Akses ke form ditutup. Akan muncul peringatan: *"Anda sudah mendaftar, silakan ke menu Cek Data."*

### 3. Menu "Cek Status"
Berisi layar informasi ringkas mengenai posisi pendaftaran siswa saat ini. Notifikasi yang muncul bergantung pada kondisi data:
*   *"Anda belum mendaftar"* (Muncul jika tidak ada data peserta yang terkait dengan email tersebut).
*   *"Status masih menunggu verifikasi"* (Muncul jika siswa sudah mendaftar dan berstatus **Draft**).
*   *"Pendaftaran Anda sudah terverifikasi"* (Muncul jika data siswa telah divalidasi oleh Panitia dan berstatus **Verified**).
*   *(Tambahan)* *"Anda telah mencabut berkas"* (Muncul jika status berstatus **Withdrawn**).

## 3. Hak Akses Dashboard Siswa Berdasarkan Status

Sistem menerapkan pembatasan hak edit (Read-Only) secara ketat berdasarkan status untuk menjaga validitas data panitia.

| Status Saat Ini | Sumber Pendaftaran | Hak Akses Siswa di Dashboard | Keterangan |
| :--- | :--- | :--- | :--- |
| **Draft** | Mandiri | **BISA EDIT** | Siswa dapat mengubah biodata dan nilai hingga ia menekan tombol "Kunci Data" atau Panitia melakukan verifikasi sepihak. |
| **Terverifikasi** | Panitia / Mandiri | **HANYA LIHAT (Read-Only)** | Siswa tidak bisa mengubah apa pun. Jika menemukan kesalahan, sistem akan menampilkan pesan: *"Data Anda telah diverifikasi. Untuk perubahan data, silakan hubungi Panitia PPDB."* |
| **Cabut Berkas** | Panitia | **DIBLOKIR / NOTIFIKASI** | Saat login, siswa hanya melihat layar informasi: *"Anda telah mencabut berkas pendaftaran. Anda tidak dapat melanjutkan proses."* |
| **Diterima / Ditolak** | Panitia | **PENGUMUMAN** | Dashboard berubah menjadi halaman Surat Keterangan Lulus / Tidak Lulus. Hak edit ditutup permanen. |

## 4. Persiapan Teknis (Langkah Selanjutnya)
1.  **Google Cloud Console**: Panitia/Admin mengonfigurasi API Google OAuth 2.0 (Client ID & Secret).
2.  **Laravel Socialite**: Instalasi dan konfigurasi pustaka otentikasi Google di *backend*.
3.  **Tabel & Relasi**: Menambahkan tabel `users` (dengan `role = student`) atau memisahkan tabel otentikasi siswa (misal: otentikasi menggunakan model `Student` langsung yang mengimplementasikan `Authenticatable`).
4.  **Middleware Status**: Membuat *middleware* khusus (contoh: `CheckStudentStatus`) untuk memblokir akses ke halaman form edit jika status sudah *Verified* atau *Withdrawn*.

---
**Catatan**: Pengembangan akan dilakukan secara bertahap (agile). Tahap pertama adalah memastikan *Google Login* berhasil, baru dilanjutkan ke manajemen hak akses *form*.
