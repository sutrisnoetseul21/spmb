# Migrasi Daftar Peserta dari Filament Table ke Livewire Biasa

Tanggal: 1 Mei 2026

## Latar Belakang

Halaman `daftar peserta` semula memakai `Filament Table` di dalam komponen `FrontendParticipantList`.

Masalah utama yang berulang:

- area footer pagination `Showing ... result` sulit dirapikan
- kontrol `Per page` sering berantakan karena mengikuti struktur grid bawaan Filament
- override CSS menjadi terlalu agresif dan rapuh
- struktur class/markup Filament membuat penyesuaian UI publik lebih sulit daripada halaman admin

Kesimpulan diskusi:

- `Filament` cocok untuk percepatan admin panel
- `Livewire` biasa lebih cocok untuk tampilan publik yang perlu kontrol HTML/CSS penuh

Karena itu tabel peserta dipindahkan ke `Livewire` biasa.

## Backup Sebelum Migrasi

Backup file lama disimpan di folder:

`dokumentasippdb/backup-daftar-peserta/`

Isi backup:

- `FrontendParticipantList.filament-backup.php`
- `frontend-participant-list.filament-backup.blade.php`
- `daftar-peserta.before-livewire-backup.blade.php`

Backup ini menyimpan versi saat tabel masih berbasis Filament.

## File yang Diubah

### 1. `app/Livewire/FrontendParticipantList.php`

Diubah dari komponen Filament Table menjadi komponen Livewire biasa.

Fungsi yang sekarang ditangani langsung:

- query data peserta aktif berdasarkan `school_info_id`
- pencarian live
- sorting kolom
- pagination
- pilihan `perPage`
- mapping badge status

### 2. `resources/views/livewire/frontend-participant-list.blade.php`

View sekarang memakai markup tabel custom.

Bagian yang dibuat manual:

- toolbar judul + search
- header tabel sortable
- isi tabel
- badge jalur dan status
- tombol `Cetak`
- footer custom berisi:
  - `Showing x to y of z results`
  - `Per page`
  - tombol pagination

### 3. `resources/views/daftar-peserta.blade.php`

Diubah agar:

- tidak lagi bergantung pada style tabel Filament
- tidak lagi memanggil `@filamentStyles`
- tidak lagi memanggil `@filamentScripts`
- memakai CSS custom khusus tabel Livewire

## Keuntungan Setelah Migrasi

- struktur HTML tabel sepenuhnya bisa dikontrol
- footer `Showing` dan `Per page` tidak lagi bergantung pada grid internal Filament
- styling lebih stabil
- lebih mudah di-maintain untuk halaman publik
- perubahan UI berikutnya cukup dikerjakan di komponen dan blade biasa

## Catatan Teknis

- route aksi `Cetak` tetap memakai route lama: `admin.students.print`
- relasi yang tetap dipakai:
  - `schoolOfOrigin`
  - `admissionPath`
- sorting untuk kolom relasi dilakukan dengan subquery `orderBy`

## Jika Ingin Kembali ke Versi Filament

Pulihkan file backup dari folder:

`dokumentasippdb/backup-daftar-peserta/`

Lalu salin kembali isi file backup ke:

- `app/Livewire/FrontendParticipantList.php`
- `resources/views/livewire/frontend-participant-list.blade.php`
- `resources/views/daftar-peserta.blade.php`

## Rekomendasi Lanjutan

- jika tampilan publik lain juga banyak override Filament, pertimbangkan pindahkan ke Livewire biasa
- tetap pakai Filament untuk halaman admin internal yang butuh CRUD cepat
- pisahkan styling tabel custom ke file CSS khusus jika komponen publik makin banyak
