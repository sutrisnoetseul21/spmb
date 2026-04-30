# Dokumentasi Pengerjaan: Fitur Kuota & Daya Tampung Sekolah

> **Tanggal Pengerjaan:** 30 April 2026  
> **Nomor Dokumen:** 17  
> **Status:** ✅ Selesai

---

## Ringkasan Pekerjaan

Pada sesi ini telah diimplementasikan fitur **Kuota Pendaftaran** yang mencakup pendataan kapasitas sekolah (Daya Tampung) dan penampilannya di halaman publik secara dinamis.

---

## Perubahan Struktur Data (Database)

### 1. Migrasi Tabel `school_infos`
Menambahkan kolom `daya_tampung` untuk menyimpan kapasitas total siswa baru per sekolah.
- **File:** `database/migrations/2026_04_30_033346_add_daya_tampung_to_school_infos_table.php`
- **Kolom Baru:** `daya_tampung` (integer, default 0).

### 2. Update Model `SchoolInfo`
- Menambahkan `daya_tampung` ke dalam `$fillable`.
- Menambahkan relasi `hasMany` ke `AdmissionPath`.

---

## Integrasi Admin (Filament)

### Modifikasi `SchoolInfoResource`
- **Form:** Menambahkan input "Total Daya Tampung (DT)" dan "Estimasi Jumlah Kelas" (DT / 32).
- **Table:** Menambahkan kolom "Daya Tampung" dan "Jml Kelas" pada daftar sekolah.

---

## Halaman Publik Kuota Pendaftaran

### 1. Route Baru
- **URL:** `/kuota-pendaftaran`
- **Logika:** Mengambil data sekolah pada tahun ajaran aktif beserta jalur pendaftaran (admission paths) yang terkait.

### 2. Tampilan (`kuota-pendaftaran.blade.php`)
Desain mengikuti referensi dengan fitur:
- **Header & Navbar:** Konsisten dengan dashboard utama.
- **Hero Banner:** Berisi judul pencarian kuota dengan gradien biru.
- **Tabel Dinamis:**
    - Kolom No & Nama Sekolah.
    - Kolom **Total Kelas**: Dihitung otomatis (Daya Tampung ÷ 32, dibulatkan ke atas).
    - Kolom **Total Daya Tampung (DT)**.
    - Kolom **Jalur Pendaftaran**: Menampilkan kuota per jalur (Zonasi, Prestasi, Afirmasi, dll) berdasarkan data di database.
- **Catatan Penting:** Informasi mengenai aturan pembulatan kuota dan kapasitas per kelas.

---

## Teknis Perhitungan

1. **Jumlah Kelas:** `ceil(daya_tampung / 32)`. Sesuai standar operasional di mana satu kelas maksimal berisi 32 siswa.
2. **Kuota per Jalur:** Data diambil langsung dari tabel `admission_paths` yang terhubung ke `school_info_id` dan `academic_year_id` yang sedang aktif.

---

## Daftar File yang Terlibat

| File | Keterangan |
|------|------------|
| `app/Models/SchoolInfo.php` | Update model & relasi |
| `app/Filament/Resources/SchoolInfoResource.php` | Update UI Admin |
| `routes/web.php` | Penambahan route publik |
| `resources/views/kuota-pendaftaran.blade.php` | View frontend baru |
| `resources/views/welcome.blade.php` | Update link navbar |
| `resources/views/informasi.blade.php` | Update link navbar |
| `database/migrations/..._add_daya_tampung...` | Migrasi kolom baru |
