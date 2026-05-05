# Rancangan Menu: Verifikasi & Pengumuman
**URL:** `http://localhost:8000/verifikasi-pengumuman`

Halaman ini merupakan pusat kendali bagi panitia untuk memvalidasi data pendaftar dan mempersiapkan daftar kelulusan. Halaman ini menggunakan desain **Tab Navigation** agar antarmuka tetap bersih dan fokus pada tugas spesifik.

---

## Tab 1: Verifikasi Data Siswa

Tab ini difokuskan pada pengecekan berkas dan nilai pendaftar untuk menentukan apakah mereka memenuhi syarat.

### Fitur Utama:
1. **Daftar Pendaftar (Tabel/Grid)**:
   - Menampilkan seluruh siswa yang telah menyelesaikan pengisian form (Finalisasi).
   - Terdapat kolom informasi inti: Nama, NISN, Jalur Pendaftaran, Skor/Peringkat Sementara, dan Status Verifikasi (Menunggu/Valid/Ditolak/Revisi).
   - Fitur pencarian dan filter (berdasarkan jalur atau status).

2. **Aksi Verifikasi**:
   - **Verifikasi Individual (Per Siswa)**: Tombol aksi pada tiap baris siswa untuk membuka detail berkas dan melakukan persetujuan (Validasi) atau penolakan.
   - **Verifikasi Massal (Bulk Action)**: 
     - Disediakan *Checkbox* di sebelah kiri setiap baris siswa.
     - Panitia dapat menandai beberapa siswa sekaligus, lalu menekan tombol "Verifikasi Massal" untuk meluluskan mereka secara kolektif.

3. **Validasi Kuota (Sistem Keamanan)**:
   - **Pembatasan Kuota**: Sistem akan selalu mengecek sisa kuota pada jalur yang dipilih siswa.
   - Jika panitia mencoba memverifikasi (menerima) siswa namun jumlahnya akan melebihi kuota maksimal jalur tersebut, sistem akan **menolak aksi verifikasi** dan memunculkan peringatan (Pop-up/Toast: *"Gagal verifikasi: Kuota jalur telah penuh"*).

---

## Tab 2: Persiapan Pengumuman

Tab ini difokuskan untuk melihat hasil akhir dari proses verifikasi di Tab 1. Data di sini adalah data final siswa yang dinyatakan "Valid" dan siap diluluskan.

### Fitur Utama:
1. **Daftar Siswa Diterima**:
   - Menampilkan tabel berisi siswa-siswa yang telah lolos verifikasi (Status = Valid).
   - Dikelompokkan berdasarkan Jalur Pendaftaran.
   - Menampilkan total kuota vs total yang telah diverifikasi (misal: "Zonasi: 90 / 100 Terisi").

2. **Kesiapan Pengumuman**:
   - Daftar ini merupakan pratinjau (preview) dari apa yang akan dilihat publik saat fase pengumuman (Fase 3) diaktifkan.
   - Di tab ini tidak ada lagi proses edit atau verifikasi ulang (jika panitia ingin membatalkan, harus kembali ke Tab 1).
   - Jika "Sakelar Fase" sudah masuk ke "Fase 3: Pengumuman", data di tab ini otomatis menjadi data rujukan kelulusan publik.

---

**Catatan Integrasi Fase:**
- Saat **Fase 1 (Pendaftaran)**: Panitia bisa mengintip Tab 1, tapi mungkin disarankan belum melakukan verifikasi massal hingga pendaftaran ditutup (menunggu data pemeringkatan nilai final).
- Saat **Fase 2 (Verifikasi)**: Halaman ini menjadi fokus utama pekerjaan panitia harian.
- Saat **Fase 3 (Pengumuman)**: Tab 1 Verifikasi dikunci secara *read-only*, sedangkan Tab 2 menjadi rujukan akhir hasil PPDB.
