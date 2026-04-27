# Draft Implementasi Fitur Verifikasi (Pekerjaan Besok)

Rencana ini disusun berdasarkan diskusi terakhir untuk memisahkan menu Verifikasi agar lebih efisien bagi Panitia Verifikator.

## 1. Pembuatan Menu Baru: "Verifikasi Pendaftaran"

Akan dibuat Resource baru bernama `App\Filament\Resources\VerificationResource`.
- **Target Model**: `Student`.
- **Navigation**:
    - Label: "Verifikasi Pendaftaran"
    - Icon: `heroicon-o-check-badge`
    - Group: "Manajemen Pendaftaran"
- **Query Filter**: Menu ini secara otomatis hanya menampilkan siswa dengan status `draft` (Atau status lain yang membutuhkan review).
- **Edit Policy**: Tetap bisa melakukan edit data jika ditemukan kesalahan saat verifikasi.

## 2. Fitur Table Verifikasi (UX Premium)

Tabel pada menu baru ini akan dioptimasi untuk kecepatan kerja:
- **Badge Status**: Penampilan status yang lebih kontras.
- **Quick Action (One-Click)**:
    - Tombol **"Verifikasi Sesuai"**: Mengubah status ke `verified` secara instan.
    - Tombol **"Tolak / Catatan"**: Membuka modal untuk mengisi alasan penolakan.
- **Bulk Action**: Memungkinkan verifikasi puluhan pendaftar sekaligus setelah pemeriksaan dokumen massal.

## 3. Integrasi Live Ranking (Hanya Data Valid)

Penyaringan ketat pada halaman **Live Ranking PPDB**:
- **Query**: `Student::query()->whereIn('status_seleksi', ['verified', 'accepted', 'reserve'])`.
- **Tujuan**: Memastikan pendaftar yang datanya belum lengkap atau ditolak tidak mengganggu urutan ranking pendaftar yang asli.
- **Indikator**: Menambahkan keterangan bahwa data yang tampil adalah "Data Terverifikasi".

## 4. Keamanan & Role Access

- Menu **Verifikasi Pendaftaran** hanya akan muncul untuk user dengan role `super_admin` dan `panitia_verifikator`.
- Role `panitia_input` tetap mengelola data melalui menu **Pendaftaran** biasa.

---
*Draft ini siap dieksekusi untuk memastikan sistem verifikasi berjalan profesional dan akurat.*
