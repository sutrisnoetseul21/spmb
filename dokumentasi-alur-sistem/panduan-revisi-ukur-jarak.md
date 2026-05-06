# Panduan Revisi dan Maintenance Fitur Ukur Jarak

Dokumen ini adalah panduan teknis yang berisi penjelasan relasi kode dan langkah-langkah apabila di masa mendatang terdapat revisi, perbaikan *bug*, atau penambahan fitur yang berkaitan dengan sistem "Ukur Jarak" dan Pendaftaran.

## 1. Relasi Database & Model
Data "Ukur Jarak" terintegrasi langsung di dalam tabel `students`. Perbedaan antara peserta resmi dan arsip ukur jarak dikontrol oleh dua *flag* (bendera) khusus:
- `is_ukur_jarak` (boolean): `true` jika baris ini dibuat oleh sistem Ukur Jarak.
- `is_ukur_jarak_used` (boolean): `true` jika data arsip ini sudah dipilih dan datanya "disalin" menjadi pendaftaran resmi yang baru.

**Lokasi File yang Berkaitan:**
- Model: `app/Models/Student.php` (Pastikan setiap ada penambahan kolom, sesuaikan aturan `guarded`/`fillable` atau `casts` jika ada tipe khusus).
- Migrasi: `database/migrations/2026_05_06_001514_add_ukur_jarak_flags_to_students_table.php`

## 2. Fitur Input Ukur Jarak (Panitia)
Jika terdapat permintaan penambahan *field* (misalnya: penambahan "Titik Koordinat") pada form Ukur Jarak:
1. **Komponen Livewire**: Edit `app/Livewire/Panitia/UkurJarak.php`. Tambahkan properti publik baru, sesuaikan fungsi `rules()`, dan tambahkan ke array saat `Student::create()` dan `Student->update()`.
2. **View (UI)**: Edit `resources/views/livewire/panitia/ukur-jarak.blade.php` untuk menampilkan form inputnya.

## 3. Integrasi pada Form Pendaftaran Utama (FrontendRegistrationV3)
Logika penarikan data (search) dan penyalinan data ada di pendaftaran Step 1 (Jalur). Jika ada penambahan isian yang harus disalin dari Ukur Jarak ke Form Pendaftaran:
1. **Search Query**: Buka `app/Livewire/FrontendRegistrationV3.php`. Cari method `getUkurJarakStudentsProperty()`. Ini adalah *query* untuk melakukan pencarian berdasarkan NIK/NISN/Nama.
2. **Auto-Fill Data**: Pada method `selectUkurJarakStudent($id)`, tambahkan *field* baru yang ingin disalin (contoh: `$this->koordinat = $student->koordinat;`).
3. **Penyalinan Dokumen**: Pada method `save()`, lihat bagian `if ($this->has_measured_distance && $this->ukur_jarak_student_id)`. Di sini terjadi penyalinan file secara logika. Jika ada dokumen lain selain 'bukti_jarak' yang perlu disalin, tambahkan logikanya di sini.
4. **Validasi (Penting!)**: Pada method `validateStep()`, pastikan fitur *unique validation* (seperti `NIK` dan `NISN`) **mengecualikan** (`!=`) id dari data arsip ukur jarak (`$this->ukur_jarak_student_id`) agar tidak bentrok dengan datanya sendiri.

## 4. Manajemen Daftar Peserta (Tab Ukur Jarak)
Jika ingin merubah aturan *action buttons* (Edit/Hapus) di tab Ukur Jarak:
1. **Visibilitas Tombol**: Buka `resources/views/livewire/frontend-participant-list.blade.php` di sekitar baris `230`. Ada logika pengecekan `@if($participant->is_ukur_jarak_used)`. Anda bisa memodifikasi apakah data yang "Sudah Digunakan" masih boleh dilihat dokumennya atau tidak.
2. **Akses Hapus**: Di dalam `app/Livewire/FrontendParticipantList.php`, method `canDelete()` mengatur siapa yang bisa menghapus. Saat ini, hanya yang `is_ukur_jarak_used == false` yang bisa dihapus oleh Admin Sekolah.

## 5. Ringkasan Troubleshooting
- **Error "NISN sudah terdaftar" saat ditarik di Pendaftaran**: Pastikan `is_ukur_jarak = true` dan `is_ukur_jarak_used = false` pada database. Validasi di pendaftaran dibuat untuk tidak menggagalkan pendaftaran jika NIK/NISN cocok dengan id arsip itu sendiri.
- **Data Tidak Muncul Saat Dicari di Step 1**: Periksa apakah datanya di tab "Ukur Jarak" belum memiliki `admission_path_id`. Sistem pencarian ukur jarak hanya memunculkan data yang murni *draft* (is_ukur_jarak = 1, is_ukur_jarak_used = 0).
- **Gambar Bukti Jarak Tidak Tersalin**: Cek apakah dokumen tersimpan dengan label `jenis_dokumen` = `'bukti_jarak'` di tabel `student_documents`. Pendaftaran V3 mencarinya dengan *keyword* eksak `'bukti_jarak'`.
