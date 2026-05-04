# 01 — Ringkasan Fitur Login Siswa

## Latar Belakang

Sebelumnya aplikasi PPDB hanya memiliki login untuk Panitia. Siswa calon pendaftar tidak memiliki portal mandiri. Fitur ini menambahkan sistem login khusus siswa menggunakan **Google SSO (Single Sign-On)** agar siswa dapat:

1. Login dengan akun Google pribadi mereka.
2. Melihat Dashboard Portal Siswa.
3. Mengisi form pendaftaran mandiri.
4. Memantau status verifikasi berkas secara real-time.

---

## Arsitektur Sistem

```
[Siswa] → Login Google → Google OAuth → Callback Laravel
    ↓
Cek email di tabel `students`
    ├── Sudah ada? → Login guard:student → Dashboard Siswa
    └── Belum ada? → Simpan data di Session → Dashboard Siswa (belum punya data)
                            ↓
                    Klik "Daftar Siswa"
                            ↓
                    /pendaftaran-siswa (form diisi)
                            ↓
                    Data disimpan ke DB + google_id + avatar
                            ↓
                    Auto-login guard:student → Dashboard Siswa
```

---

## Guard & Provider Terpisah

Sistem menggunakan **Guard terpisah** agar sesi Siswa dan Panitia tidak saling mengganggu:

```
Guard: student     → Model: App\Models\Student
Guard: web         → Model: App\Models\User (Panitia)
Guard: sanctum     → Model: App\Models\User (Admin Filament)
```

---

## Fitur Dashboard Siswa

Dashboard `/dashboard-siswa` memiliki **4 menu**:

| Menu | Kondisi Sudah Daftar | Kondisi Belum Daftar |
|---|---|---|
| **Beranda** | Tampil 3 kartu menu besar + info status | Tampil 3 kartu menu besar |
| **Cek Data** | Menampilkan biodata lengkap | Peringatan "Belum Mendaftar" |
| **Daftar Siswa** | Info "Sudah Mendaftar" + link Cek Data | Tombol ke `/pendaftaran-siswa` |
| **Cek Status** | Badge status: Draft / Verified / Withdrawn | Peringatan "Belum Mendaftar" |

---

## Keamanan Data

- Status pendaftaran **selalu dimulai `draft`** meski diisi siswa sendiri.
- Hanya Panitia yang bisa mengubah status dari `draft` ke `verified`.
- Form `/pendaftaran` (milik Panitia) **tidak bisa diakses** oleh siswa — diproteksi middleware `auth` + `role`.
- Siswa yang mencoba akses `/pendaftaran` akan dilempar ke halaman login panitia.
