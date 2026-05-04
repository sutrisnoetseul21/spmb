# Dokumentasi Pengerjaan: Implementasi Multi-Domain Per Sekolah

> **Tanggal Selesai:** 30 April 2026  
> **Nomor Dokumen:** 20  
> **Status:** ✅ Selesai

---

## 1. Perubahan Struktur Data
Tabel `school_infos` telah diperbarui dengan dua kolom baru:
- **`slug`**: Digunakan untuk akses berbasis path (contoh: `/s/smpn3kedungreja`). Berguna untuk testing dan development.
- **`domain`**: Digunakan untuk akses berbasis domain/subdomain kustom (contoh: `spmb.smpn3kedungreja.sch.id`).

---

## 2. Logika Deteksi Sekolah (Middleware)
Dibuat middleware `ResolveSchoolDomain` yang bekerja dengan urutan:
1. Mendeteksi `Host` dari request. Jika cocok dengan kolom `domain` di database, maka sekolah tersebut diaktifkan.
2. Jika tidak cocok, mengecek apakah ada parameter `{schoolSlug}` di URL. Jika ada, mencari berdasarkan kolom `slug`.
3. Jika sekolah ditemukan, objek sekolah di-share ke seluruh view sebagai variabel `$currentSchool`.

---

## 3. Sistem Routing Baru
`routes/web.php` telah dirombak total untuk mendukung dua mode akses:
- **Mode Domain (Production):** Menggunakan middleware untuk mendeteksi domain.
- **Mode Slug (Development):** Menggunakan prefix `/s/{schoolSlug}`.
- **Mode Global:** Jika diakses via domain utama (misal `localhost`), akan menampilkan data gabungan semua sekolah.

---

## 4. Helper URL Dinamis
Dibuat helper `public_url()` di `app/Helpers/PublicUrlHelper.php`. 
- **Fungsi:** Memastikan link navigasi tetap berada di dalam "konteks" sekolah yang benar.
- **Contoh:** Jika user berada di `/s/smpn3kedungreja/peringkat`, maka link "Informasi" akan otomatis mengarah ke `/s/smpn3kedungreja/informasi`.

---

## 5. Pembaruan UI & UX
- **Filter Peringkat Dinamis:** Pada halaman peringkat, jika sistem mendeteksi sedang berada dalam mode per-sekolah (`$currentSchool` aktif), dropdown **Pilih Sekolah** akan otomatis di-*disable* dan menampilkan nama sekolah yang sedang aktif agar user tidak bingung.
- **Integrasi Navigasi:** Seluruh halaman publik (Beranda, Informasi, Kuota, Peringkat, Statistik) kini mendukung filtering otomatis berdasarkan domain/slug.

---

## 6. Cara Konfigurasi (Admin)
Admin dapat mengatur akses sekolah melalui menu **Informasi Sekolah**:
1. Isi **Slug URL** dengan nama singkat (huruf kecil, tanpa spasi).
2. Isi **Domain Publik** dengan domain/subdomain yang sudah diarahkan ke server.

---

## 7. Status Pekerjaan
- [x] Migrasi Database
- [x] Middleware ResolveSchoolDomain
- [x] Helper PublicUrl
- [x] Re-routing web.php
- [x] Update UI Filter Peringkat
- [x] Testing Path-based & Global
- [x] Dokumentasi Selesai
