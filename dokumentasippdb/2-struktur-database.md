# Dokumentasi Database PPDB App

Berikut adalah struktur database (Schema) yang digunakan dalam aplikasi PPDB.
Semua tabel menggunakan **PostgreSQL**.

## 1. Master Data

### `admission_paths` (Jalur Masuk)
Menyimpan data jalur pendaftaran yang dibuka sekolah.
- **id**: PK, Auto Increment.
- **nama**: `String` (Contoh: Zonasi, Prestasi, Afirmasi).
- **kuota**: `Integer` (Daya Tampung per jalur).
- **kuota_persen**: `Integer` (Target persentase, Nullable).
- **status**: `Boolean` (Aktif/Nonaktif).

## 2. Data Inti (Core)

### `students` (Calon Siswa)
Tabel utama yang menyimpan data diri siswa.
- **id**: PK, Auto Increment.
- **no_pendaftaran**: `String(20)` (Generated, UNIQUE).
- **admission_path_id**: FK ke `admission_paths`.
- **created_by**: FK ke `users`.
- **nisn**: `String(10)`, UNIQUE.
- **nik**: `String(16)`.
- **no_kk**: `String(16)`.
- **no_reg_akta**: `String`.
- **nama_lengkap**: `String`.
- **jenis_kelamin**: `Enum('L', 'P')`.
- **tempat_lahir**, **tanggal_lahir**: `String`, `Date`.
- **anak_ke**: `Integer`.
- **jumlah_saudara_kandung**: `Integer`.
- **alamat_jalan**, **dusun**, **rt**, **rw**: `String`.
- **desa_kelurahan**, **kecamatan**, **kabupaten_kota**, **provinsi**: `String`.
- **kodepos**: `String(10)`.
- **tempat_tinggal**: `String` (Bersama ortu, Kos, dll).
- **mode_transportasi**: `String` (Jalan kaki, Motor, dll).
- **punya_kip**, **penerima_kip**: `Boolean`.
- **nomor_kip**: `String`.
- **alasan_menolak_pip**: `String`.
- **kodepos**: `String(10)`.
- **koordinat_lintang**, **koordinat_bujur**: `Decimal`.
- **status_seleksi**: `Enum`.

## 3. Data Relasional (One-to-One)

### `student_parents` (Data Orang Tua)
- **student_id**: FK ke `students`.
- **nama_ayah**, **nik_ayah**, **pekerjaan_ayah**, **penghasilan_ayah**.
- **nama_ibu**, **nik_ibu**, **pekerjaan_ibu**, **penghasilan_ibu**.
- **nama_wali**, ... (Nullable).

### `student_grades` (Nilai Akademik)
- **student_id**: FK ke `students`.
- **rata_rata_rapor**, **nilai_tka_mtk**, **nilai_tka_bindo**: `Decimal(5, 2)`.
- **skor_prestasi**: `Decimal(5, 2)` (Rekap total dari prestasi).
- **skor_akhir**: `Decimal(5, 2)` (Total Nilai: Rapor + TKA + Prestasi).

## 4. Data Relasional (One-to-Many)

### `student_documents` (Berkas Upload)
- **student_id**: FK ke `students`.
- **jenis_dokumen**: `String` (KK, Akta, Rapor, dll).
- **file_path**: `String` (Lokasi file di storage).
- **status**: `Enum` (pending, valid, invalid).

### `student_achievements` (Prestasi)
- **student_id**: FK ke `students`.
- **nama_lomba**, **tingkat**, **tahun**, **peringkat**: `String/Integer`.
- **skor**: `Integer`.

### `student_welfares` (Kesejahteraan/Bantuan)
- **student_id**: FK ke `students`.
- **jenis**: `String` (KIP, PIP, PKH, dll).
- **nomor_kartu**: `String`.
- **nama_di_kartu**: `String`.

## Catatan Relasi Model (Laravel)
- **Student** `belongsTo` **AdmissionPath**.
- **Student** `hasOne` **StudentParent**.
- **Student** `hasOne` **StudentGrade**.
- **Student** `hasMany` **StudentDocument**.
- **Student** `hasMany` **StudentAchievement**.
