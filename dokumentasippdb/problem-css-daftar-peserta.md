# Dokumentasi Solusi CSS Tabel Daftar Peserta (Filament V3)

Dokumen ini merangkum berbagai kendala tampilan (UI/UX) yang terjadi pada halaman **Daftar Peserta** (`daftar-peserta.blade.php`) dan bagaimana kita menyelesaikan masalah tersebut dengan melakukan *override* CSS agresif terhadap gaya bawaan Filament dan Tailwind CSS.

## 1. Header Tabel Terlalu Lebar & Kurang Solid
**Masalah**: Header bawaan Filament terlalu tinggi (memakan banyak ruang vertikal) dan warnanya kurang selaras dengan tema "Pendaftaran V2".
**Solusi**: 
- Mengurangi padding pada elemen `.fi-ta-header-cell`.
- Memaksa warna latar belakang menjadi solid biru muda (`bg-[#0ea5e9]`) dengan menggunakan `!important` untuk memastikan Tailwind tidak menimpanya.

## 2. Isian Tabel Mepet & Rata Kiri
**Masalah**: Jarak antara teks dan pembatas tabel sangat rapat (*mepet*), membuat data sulit dibaca. Selain itu, Filament secara default me-layout teks rata kiri, sedangkan kebutuhan desain mengharuskan semuanya **rata tengah**, khususnya pada kolom "No. Pendaftaran".
**Solusi**:
- Menambahkan `padding` internal pada `.fi-ta-record-cell` dan elemen `div` (`.fi-ta-col-wrp`, `.fi-ta-text`) di dalamnya.
- Memaksa perataan tengah dengan kombinasi:
  ```css
  text-align: center !important;
  justify-content: center !important;
  margin: auto !important;
  ```
- Khusus untuk kolom pertama ("No. Pendaftaran"), dibuat penargetan menggunakan pseudo-class `:nth-child(1)` agar angka tersebut mutlak berada di tengah sel.

## 3. Data Berlebih di Bawah Nama Siswa
**Masalah**: Terdapat angka aneh (seperti NISN "123") yang terselip di bawah "Nama Lengkap", membuat tabel menjadi sesak.
**Solusi**: 
Ini bukan masalah CSS, melainkan konfigurasi kolom Filament. Diperbaiki melalui file `app/Livewire/FrontendParticipantList.php` dengan menghapus konfigurasi deskripsi (`description`) tambahan di bawah nama.

## 4. Teks "Showing result" Terpotong di Ujung
**Masalah**: Pada area *footer* (Pagination), huruf "S" pada tulisan "Showing 1 result" terpotong karena bergesekan dengan lengkungan bingkai (*rounded corner*), ditambah area footer tersebut sangat rapat (mepet).
**Solusi**:
- Memberikan `padding` horizontal dan vertikal yang lebih lega pada pembungkus `.fi-ta-pagination`, lalu disesuaikan ketebalannya secara spesifik menjadi `0.3rem`.
- Menggeser teks "Showing" dengan CSS `.fi-pagination-overview { margin-left: 0.5rem !important; }`.

## 5. Pilihan "Per Page" Mepet & Duplikat
**Masalah Pertama**: Kotak pilihan "10" (Records per page) memanjang tak beraturan karena terimbas aturan padding "sapu jagat".
**Solusi**: Penargetan CSS disesuaikan hanya untuk teksnya saja, dan `.fi-select-input` diberikan `padding-right: 2rem` agar angka tidak tertimpa panah *dropdown*.

**Masalah Kedua (Kritis)**: Elemen "Per Page" muncul **dua kali** secara berdampingan (misal: "10 v" dan "Per page 10 v").
**Penyebab**: Filament merender versi HP (`.fi-compact`) dan versi Laptop secara bersamaan, lalu menggunakan kelas Tailwind bawaan untuk menyembunyikan versi HP di layar komputer. Perubahan CSS kita (menghapus display yang tersembunyi) menyebabkan keduanya muncul.
**Solusi**: Menyuntikkan *Media Query* untuk secara eksplisit "membunuh" elemen versi HP jika diakses dari layar komputer:
```css
@media (min-width: 640px) {
    .fi-pagination-records-per-page-select.fi-compact {
        display: none !important;
    }
}
```

---
**Catatan Penting untuk Pengembangan Selanjutnya**:
Karena kita menggunakan banyak aturan `!important` untuk menembus proteksi sistem *Shadow DOM* / *utility class* dari Filament 3, jika terjadi perubahan versi Filament di masa depan, file tampilan `resources/views/daftar-peserta.blade.php` harus dicek kembali jika struktur kelas (*class name*) bawaan mereka berubah.
