# Rencana Implementasi Fitur Backup & Restore (V2 - Enhanced)

Dokumen ini berisi spesifikasi teknis, strategi keamanan, dan rencana implementasi untuk fitur pencadangan (backup) dan pemulihan (restore) pada aplikasi SPMB.

## 1. Spesifikasi Backup

### A. Database Backup
*   **Format**: SQL Dump (`.sql`) yang dikompresi ke dalam ZIP (`.zip`).
*   **Teknologi**: Menggunakan `spatie/laravel-backup` yang mendukung driver `mysql` dan `pgsql`.
*   **Deteksi Otomatis**: Sistem akan mendeteksi `DB_CONNECTION` di `.env` untuk menentukan perintah dump yang sesuai (`mysqldump` atau `pg_dump`).
*   **Penamaan File**: `DB_SPMB_YYYYMMDD_HHMMSS.zip`.

### B. Storage Backup
*   **Komponen**: Seluruh isi folder `storage/app/public` (Foto siswa, scan berkas, logo sekolah).
*   **Format**: ZIP Archive.
*   **Penamaan File**: `STORAGE_SPMB_YYYYMMDD_HHMMSS.zip`.

### C. Data Export (Excel)
*   **Tujuan**: Data portabel yang bisa dibaca manusia tanpa perlu sistem database.
*   **Teknologi**: Menggunakan `maatwebsite/excel`.
*   **Cakupan**: Data Peserta, Orang Tua, dan Nilai.

## 2. Strategi Keamanan & Integritas

### A. Validasi Multi-Layer
1.  **Role Check**: Hanya role `superadmin` dan `admin_sekolah` yang bisa mengakses menu ini.
2.  **File Validation**: Verifikasi integritas file ZIP sebelum proses restore dimulai.
3.  **Driver Match**: Memastikan file backup SQL sesuai dengan driver database yang sedang aktif (misal: tidak merestore dump PostgreSQL ke MySQL).

### B. Safety First Restore
*   **Maintenance Mode**: Aplikasi otomatis `php artisan down` saat proses restore berjalan untuk mencegah inkonsistensi data.
*   **Pre-Restore Backup**: Sistem secara otomatis melakukan backup database aktif saat ini sebelum menimpanya dengan data dari file restore.
*   **Timeout Handling**: Menggunakan `set_time_limit(0)` atau Job Queue jika file backup sangat besar.

## 3. Alur Kerja (Workflow)

### Proses Backup
1.  Admin masuk ke menu **Pengaturan Aplikasi > Backup & Restore**.
2.  Admin memilih tipe backup (DB, Storage, atau Excel).
3.  Sistem memproses file di server.
4.  File tersedia untuk diunduh (atau otomatis terunduh).

### Proses Restore
1.  Admin mengunggah file cadangan (`.zip` atau `.sql`).
2.  Sistem melakukan pengecekan tipe file dan validitas.
3.  Admin memasukkan password konfirmasi.
4.  Sistem masuk ke Mode Pemeliharaan.
5.  Sistem mencadangkan data saat ini (Safety Backup).
6.  Sistem menjalankan perintah restore (DB atau Extract ZIP untuk Storage).
7.  Aplikasi kembali online.

## 4. Rencana Teknis Implementasi

*   **Library Utama**: 
    - `spatie/laravel-backup` (Core Backup Logic)
    - `maatwebsite/excel` (Excel Export)
*   **Interface**: Tab baru pada komponen Livewire `PengaturanAplikasi`.
*   **Storage**: Menggunakan disk `local` atau `public` untuk penyimpanan sementara hasil backup sebelum diunduh.

---
*Terakhir Diperbarui: 11 Mei 2026*

### Dokumen Terkait:
- [Solusi Backup Docker](file:///home/projek/ppdb-app-one-school/dokumentasi/dokumentasi-backup-restore/solusi-backup-docker.md)
- [Panduan Install Server Baru](file:///home/projek/ppdb-app-one-school/dokumentasi/dokumentasi-backup-restore/install-backup-restore-server-baru.md)
