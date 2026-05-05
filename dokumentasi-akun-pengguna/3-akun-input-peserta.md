# Dokumentasi Akun: Input Peserta

Akun **Input Peserta** adalah peran yang ditujukan untuk petugas di loket pendaftaran atau operator yang bertugas membantu proses entri data calon peserta didik.

## Karakteristik Utama
- **Fokus Entri Data**: Fungsi utama akun ini adalah memasukkan data baru ke dalam sistem.
- **Akses Dashboard Terpusat**: Seluruh pekerjaan dilakukan melalui `/dashboard-panitia`.
- **Tanpa Akses Admin Panel**: Akun ini **tidak diizinkan** masuk ke halaman `/adminspmb` (Filament Admin Panel).
- **Sistem Izin Granular**: Hak akses ke menu dashboard (seperti Pindah Jalur, Cabut Berkas, dll) diatur secara fleksibel oleh Admin Sekolah melalui menu Izin Akses.

## Daftar Izin (Dashboard Permissions)
Izin akses dapat dikelola secara individual oleh Admin Sekolah meliputi:
- `Registrasi Siswa Baru`: Input data peserta.
- `Daftar Peserta`: Melihat data yang masuk.
- `Pindah Jalur`: Memproses mutasi jalur.
- `Cabut Berkas`: Membatalkan pendaftaran.
- `Berkas Siswa`: Verifikasi dokumen.
- `Verifikasi & Pengumuman`: Pusat kelulusan.
- `Rekap & Laporan`: Melihat statistik.
- `Live Ranking`: Pantauan peringkat.
- `Cetak Berkas`: Output dokumen.
- `Pengaturan SPMB`: Konfigurasi jadwal/kuota.

> [!IMPORTANT]
> Secara default, Input Peserta **tidak memiliki akses** ke **Pengaturan Aplikasi** untuk menjaga keamanan identitas sistem.

## Tanggung Jawab
1. Menginput data calon peserta didik secara akurat sesuai dengan berkas yang diberikan.
2. Membantu orang tua/calon siswa dalam proses pendaftaran mandiri jika diperlukan.
3. Memastikan kelengkapan berkas awal sebelum diserahkan ke bagian verifikasi.
