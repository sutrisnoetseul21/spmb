# Fase 3: Tahap Pengumuman Kelulusan

## Definisi Fase
Proses verifikasi berkas dan kalkulasi pemeringkatan (ranking) telah selesai. Fase ini adalah peluncuran hasil resmi siapa saja yang dinyatakan Lulus dan Diterima di sekolah.

## Kondisi Sistem Utama
- **Status Fase ID**: `3`
- **Perubahan Data Validasi**: **Terkunci Permanen**.

## Aturan Akses (UI & Backend)

### 1. Panel Admin (Superadmin / Admin Sekolah)
- **Eksekusi Pengumuman**: Admin melakukan finalisasi ranking dan menekan tombol (internal) untuk men-generate status "Diterima" berdasarkan kuota per jalur.
- Jika ada siswa cadangan yang naik kuota, admin yang berhak memprosesnya.

### 2. Dashboard Panitia
- **Verifikasi Terkunci**: Tombol untuk mengubah status berkas (Valid/Tolak) tidak bisa lagi digunakan. Semua data sudah dianggap final.
- **Menu Terbuka**: "Verifikasi & Pengumuman" (Bagian Pengumuman) dan "Live Ranking".
- **Aksi**: Panitia hanya berperan sebagai pemantau dan pusat informasi (mencetak laporan hasil, menjawab keluhan orang tua berdasarkan data final).

### 3. Portal Publik (Frontend / Home Page)
- **Home (http://localhost:8000/)**:
    - Menampilkan *Banner* besar atau tombol mencolok: **"Hasil Seleksi Telah Diumumkan!"**.
- **Halaman Pengumuman (http://localhost:8000/pengumuman)**: **Aktif Penuh**. Calon siswa dapat mengecek status kelulusan dengan memasukkan nomor pendaftaran atau login.
- **Halaman Informasi (http://localhost:8000/informasi)**: Tetap aktif.
- **Halaman Rekapitulasi & Peringkat**: Tetap aktif (menampilkan ranking final).
- **Keamanan Route**: Semua fungsi edit dan verifikasi ditutup. Route pengumuman dibuka.
