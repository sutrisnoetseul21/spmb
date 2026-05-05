# Rancangan Menu: Ukur Jarak
**URL:** `http://localhost:8000/ukur-jarak`

Menu ini berfungsi sebagai modul khusus bagi panitia untuk memasukkan, menghitung, atau memvalidasi jarak tempat tinggal calon siswa ke sekolah. 

Sesuai dengan aturan pengembangan yang disepakati, menu ini dibangun secara **terpisah (standalone)** dan tidak mengubah kode yang sudah ada pada modul registrasi (`/pendaftaran`) untuk mencegah *error* atau konflik logika.

---

## 1. Posisi pada Sistem
- **Aksesibilitas**: Sebuah kartu menu (Card) baru bernama **"Ukur Jarak"** akan ditambahkan pada Dashboard Panitia (`/dashboard-panitia`).
- **Izin Akses**: Menu ini akan masuk ke dalam sistem Izin Akses Panitia agar dapat dikontrol oleh Superadmin.

## 2. Struktur Formulir (UI)
Formulir pada halaman `/ukur-jarak` akan memiliki kolom-kolom berikut:
1. **Nama Siswa**: Input teks (Nama Lengkap).
2. **NISN**: Input angka (Nomor Induk Siswa Nasional).
3. **NIK**: Input angka (Nomor Induk Kependudukan).
4. **Hasil Jarak ke Sekolah (Meter)**: Input angka yang merepresentasikan jarak dari rumah ke sekolah.
5. **Upload Bukti Jarak**: Kolom unggah berkas (File upload) untuk melampirkan Surat Domisili, Kartu Keluarga (KK), atau tangkapan layar peta.

## 3. Alur Kerja (Workflow)
1. Panitia membuka menu "Ukur Jarak".
2. Panitia mengisi form identitas (Nama, NISN, NIK) dan memasukkan hasil pengukuran jarak beserta bukti unggahannya.
3. Panitia menekan tombol Simpan.
4. Data ini menjadi patokan atau rujukan utama. 
5. *(Fase Selanjutnya)*: Tabel pada halaman `/pendaftaran` akan dimodifikasi agar dapat menarik atau mencocokkan data jarak ini.

## 4. Constraint (Batasan Tahap Ini)
- **TIDAK ADA** perubahan kode apa pun di halaman atau komponen `/pendaftaran` saat ini.
- Fokus eksklusif hanya pada pembuatan antarmuka (UI) dan logika dasar komponen `Ukur Jarak`.
