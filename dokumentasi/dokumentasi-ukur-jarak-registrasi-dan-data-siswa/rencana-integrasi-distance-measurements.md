# Rencana Integrasi Sistem Distance Measurements ke Pendaftaran

Dokumen ini merinci langkah-langkah untuk mengintegrasikan tabel baru `distance_measurements` ke dalam alur pendaftaran (Panitia & Mandiri), menggantikan logika pencarian data siswa lama.

## 1. Perubahan Logika Komponen (Livewire)

### A. Penyesuaian Properti & State
- Tambahkan variabel `$has_measured_distance` (Boolean) untuk menyimpan status pilihan user (Ya/Belum).
- Tambahkan `$registration_code` atau `$search_measurement` untuk input pencarian data di tabel baru.
- Tambahkan `$selected_measurement_data` untuk menyimpan object dari tabel `distance_measurements`.

### B. Logika Step 1 (Pilih Jalur)
- **Jalur Zonasi (Jarak)**:
    - Munculkan pertanyaan: "Apakah peserta sudah melakukan ukur jarak sebelumnya?"
    - Jika **YA**: Munculkan input pencarian berdasarkan Nama/NIK/NISN (atau Kode Registrasi) yang menarik data dari `distance_measurements`.
    - Jika **BELUM**: Tampilkan pesan bahwa jarak akan diisi secara manual atau dilewati sementara.
- **Jalur Prestasi (Nilai)**:
    - **SAMA** dengan Zonasi, munculkan pertanyaan ukur jarak.
    - Info jarak yang ditemukan harus ditampilkan di bagian bawah ringkasan nilai pada Step Akademik/Nilai.

### C. Logika Wizard (Step-by-Step)
- **Input Manual Jarak**:
    - Jika pada Step 1 user memilih **BELUM** ukur jarak, maka kolom "Jarak ke Sekolah" di **Step Data Periodik** harus **DISEMBUNYIKAN (Hidden)**.
    - Hal ini dilakukan untuk menjaga integritas data dan memfasilitasi alur "Pindah Jalur" di masa depan yang akan mewajibkan ukur jarak resmi.

## 2. Perubahan Tampilan (UI/Blade)

### A. Step 1 (Partial Step 1)
- Tambahkan blok kondisional `@if($has_measured_distance === null)` untuk menampilkan pilihan tombol (Ya/Belum).
- Tambahkan komponen pencarian data dari tabel `distance_measurements`.

### B. Step Akademik (Khusus Prestasi)
- Jika data jarak ditemukan, tampilkan card ringkasan jarak (Jarak dalam meter + Bukti Foto) di bawah input nilai rapor.

### C. Step Periodik
- Berikan direktif `@if($has_measured_distance === false)` atau logic serupa untuk menyembunyikan input jarak manual jika user memilih "Belum" di awal.

## 3. Integrasi Database (Save Logic)
- Saat proses `save()`, pastikan `distance_measurement_id` tersimpan ke tabel `students` atau tabel pendaftaran terkait.
- Update kolom `is_used` di tabel `distance_measurements` menjadi `true` setelah pendaftaran berhasil disimpan.

---

## 4. Rencana Implementasi
1. [x] Update `RegistrationDataForm` atau Form Object terkait untuk menampung ID pengukuran.
2. [x] Modifikasi `FrontendRegistrationV3.php` (Panitia) & `MandiriRegistrationV3.php` (Mandiri).
3. [x] Update View Partials `step1.blade.php`, `step5.blade.php`, dan `step6.blade.php`.
4. [x] Testing klaim data menggunakan `registration_code`.

---
**Status: SELESAI (2026-05-12)**
