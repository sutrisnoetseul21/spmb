# Fase 4: Tahap Daftar Ulang (Lapor Diri)

## Definisi Fase
Fase bagi siswa yang telah dinyatakan *Lulus* untuk mengonfirmasi bahwa mereka benar-benar akan bersekolah di institusi tersebut (mengambil kursi yang telah disediakan).

## Kondisi Sistem Utama
- **Status Fase ID**: `4`
- **Target Fokus**: Hanya untuk siswa berstatus "Diterima/Lulus". Siswa yang tidak lulus tidak terpengaruh oleh fase ini.

## Aturan Akses (UI & Backend)

### 1. Dashboard Panitia (Loket Lapor Diri)
- **Menu Terbuka**: Menu baru bernama "Daftar Ulang" atau "Lapor Diri" akan muncul di dashboard.
- **Aksi Diizinkan**: 
  - Panitia bertugas menceklis (✅) status daftar ulang siswa. 
  - Jika berbasis fisik: Panitia menerima ijazah asli, biaya seragam, dll, lalu menekan tombol "Sudah Daftar Ulang" di sistem.
  - Jika berbasis online: Panitia memverifikasi kuitansi atau form pernyataan yang diunggah siswa.
- Jika ada siswa yang *mengundurkan diri*, panitia mencatatnya, yang mungkin memicu siswa cadangan (jika sistem mendukung).

### 2. Portal Publik & Calon Siswa (Yang Lulus)
- **Akses Siswa (Portal Mandiri)**:
  - Tampilan dashboard berubah menjadi panduan/tugas daftar ulang (To-Do List Daftar Ulang).
  - Jika sistem menuntut unggah berkas lapor diri (misal: Surat Pernyataan Tata Tertib bertanda tangan), maka form unggah tersebut akan terbuka.
  - Siswa memantau status lapor dirinya: *"Menunggu Verifikasi Lapor Diri"* atau *"Selesai"*.

### 3. Portal Siswa (Yang Tidak Lulus)
- Akun tetap dalam status *Read-Only* dengan pesan "Tidak Lulus". Tidak ada menu Daftar Ulang yang muncul bagi mereka.
