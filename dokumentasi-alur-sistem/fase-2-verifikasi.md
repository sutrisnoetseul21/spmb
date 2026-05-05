# Fase 2: Tahap Verifikasi & Validasi Data

## Definisi Fase
Pintu pendaftaran telah ditutup. Fase ini adalah waktu bagi panitia dan admin untuk memeriksa keabsahan dokumen (ijazah, KK, nilai) yang telah disetorkan atau diunggah oleh pendaftar.

## Kondisi Sistem Utama
- **Status Fase ID**: `2`
- **Penerimaan Data Baru**: **Terkunci** (Data baru tidak boleh masuk).

## Aturan Akses (UI & Backend)

### 1. Panel Admin (Superadmin / Admin Sekolah)
- **Kendali Verifikasi**: Admin dapat melihat progres verifikasi (Berapa berkas yang valid, ditolak, atau perlu revisi).
- **Hak Veto**: Admin bisa mengubah status verifikasi secara paksa jika terjadi perselisihan atau perbaikan khusus.

### 2. Dashboard Panitia (Inputer/Verifikator)
- **Registrasi Terkunci**: Form input siswa baru ("Registrasi") dinonaktifkan. Tombol "Simpan" pada pembuatan data baru akan hilang.
- **Menu Terbuka**: "Verifikasi & Pengumuman" (Bagian Verifikasi) aktif penuh.
- **Aksi Diizinkan**:
  - Panitia menyortir berkas per siswa.
  - Mengubah status berkas menjadi: `Valid`, `Ditolak`, atau `Revisi`.
  - Jika "Revisi", panitia memberi catatan apa yang salah (misal: "Foto KK buram").
- **Pembatasan Data**: Panitia tidak bisa mengubah nilai akademik atau jarak tempat tinggal secara sepihak kecuali jika dalam proses revisi berkas bersama pendaftar.

### 3. Portal Publik (Frontend / Home Page)
- **Home (http://localhost:8000/)**:
    - **Status Pendaftaran**: Menampilkan pesan **"Pendaftaran Telah Ditutup"**. Tombol pendaftaran akun baru dimatikan.
    - **Statistik & Kuota**: Tetap ditampilkan (menunjukkan angka final pendaftaran).
- **Halaman Informasi (http://localhost:8000/informasi)**: Tetap aktif.
- **Halaman Rekapitulasi & Peringkat**: Tetap aktif.
- **Halaman Pengumuman**: Menampilkan pesan: **"Pengumuman hasil seleksi dibuka pada tanggal [Tanggal Pengumuman]."**
- **Keamanan Route**: Akses POST pendaftaran baru dimatikan. Route edit diblokir kecuali untuk status `Revisi`.
