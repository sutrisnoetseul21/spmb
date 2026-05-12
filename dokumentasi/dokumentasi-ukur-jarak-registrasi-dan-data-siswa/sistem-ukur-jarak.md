# Dokumentasi Sistem Pengukuran Jarak (Ukur Jarak)

Sistem ini dirancang untuk memisahkan proses pengukuran jarak dari data inti siswa, sehingga pengukuran dapat dilakukan secara mandiri (oleh panitia atau siswa) sebelum atau selama proses registrasi.

## 1. Arsitektur Database

Data disimpan dalam tabel `distance_measurements`. Struktur ini memungkinkan validasi jarak yang lebih akurat dan dapat digunakan kembali (reusable).

### Skema Tabel: `distance_measurements`

| Kolom | Tipe | Deskripsi |
| :--- | :--- | :--- |
| `id` | BigInt (PK) | Auto increment ID. |
| `registration_code` | String(6) | **Unique**. Kode acak 6 karakter (contoh: `AF23XB`) untuk klaim data. |
| `nama_lengkap` | String | Nama lengkap siswa yang diukur. |
| `nik` | String | NIK siswa (opsional/validasi). |
| `nisn` | String | NISN siswa. |
| `jarak_meter` | Integer | Hasil pengukuran jarak dalam satuan Meter. |
| `bukti_jarak` | String | Path file gambar bukti screenshot Google Maps di storage. |
| `is_used` | Boolean | Flag apakah data ini sudah diklaim/digunakan dalam pendaftaran. |
| `source` | String | Sumber data (`panitia` atau `mandiri`). |
| `school_info_id` | Foreign Key | Relasi ke profil sekolah. |
| `academic_year_id` | Foreign Key | Relasi ke tahun ajaran aktif. |
| `created_by` | Foreign Key | User ID yang menginput data. |

## 2. Alur Penggunaan (Workflow)

### A. Penginputan Mandiri / Oleh Panitia
1. Panitia/Siswa membuka menu **Ukur Jarak**.
2. Mengisi data siswa dan mengunggah bukti screenshot jarak.
3. Sistem menggenerasi **ID Jarak (6 Karakter)** yang unik secara otomatis.
4. Data disimpan dan Bukti Pengukuran dapat dicetak menggunakan template `print/ukur-jarak.blade.php`.

### B. Integrasi dengan Registrasi (Pendaftaran Siswa)
Untuk menerapkan data ini pada Form Registrasi di masa depan:
1. Tambahkan field input `Kode Ukur Jarak` pada form pendaftaran siswa.
2. Saat form disubmit, lakukan pencarian ke tabel `distance_measurements` berdasarkan kode tersebut.
3. Jika ditemukan, sistem secara otomatis menarik nilai `jarak_meter` dan `bukti_jarak` ke record pendaftaran siswa.
4. Update kolom `is_used` pada tabel `distance_measurements` menjadi `true` untuk menandai data telah terpakai.

## 3. Komponen Teknis Utama

- **Model:** `App\Models\DistanceMeasurement`
- **Livewire Component:** `App\Livewire\Panitia\UkurJarak`
- **Print View:** `resources/views/print/ukur-jarak.blade.php` (Template resmi standar dokumen).

## 4. Keuntungan Sistem Ini
- **Data Independen:** Pengukuran jarak tidak harus menunggu berkas pendaftaran lengkap.
- **Transparansi:** Kode unik memudahkan pencarian dan verifikasi ulang oleh admin.
- **Efisiensi:** Mempercepat proses registrasi karena data jarak tidak perlu diinput ulang, cukup panggil kodenya.
