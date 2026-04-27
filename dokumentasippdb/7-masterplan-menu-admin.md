# Masterplan Pengembangan Menu Admin PPDB

Dokumen ini merinci status menu saat ini, rencana perpindahan, dan tahap pengerjaan untuk meminimalisir error.

## 1. Status Inventaris Menu

| Grup Menu | Nama Menu | Status | Catatan |
| :--- | :--- | :--- | :--- |
| **Dashboard** | Statistik Utama | ✅ Ada | Bawaan Filament |
| **Data Master** | Tahun Pelajaran | ❌ Belum | Perlu Migration & Resource |
| | Informasi Sekolah | ❌ Belum | Perlu Migration & Resource (Singleton) |
| | Jalur Pendaftaran | ✅ Ada | Pindah ke grup "Data Master" |
| | Sekolah Asal | ❌ Belum | Perlu Migration & Resource |
| **Manajemen Pendaftaran** | Data Pendaftar | ✅ Ada | Update Label & Navigation Group |
| | Verifikasi Berkas | ✅ Ada | Sudah di grup yang benar |
| | Live Ranking | ✅ Ada | Sudah di grup yang benar |
| | Pindah Jalur | ❌ Belum | Rencana: Custom Action di Data Pendaftar |
| | Pencabutan Berkas | ❌ Belum | Rencana: Custom Action di Data Pendaftar |
| **Laporan & Statistik** | Rekapitulasi (Laporan) | ✅ Ada | Pindah dari "Manajemen Pendaftaran" |
| | Laporan Harian | ❌ Belum | Perlu Custom Page / Query |
| | Cetak Berkas | ❌ Belum | Integrasi PDF (DomPDF/Browsershot) |
| **Pengaturan PPDB** | Jadwal & Timeline | ❌ Belum | Perlu Migration & Resource |
| | Range Jarak | ✅ Ada | Pindah dari "Pengaturan" |
| | Range Nilai | ✅ Ada | Pindah dari "Pengaturan" |
| | Konfigurasi Aplikasi | ❌ Belum | Perlu Settings Page |
| **Sistem & Akses** | Manajemen Pengguna | ⚠️ Sebagian | Akun admin sudah ada, perlu Resource |
| | Hak Akses (Roles) | ❌ Belum | Gunakan Spatie Permission / Filament Shield |
| | Log Aktivitas | ❌ Belum | Gunakan Spatie Activitylog |

## 2. Rencana Perpindahan (Quick Wins)

Segera update `$navigationGroup` pada file berikut untuk merapikan sidebar:

1.  **`AdmissionPathResource.php`**: Pindah ke `'Data Master'`.
2.  **`Laporan.php`**: Pindah ke `'Laporan & Statistik'`.
3.  **`DistanceRangeResource.php`**: Pindah ke `'Pengaturan PPDB'`.
4.  **`ScoreRangeResource.php`**: Pindah ke `'Pengaturan PPDB'`.
5.  **`StudentResource.php`**: Set grup ke `'Manajemen Pendaftaran'`.

## 3. Tahap Pengerjaan Aman (Anti-Error)

Ikuti urutan ini untuk setiap fitur baru:

1.  **Tahap 1: Database & Model**
    *   Buat Migration: `php artisan make:migration create_xxx_table`
    *   Jalankan Migration: `php artisan migrate` (Pastikan tidak ada error)
    *   Buat Model & Fillable: `php artisan make:model Xxx`

2.  **Tahap 2: Filament Resource**
    *   Buat Resource: `php artisan make:filament-resource Xxx`
    *   Daftarkan `$navigationGroup` sesuai desain di `0-menu-admin.md`.

3.  **Tahap 3: UI & Validation**
    *   Susun `form()` dan `table()` di Resource.
    *   Tambahkan validasi pendaftaran (Required, Unique, dll).

4.  **Tahap 4: Logic Khusus**
    *   Tambahkan Action (Tombol), Filter, atau Custom Pages jika diperlukan.

---
*Dibuat oleh Antigravity untuk membantu strukturisasi PPDB-App.*
