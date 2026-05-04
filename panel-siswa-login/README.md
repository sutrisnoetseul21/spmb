# Panel Siswa — Sistem Login Google SSO

Folder ini berisi dokumentasi lengkap implementasi fitur **Login Google (SSO) khusus Siswa** pada aplikasi PPDB.

---

## Daftar Dokumen

| File | Isi |
|---|---|
| `01-ringkasan-fitur.md` | Gambaran umum arsitektur & fitur yang dibangun |
| `02-daftar-file.md` | Semua file yang dibuat dan dimodifikasi |
| `03-panduan-lokal.md` | Cara menjalankan di lingkungan lokal |
| `04-panduan-vps.md` | **Panduan deploy & konfigurasi di VPS produksi** |
| `05-alur-pengguna.md` | Diagram alur login & pendaftaran siswa |

---

## Quick Summary

- Siswa login menggunakan **akun Google** (OAuth 2.0 via Laravel Socialite).
- Sistem auth siswa **terpisah** dari akun Panitia/Admin.
- Siswa baru diarahkan ke **Dashboard Siswa** → baru bisa mengisi form pendaftaran mandiri.
- Form pendaftaran siswa ada di `/pendaftaran-siswa` (terpisah dari `/pendaftaran` milik Panitia).
- Status pendaftaran selalu dimulai dari `draft` dan hanya bisa diubah oleh Panitia.
