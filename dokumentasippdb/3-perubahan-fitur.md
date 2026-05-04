# Dokumentasi Perubahan Fitur (Log Perubahan)

Berikut adalah ringkasan pekerjaan dan perubahan fitur yang telah diimplementasikan pada aplikasi PPDB.

## 1. Manajemen Kapasitas Jalur (Daya Tampung)
Sistem telah diubah dari berbasis persentase manual menjadi berbasis jumlah siswa (absolute count).
-   **Kapasitas (Daya Tampung)**: Penambahan kolom `kuota` pada tabel `admission_paths`. User kini memasukkan jumlah siswa per jalur (contoh: 50, 25, dll).
-   **Kalkulasi Persentase Otomatis**: Tabel di Admin Panel kini menghitung persentase aktual secara otomatis berdasarkan total seluruh jalur.
-   **Ringkasan Total**: Penambahan baris "Total Daya Tampung" di bagian bawah tabel Jalur SPMB.
-   **Perbaikan Nullable**: Kolom `kuota_persen` kini bersifat opsional (nullable) di database untuk menghindari error saat dikosongkan.

## 2. Pembaruan Navigasi & UI (Label)
Label pada Admin Panel telah disesuaikan dengan istilah lokal yang lebih relevan:
-   **Jalur SPMB**: Menggantikan label "Admission Paths".
-   **Pendaftaran**: Menggantikan label "Students".
-   **Dashboard Summary**: Widget dashboard telah diperbarui untuk menampilkan:
    -   Total Daya Tampung (Seluruh Jalur).
    -   Sisa Kuota Total (Kapasitas tersedia).

## 3. Optimasi Alur Kerja (Workflow)
-   **Auto-Redirect**: Setelah melakukan simpan (Save) pada data Jalur SPMB maupun Pendaftaran, sistem akan otomatis kembali ke halaman daftar (Index). Hal ini mempercepat pekerjaan input data massal tanpa harus mengeklik tombol kembali secara manual.

## 4. Penambahan Field Pendaftaran (Student)
-   **Identitas Lengkap**: Penambahan No KK, No Registrasi Akta Lahir, Anak Keberapa.
-   **Alamat & Transportasi**: Penambahan dropdown untuk Tempat Tinggal (Bersama ortu, Kos, dll) dan Mode Transportasi (Jalan kaki, Motor, dll).
-   **Kesejahteraan/Bantuan**:
    -   Logika KIP/PIP: Status "Punya KIP" akan memunculkan kolom "Nomor KIP" dan opsi "Tetap Menerima?".
    -   Alasan Menolak PIP: Muncul jika status "Punya KIP" Ya namun tidak akan menerima lagi.
    -   Daftar Kartu Bantuan: Nama di Kartu kini bisa diinput untuk setiap jenis bantuan (PKH, KKS, dll).

## 5. Kalkulasi Skor Otomatis (Real-time)
-   **Skor Prestasi**: Setiap item di daftar prestasi kini memiliki kolom "Skor" sendiri. Jumlah totalnya akan terisi otomatis ke kolom "Rekap Skor Prestasi".
-   **Total Nilai (Skor Akhir)**: Sistem akan otomatis menjumlahkan `Rata-rata Rapor + Nilai TKA MTK + Nilai TKA B.Indo + Skor Prestasi` menjadi satu angka **Total Nilai**.

## 6. Teknis (Update Terbaru)
-   **Migration**: 
    -   `2026_04_20_173244_add_additional_fields_to_students_table.php` (No KK, Akta, dll)
    -   `2026_04_20_173245_add_nama_di_kartu_to_student_welfares_table.php`
    -   `2026_04_20_173756_add_nomor_kip_to_students_table.php`
    -   `2026_04_20_174535_add_skor_to_student_achievements_table.php`
-   **Resource Logic**: Implementasi `live()` dan `afterStateUpdated` pada `StudentResource`.

## 7. Modernisasi UI & View Detail (Native Infolist)
Sistem tampilan detail pendaftar telah diperbarui secara total untuk pengalaman yang lebih modern:
-   **Modal Detail (Popup)**: Menggantikan halaman View terpisah menjadi pop-up modal langsung dari tabel.
-   **Visual Branding**: Setiap bagian (Informasi, Identitas, Alamat, dll) kini memiliki warna background dan border yang berbeda untuk mempermudah pemindaian data.
-   **Footer Actions**: Tombol Edit dan Hapus kini tersedia langsung di bagian bawah modal detail.
-   **Preview Dokumen**: Penambahan fitur thumbnail otomatis untuk gambar pendaftar dan tombol "Buka/View" langsung untuk dokumen PDF/Foto di halaman Edit.
-   **Modernisasi Form Edit**: Halaman edit diubah dari model *Wizard* berseri menjadi model *Long Form* satu halaman yang memiliki desain warna konsisten dengan tampilan View.

## 8. Integrasi Version Control (Git & GitHub)
Proyek ini kini telah terhubung ke sistem Version Control:
-   **Repository Local**: Menggunakan Git untuk merekam setiap perubahan kode.
-   **Remote Repository**: Kode telah di-push ke GitHub (`sutrisnoetseul21/spmb-multi-schooll`).
-   **Restore Poin**: Setiap perubahan kini aman dan dapat dikembalikan (restore) ke versi sebelumnya jika terjadi kesalahan di masa mendatang.

## 9. Dual-Version Create Page
Untuk memberikan fleksibilitas dalam input data, sistem kini mendukung dua versi halaman tambah data (Create):
-   **Versi Utama (Default)**: Menggunakan tampilan *Long Form* satu halaman dengan desain berwarna.
    -   URL: `/admin/students/create`
-   **Versi 2 (Wizard)**: Menggunakan tampilan *Wizard* langkah-demi-langkah (klasik).
    -   URL: `/admin/students/create-v2`
-   **Tujuan**: Memudahkan admin memilih metode input yang paling nyaman sesuai situasi.
