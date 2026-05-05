# Dokumentasi Akun: Superadmin

Akun **Superadmin** adalah tingkat akses tertinggi dalam sistem PPDB. Pengguna dengan peran ini memiliki kendali penuh atas seluruh aspek aplikasi dan data.

## Karakteristik Utama
- **Akses Global**: Memiliki izin untuk melihat, menambah, mengubah, dan menghapus data di seluruh modul sistem.
- **Manajemen Pengguna**: Bertanggung jawab untuk mengelola akun pengguna lain, termasuk pembuatan akun Admin Sekolah dan Input Peserta.
- **Konfigurasi Sistem**: Mengatur parameter global seperti Tahun Akademik, Jalur Pendaftaran, dan Rentang Skor/Jarak.

## Daftar Izin (Permissions)
Berdasarkan kebijakan sistem, Superadmin memiliki izin berikut:
- `view_any_superadmin`: Melihat daftar seluruh pengguna.
- `create_superadmin`: Menambah pengguna baru.
- `update_superadmin`: Mengubah data pengguna.
- `delete_superadmin`: Menghapus pengguna.
- `manage_roles`: Mengelola peran (roles) dan izin (permissions) melalui Filament Shield.

## Tanggung Jawab
1. Memastikan seluruh konfigurasi master data sudah benar sebelum pendaftaran dibuka.
2. Melakukan audit terhadap aktivitas pengguna lain di dalam sistem.
3. Menangani kendala teknis tingkat tinggi yang berkaitan dengan data master.
