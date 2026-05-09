# Rencana Implementasi Fitur Backup & Restore Database

Dokumen ini berisi spesifikasi teknis dan strategi keamanan untuk fitur pencadangan (backup) dan pemulihan (restore) database pada aplikasi PPDB.

## 1. Spesifikasi Backup
*   **Format Utama**: SQL Dump (`.sql`) yang dikompresi ke dalam format ZIP (`.zip`).
*   **Komponen yang Dicadangkan**:
    *   Database Utama (`ppdb_spmb`).
    *   (Opsional) Folder `storage/app/public` (Foto siswa, Ijazah, dll).
*   **Penamaan File**: `BACKUP_PPDB_YYYYMMDD_HHMMSS.zip`.
*   **Enkripsi**: File ZIP akan diberi password otomatis yang dihasilkan oleh sistem (Application Key).

## 2. Strategi Keamanan Restore (Proteksi Layer)
Untuk mencegah upload file berbahaya atau kerusakan data, mekanisme berikut wajib diterapkan:

### A. Validasi File (Layer 1)
*   Mengecek Mime Type file (Hanya `application/zip` atau `text/plain`).
*   Mengecek integritas struktur SQL (Mencari header `-- MySQL dump`).
*   Mengecek kecocokan versi database.

### B. Safety Net (Layer 2)
*   **Auto-Backup Before Restore**: Sistem wajib melakukan backup otomatis terhadap database saat ini sebelum menimpanya dengan data baru.
*   **Konfirmasi Password**: Mewajibkan input password admin sebelum proses eksekusi restore dimulai.

### C. Integritas Sistem (Layer 3)
*   **Maintenance Mode**: Aplikasi otomatis masuk ke `php artisan down` selama proses restore berlangsung.
*   **Role Based**: Fitur ini eksklusif hanya untuk level **Superadmin**.

## 3. Alur Kerja (Workflow)
1.  **Pencadangan**: 
    *   Admin klik "Buat Cadangan".
    *   Sistem menjalankan `mysqldump`.
    *   Sistem membungkus SQL ke ZIP.
    *   User mengunduh file cadangan.
2.  **Pemulihan**:
    *   Admin upload file cadangan.
    *   Sistem melakukan verifikasi file (validasi struktur).
    *   Jika valid, sistem meminta konfirmasi password.
    *   Sistem melakukan backup data lama sebagai cadangan darurat.
    *   Proses Restore dijalankan.
    *   Aplikasi kembali online.

## 4. Pengembangan Selanjutnya
*   Otomatisasi backup ke Google Drive atau S3 (Cloud Backup).
*   Fitur "One-Click Rollback" jika restore gagal.

---
*Dibuat pada: 09 Mei 2026*
