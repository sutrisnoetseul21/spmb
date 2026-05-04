# 05 — Alur Pengguna (User Flow)

## Alur 1: Siswa Baru (Belum Pernah Daftar)

```
Siswa buka /login-siswa
    ↓
Klik "Masuk dengan Google"
    ↓
Pilih akun Google di halaman Google
    ↓
Google redirect ke /auth/google/callback
    ↓
Sistem cek: email ada di tabel students? 
    → TIDAK
    ↓
Data Google (nama, email, avatar, google_id) 
disimpan di SESSION (sementara, BUKAN ke database)
    ↓
Redirect ke /dashboard-siswa
    ↓
Dashboard tampil:
  - Nama dari Session Google
  - Menu "Cek Data" → Peringatan "Belum Mendaftar"  
  - Menu "Daftar Siswa" → Tombol ke form pendaftaran ✅
  - Menu "Cek Status" → Peringatan "Belum Mendaftar"
    ↓
Siswa klik "Isi Formulir Pendaftaran"
    ↓
Buka /pendaftaran-siswa
  - Nama & Email sudah terisi otomatis dari Session Google
    ↓
Siswa lengkapi semua data (6 langkah)
    ↓
Klik Simpan
    ↓
Data tersimpan di database:
  - status_seleksi = 'draft'
  - google_id = dari session
  - avatar = dari session
    ↓
Session Google dibersihkan
    ↓
Siswa otomatis LOGIN (guard:student)
    ↓
Redirect ke /dashboard-siswa
  - Status: DRAFT ✅
```

---

## Alur 2: Siswa yang Sudah Pernah Daftar

```
Siswa buka /login-siswa
    ↓
Klik "Masuk dengan Google"
    ↓
Google redirect ke /auth/google/callback
    ↓
Sistem cek: email ada di tabel students?
    → YA
    ↓
Update google_id & avatar di database
    ↓
LOGIN otomatis (guard:student)
    ↓
Redirect ke /dashboard-siswa
    ↓
Dashboard tampil:
  - Nama dari database
  - Menu "Cek Data" → Biodata lengkap ✅
  - Menu "Daftar Siswa" → Info "Sudah Mendaftar"
  - Menu "Cek Status" → Badge status (Draft/Verified/dll) ✅
```

---

## Alur 3: Siswa Coba Akses Halaman Panitia

```
Siswa (login via Google, guard:student) 
buka /pendaftaran
    ↓
Middleware `auth` (guard:web) mendeteksi: 
  tidak ada sesi Panitia yang aktif
    ↓
Redirect ke /login-panitia
  (Siswa tidak bisa masuk ke form milik panitia)
```

---

## Alur 4: Logout

```
Siswa klik tombol Keluar di header
    ↓
POST /logout-siswa
    ↓
Auth::guard('student')->logout()
Session dihancurkan
    ↓
Redirect ke /login-siswa
```

---

## Status Pendaftaran

| Status | Keterangan | Diubah Oleh |
|---|---|---|
| `draft` | Baru saja daftar, menunggu verifikasi | Sistem (otomatis saat daftar) |
| `verified` | Berkas sudah diverifikasi panitia | Panitia / Admin |
| `withdrawn` | Berkas dicabut | Panitia / Admin |
