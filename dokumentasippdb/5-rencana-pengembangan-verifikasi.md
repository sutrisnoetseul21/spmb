# Rencana Pengembangan Fitur Verifikasi Pendaftaran

Dokumen ini merinci rencana pengembangan sistem verifikasi pendaftaran untuk membantu Panitia PPDB dalam melakukan kurasi dan validasi data pendaftar.

## 1. Alur Status Seleksi (Workflow)

Saat ini sistem memiliki enum `status_seleksi` dengan urutan sebagai berikut:
1.  **Draft**: Status awal saat pendaftar masih mengisi formulir (Belum dikirim).
2.  **Verified**: Data telah diperiksa panitia dan dinyatakan valid (Masuk dalam perhitungan ranking).
3.  **Rejected**: Data tidak valid atau pendaftaran ditolak (Harus disertai catatan alasan penolakan).
4.  **Accepted**: Pendaftar dinyatakan lolos seleksi akhir (Lulus).
5.  **Reserve**: Pendaftar berada dalam status cadangan.

## 2. Menu Verifikasi Admin (Kebutuhan UI)

Aplikasi membutuhkan halaman khusus untuk proses verifikasi massal maupun detail:

### A. Fitur pada Tabel Pendaftaran (StudentResource)
- **Tab Filter**: Menambahkan tab (Draft, Verified, Rejected) di menu list pendaftaran untuk memudahkan navigasi.
- **Bulk Action**: Fitur verifikasi banyak siswa sekaligus (Centang lalu klik "Verifikasi Terpilih").
- **Quick Action Row**: Tombol centang hijau (Verifikasi) dan silang merah (Tolak) di setiap baris tabel.

### B. Form Verifikasi
- Input khusus untuk `catatan_verifikasi` yang muncul saat panitia menolak atau memberikan feedback pada data siswa.
- Penanda (Highlight) pada data-data krusial:
    - Verifikasi Jarak (Cek koordinat vs alamat).
    - Verifikasi Nilai (Cek kesesuaian rapor vs input).
    - Verifikasi Prestasi (Cek sertifikat/bukti prestasi).

## 3. Sinkronisasi dengan Live Ranking

**Kebijakan Baru:**
- Pendaftar dengan status **Draft** atau **Rejected** tidak boleh muncul dalam tabel **Live Ranking**.
- Hanya siswa dengan status **Verified** dan **Accepted** yang dihitung dalam perangkingan kuota.

## 4. Rencana Tahapan Eksekusi

1.  **Tahap 1**: Menambahkan Tab Filter dan badge status yang estetik pada `StudentResource`.
2.  **Tahap 2**: Implementasi Filter Status pada halaman `Live Ranking`.
3.  **Tahap 3**: Membuat `Action` verifikasi (Single & Bulk) di tabel admin.
4.  **Tahap 4**: Penambahan kolom/field catatan verifikasi yang interaktif.
