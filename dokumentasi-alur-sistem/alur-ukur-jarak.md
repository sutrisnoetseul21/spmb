# Alur Fitur Ukur Jarak & Integrasi Pendaftaran

## Konsep Data Ukur Jarak
Data "Ukur Jarak" adalah entri awal (draft) yang digunakan oleh panitia untuk menyimpan hasil pengukuran jarak tempat tinggal siswa ke sekolah sebelum pendaftaran resmi dilakukan.
Data ini disimpan dalam tabel `students` yang sama dengan pendaftaran reguler, namun dibedakan dengan flag (tanda) khusus:
- `is_ukur_jarak`: Menandakan bahwa data ini dibuat melalui form `/ukur-jarak`.
- `is_ukur_jarak_used`: Menandakan bahwa data arsip ini sudah digunakan untuk pendaftaran resmi oleh peserta.

## Alur Penggunaan
1. **Input Data Ukur Jarak (`/ukur-jarak`)**:
   - Panitia memasukkan data dasar: Nama Lengkap, NIK, NISN (opsional), Sekolah Asal, Jarak Meter, dan bukti/dokumen jarak.
   - Data tersimpan dengan status `draft`, `admission_path_id = NULL`, dan `is_ukur_jarak = true`.

2. **Integrasi ke Pendaftaran (`/pendaftaran`)**:
   - Saat panitia memilih jalur pendaftaran yang berbasis "Jarak" (Zonasi, dsb), sistem akan menanyakan: "Apakah peserta sudah melakukan ukur jarak sebelumnya?".
   - Jika "Sudah", panitia dapat mencari data berdasarkan Nama, NIK, atau NISN.
   - Hasil pencarian difilter berdasarkan `is_ukur_jarak = true` dan `is_ukur_jarak_used = false`.
   - Ketika data dipilih, isian form (Nama, NIK, NISN, Jarak, Sekolah Asal) akan otomatis terisi dan terkunci, serta bukti jarak tidak perlu diupload ulang (diambil dari arsip).
   - Setelah form pendaftaran disubmit, sistem akan **membuat entri student baru** untuk pendaftaran resmi, dan mengupdate data "Ukur Jarak" awal menjadi `is_ukur_jarak_used = true`.

3. **Manajemen Arsip (`/daftar-peserta` Tab Ukur Jarak)**:
   - Menampilkan semua data dengan `is_ukur_jarak = true`.
   - Data yang belum digunakan memiliki tombol View, Edit, Berkas, dan Hapus (khusus admin sekolah).
   - Data yang sudah digunakan (`is_ukur_jarak_used = true`) akan memiliki badge "Digunakan" dan tidak bisa di-edit atau dihapus, berfungsi murni sebagai arsip histori.
