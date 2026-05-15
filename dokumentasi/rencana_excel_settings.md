# Implementasi Export & Import Pengaturan via Excel

Rencana ini bertujuan untuk memudahkan pengelolaan konfigurasi aplikasi (Settings) dengan menggunakan format Excel (XLSX). User dapat mengunduh seluruh pengaturan yang telah diinput dan mengunggahnya kembali tanpa perlu melakukan backup database penuh.

## User Review Required

> [!IMPORTANT]
> Mohon Bapak periksa alur kerja berikut:
> 1. **Cakupan Data**: Data yang akan masuk ke Excel adalah:
>    - Isi tabel `app_settings` (Semua konfigurasi aplikasi, toggle fitur, teks home, dll).
>    - Isi tabel `school_infos` (Profil sekolah, alamat, kontak).
>    - *Opsional*: Apakah Bapak ingin Jadwal Kegiatan dan Jalur Pendaftaran juga dimasukkan ke Excel ini?
> 2. **File Gambar**: Logo sekolah dan gambar slider tidak bisa masuk ke dalam Excel secara fisik, hanya "nama file"-nya saja yang tersimpan. Jadi, logo tetap harus di-upload manual jika melakukan pindah server.
> 3. **Format Excel**: Saya akan membuat format yang sederhana (Kolom A: Nama Pengaturan, Kolom B: Nilai) agar Bapak mudah mengeditnya di Excel.

## Proposed Changes

### 1. Pembuatan Class Export (`app/Exports/SettingsExport.php`)
- Membuat logika untuk menarik semua data key-value dari tabel pengaturan.
- Mengelompokkan data berdasarkan kategori (Umum, SPMB, Profil Sekolah) agar rapi di Excel.

### 2. Pembuatan Class Import (`app/Imports/SettingsImport.php`)
- Membuat logika untuk membaca file Excel baris demi baris.
- Melakukan `updateOrCreate` ke database sehingga jika pengaturan sudah ada akan diperbarui, jika belum akan dibuat baru.

### 3. Integrasi UI (`app/Livewire/Panitia/PengaturanAplikasi.php`)
- Menambah fungsi `exportSettings()` yang akan memicu download file Excel.
- Menambah fungsi `importSettings()` yang akan menangani upload file Excel.
- Menambahkan tombol aksi di Tab "Backup & Restore" (atau tab baru "Impor/Ekspor") pada halaman Pengaturan Aplikasi.

## Verification Plan

### Automated Tests
- Menjalankan unit test untuk memastikan class Export menghasilkan file XLSX yang valid.
- Mencoba mengimpor file Excel yang dimodifikasi manual untuk memastikan data di database berubah.

### Manual Verification
1. Klik **"Download Pengaturan (Excel)"**.
2. Buka file Excel, coba ubah "Nama Situs" di dalam Excel tersebut, lalu simpan.
3. Klik **"Upload Pengaturan (Excel)"** dan pilih file yang sudah diubah tadi.
4. Refresh halaman, pastikan "Nama Situs" sudah berubah sesuai dengan yang Bapak edit di Excel.
