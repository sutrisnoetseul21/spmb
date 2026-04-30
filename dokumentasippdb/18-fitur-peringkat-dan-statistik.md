# Dokumentasi Pengerjaan: Fitur Peringkat & Statistik Publik

> **Tanggal Pengerjaan:** 30 April 2026  
> **Nomor Dokumen:** 18  
> **Status:** ✅ Selesai

---

## Ringkasan Pekerjaan

Pada sesi ini telah diselesaikan dua modul utama untuk dashboard publik: **Peringkat Pendaftaran Real-Time** dan **Statistik Pendaftaran & Persaingan**.

---

## 1. Fitur Peringkat Pendaftaran (`/peringkat`)

Halaman ini memungkinkan pendaftar untuk memantau posisi mereka secara real-time berdasarkan sekolah dan jalur yang dipilih.

### Fitur Utama:
- **Pencarian Nomor Pendaftaran:** Menemukan posisi siswa dengan highlight kuning dan status "Diterima/Tidak Diterima".
- **Filter Sekolah & Jalur:** Memungkinkan melihat semua jalur sekaligus atau memfilter jalur spesifik.
- **Logika Ranking Otomatis:**
    - **Jalur Zonasi:** Diurutkan berdasarkan `jarak_sekolah_meter` (terdekat ke terjauh).
    - **Jalur Prestasi/Nilai:** Diurutkan berdasarkan `skor_akhir` (tertinggi ke terendah).
- **Indikator Batas Aman:** Menampilkan garis pemisah "--- BATAS AMAN KUOTA DITERIMA ---" sesuai kuota masing-masing jalur.
- **Status Kuota:** Label dinamis "Diterima" (di dalam kuota) dan "Tidak Diterima" (di luar kuota).

---

## 2. Fitur Statistik Publik (`/statistik`)

Halaman ringkasan data pendaftaran untuk memberikan transparansi kepada masyarakat.

### Fitur Utama:
- **Kartu Ringkasan (Top Stats):**
    - Total Daya Tampung (DT) - Semua sekolah.
    - Total Pendaftar Terverifikasi.
    - Rasio Persaingan Global (Pendaftar per Kursi).
- **Distribusi Jalur (Horizontal Bar Chart):** Menampilkan jumlah pendaftar per jalur (Zonasi, Prestasi, Afirmasi, Pindah Tugas).
- **Top 5 Sekolah Terpopuler:** Tabel yang menampilkan sekolah dengan pendaftar terbanyak, lengkap dengan rasio keketatan (Ketat/Sedang/Longgar).
- **Link CTA:** Tombol cepat menuju halaman peringkat.

---

## 3. Perbaikan Teknis & Bug

- **Perbaikan JS Filter:** Memperbaiki bug di mana filter sekolah tidak bisa di-submit jika dropdown jalur belum di-render (conditional render).
- **Optimasi Query:** Penggunaan `with()` dan `groupBy()` untuk memastikan data statistik ditarik secara efisien.
- **Integrasi Navigasi:** Semua menu di Header (Informasi, Kuota, Peringkat, Statistik) telah aktif di seluruh halaman publik.

---

## Daftar File yang Terlibat

| File | Keterangan |
|------|------------|
| `routes/web.php` | Penambahan route `/peringkat` dan `/statistik` |
| `resources/views/peringkat.blade.php` | View Peringkat baru |
| `resources/views/statistik.blade.php` | View Statistik baru |
| `resources/views/welcome.blade.php` | Update link navigasi |
| `resources/views/informasi.blade.php` | Update link navigasi |
| `resources/views/kuota-pendaftaran.blade.php` | Update link navigasi |
| `app/Models/Student.php` | Digunakan untuk query ranking & statistik |
| `app/Models/AdmissionPath.php` | Digunakan untuk query kuota & dasar seleksi |
