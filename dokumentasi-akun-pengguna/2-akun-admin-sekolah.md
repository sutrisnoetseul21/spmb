# Dokumentasi Akun: Admin Sekolah

Akun **Admin Sekolah** adalah peran yang bertanggung jawab atas operasional pendaftaran pada tingkat sekolah tertentu. Peran ini berfungsi sebagai manajer operasional di lapangan.

## Karakteristik Utama
- **Akses Berbasis Sekolah**: Data yang dapat diakses biasanya dibatasi pada sekolah tempat admin tersebut ditugaskan.
- **Verifikator Data**: Memiliki wewenang untuk memeriksa dan melakukan verifikasi terhadap data calon peserta didik yang telah diinput.
- **Manajemen Operasional**: Mengelola akun petugas pendaftaran (Input Peserta) di bawah naungannya.

## Daftar Izin (Permissions)
Admin Sekolah biasanya memiliki izin yang mencakup:
- `view_any_verification`: Melihat daftar peserta yang perlu diverifikasi.
- `update_verification`: Melakukan verifikasi atau perbaikan data peserta.
- `view_reports`: Mengakses dashboard statistik pendaftaran sekolah.
- `manage_school_info`: Memperbarui informasi profil sekolah.

## Tanggung Jawab
1. Melakukan validasi dokumen fisik peserta dengan data yang ada di sistem.
2. Memberikan status "Verified" atau "Rejected" pada pendaftaran siswa.
3. Memantau kuota pendaftaran sekolah dan melaporkannya kepada Superadmin jika diperlukan.
