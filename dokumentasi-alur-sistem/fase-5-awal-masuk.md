# Fase 5: Selesai / Awal Tahun Pelajaran (Arsip)

## Definisi Fase
Rangkaian SPMB telah ditutup sepenuhnya. Peserta didik baru telah memulai masa orientasi atau awal tahun pelajaran.

## Kondisi Sistem Utama
- **Status Fase ID**: `5`
- **Mode Aplikasi**: **Read-Only (Hanya Baca) / Arsip Penuh**.

## Aturan Akses (UI & Backend)

### 1. Panel Admin & Integrasi
- **Aksi Diizinkan**: 
  - Mengunduh (Export) seluruh data siswa baru yang telah berstatus "Sudah Daftar Ulang" ke format Excel/CSV.
  - Data ini dipersiapkan untuk integrasi atau *import* ke dalam sistem manajemen sekolah utama (SIAKAD) atau Dapodik Nasional.
- Tidak ada lagi perubahan pada data penerimaan.

### 2. Dashboard Panitia
- Seluruh fungsi pengubahan data (Edit, Cabut Berkas, Pindah Jalur, Verifikasi, Daftar Ulang) **DIKUNCI**.
- Panitia hanya bisa melihat data historis dan mencetak rekapitulasi akhir (Laporan total pendaftar, total diterima, sebaran asal sekolah) untuk kebutuhan laporan ke dinas/yayasan.

### 3. Portal Publik
- Halaman depan portal SPMB kembali menampilkan informasi umum, menutup semua ranking live, dan menampilkan pesan penutup:
  *"Terima kasih atas partisipasinya. Pendaftaran Peserta Didik Baru Tahun Ajaran [Tahun] telah ditutup."*
- Akses login siswa pendaftar mungkin tetap dibuka secara historis untuk mereka mencetak bukti, atau bisa ditutup/dihapus bergantung pada kebijakan sekolah.
