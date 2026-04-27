# Progres Implementasi: Sistem Multi-Tahun & Multi-Sekolah PPDB

Dokumen ini mencatat langkah-langkah teknis dan progres pengerjaan sistem PPDB yang mendukung arsip tahun ajaran dan manajemen banyak sekolah (Multi-Tenancy).

## 1. Arsitektur Database & Relasi

### A. Segmentasi Tahun Pelajaran (Arsip Mode)
- [x] **Relasi Transaksional**: Penambahan `academic_year_id` pada tabel `students`, `admission_paths`, `ppdb_schedules`, `distance_ranges`, `score_ranges`.
- [x] **Relasi Sekolah**: Penambahan relasi Many-to-Many antara `school_infos` dan `academic_years` (Tabel Pivot: `academic_year_school_info`). Memungkinkan satu sekolah aktif di banyak tahun ajaran.

### B. Segmentasi Sekolah (Multi-Tenancy)
- [x] **Relasi Pengguna**: Penambahan `school_info_id` pada tabel `users`.
- [x] **Relasi Data**: Penambahan `school_info_id` pada semua tabel transaksional untuk memisahkan data antar sekolah.
- [x] **Integritas**: Penerapan `UNIQUE` constraint pada kolom NPSN di tabel `school_infos`.

---

## 2. Manajemen Pengguna & Hak Akses

Hierarki akses telah disusun menjadi 3 sub-menu utama di bawah grup **Manajemen Pengguna**:

| Menu | Role | Cakupan Akses |
| --- | --- | --- |
| **Akun Superadmin** | `superadmin` | Akses Global (Semua Sekolah & Semua Tahun) |
| **Akun Admin Sekolah** | `admin_sekolah` | Terkunci pada satu Sekolah (NPSN) |
| **Akun Input Peserta** | `input_peserta` | Petugas input/Guru di sekolah tertentu |

**Fitur Keamanan:**
- [x] **Auto-Role Mapping**: Akun otomatis mendapatkan role sesuai menu tempat ia dibuat.
- [x] **Password Confirmation**: Validasi ketik password 2x untuk semua jenis akun.
- [x] **Navigation Guard**: Admin Sekolah tidak bisa melihat menu **Tahun Pelajaran** dan **Informasi Sekolah** (Pengaturan Pusat).

---

## 3. Peningkatan UI/UX (Filament)

- [x] **Dashboard Identitas**: Penambahan widget `WelcomeBanner` yang menampilkan Nama Sekolah, NPSN, dan Tahun Pelajaran aktif secara dinamis.
- [x] **Auto-Redirect**: Semua proses simpan (Create/Edit) otomatis kembali ke halaman daftar (Index).
- [x] **Smart Selectors**: Pilihan sekolah menampilkan Nama + NPSN dengan fitur pencarian.
- [x] **Auto-Filter**: Data otomatis terfilter berdasarkan:
    1. Sekolah milik user yang login.
    2. Tahun Pelajaran yang sedang aktif (Arsip Mode).

---

## 4. Daftar Tugas Tersisa (Checklist)

- [ ] **Integrasi Data Pendaftar**: Menerapkan filter sekolah & tahun pada `StudentResource`.
- [ ] **Otomatisasi Pendaftaran**: Memastikan sistem pendaftaran calon siswa otomatis menarik `academic_year_id` yang sedang aktif.
- [ ] **Setting Jadwal & Timeline**: Melengkapi resource `PpdbSchedule` dengan filter sekolah.
- [ ] **Sekolah Asal**: Melakukan pengisian data master SD/MI secara global (Sudah diset Global TP).

---
**Status Dokumen**: In Progress (Updated)
**Terakhir Diperbarui**: 2026-04-23
**Target Akhir**: Sistem PPDB Multi-Tahun & Multi-Sekolah Siap Produksi.
