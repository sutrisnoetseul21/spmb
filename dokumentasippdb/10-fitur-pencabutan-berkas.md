# Dokumentasi Fitur Pencabutan Berkas

Dokumen ini mencatat pembaruan dan implementasi fitur **Pencabutan Berkas Pendaftaran** yang telah dirancang agar lebih rapi, aman, dan berfokus pada siswa yang mengundurkan diri.

## 1. Perubahan Struktur Database
Untuk mendukung fitur ini secara spesifik, beberapa penyesuaian dilakukan pada tabel `students`:
- **Menambah Opsi Status:** Memodifikasi tipe data ENUM pada kolom `status_seleksi` untuk memasukkan opsi baru yaitu `withdrawn` (dicabut).
- **Kolom Alasan:** Menambahkan kolom teks baru `alasan_cabut_berkas` agar alasan pencabutan tidak hanya bercampur di `catatan_verifikasi`, melainkan memiliki tempat penyimpanan tersendiri yang mudah di-query dan ditampilkan di tabel.

## 2. Antarmuka Pencabutan Berkas (Layout Baru)
Halaman Pencabutan Berkas dirombak total dari yang sebelumnya hanya *placeholder* menjadi antarmuka yang fungsional.
- **Header Khusus:** Bagian atas tabel kini dilengkapi dengan boks informasi yang diletakkan di tengah (dengan padding *compact* 1rem). Boks ini berisi ikon dokumen, penjelasan fitur, dan tombol aksi utama **Cabut Berkas Siswa**.
- **Tabel Eksklusif:** Tabel utama di halaman ini **tidak lagi menampilkan seluruh pendaftar**, melainkan hanya menampilkan siswa-siswa yang status pendaftarannya adalah `withdrawn`.
- **Kolom Tabel:** Menampilkan No. Daftar, Nama Lengkap, NISN, Jalur Pendaftaran (agar tahu riwayat jalur sebelumnya), Alasan Cabut Berkas, dan Waktu Dicabut.

## 3. Alur Kerja Pencabutan Berkas
Tombol utama "Cabut Berkas Siswa" akan membuka sebuah *modal* (*pop-up*) dengan keamanan ganda:
1. **Pencarian Spesifik:** Admin tidak memilih dari ratusan data, melainkan harus mengetikkan **NISN**, **No. Pendaftaran**, atau **Nama**. Pencarian ini secara otomatis dibatasi (*scoped*) hanya untuk sekolah admin yang login, guna mencegah admin mencabut berkas sekolah lain.
2. **Kewajiban Mengisi Alasan:** Form mewajibkan admin mengisi `alasan` secara rinci.
3. **Konfirmasi Persetujuan:** Admin wajib mencentang persetujuan yang menyatakan bahwa pencabutan ini dilakukan atas sepengetahuan calon peserta didik/orang tua.

Setelah di-*submit*, sistem akan merubah status siswa menjadi `withdrawn`, menyimpan alasan, serta menambahkan *log* di `catatan_verifikasi`. Siswa akan hilang dari tabel *Live Ranking* dan pindah ke tabel Pencabutan Berkas.

## 4. Fitur Pulihkan Berkas (Undo)
Untuk mengantisipasi '*human error*' (salah klik atau salah cabut), disediakan fitur pemulihan:
- **Lokasi:** Terdapat tombol aksi **Pulihkan Berkas** pada setiap baris data di tabel Pencabutan Berkas.
- **Fungsi:** Mengembalikan `status_seleksi` siswa menjadi `verified`, menghapus isi `alasan_cabut_berkas`, dan mencatat riwayat pemulihan (termasuk nama akun yang memulihkan) ke dalam `catatan_verifikasi`.
- Siswa yang dipulihkan akan langsung kembali masuk ke dalam proses seleksi (*Live Ranking*).
