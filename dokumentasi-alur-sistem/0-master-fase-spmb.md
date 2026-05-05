# Master Konsep: Sistem Fase SPMB (State Machine)

Dokumen ini adalah induk dari seluruh perencanaan sistem alur SPMB berbasis mesin status (State Machine). 

## Filosofi Dasar
Sistem tidak lagi mengandalkan rentang tanggal secara kaku untuk mengaktifkan atau menonaktifkan fitur pendaftaran. Sebaliknya, Admin Sekolah memiliki "Sakelar Utama" untuk menentukan di fase mana sistem SPMB saat ini berada. Hal ini memungkinkan simulasi pendaftaran, perpanjangan waktu tanpa ribet, dan keamanan data yang solid di setiap tahapan.

## Daftar Dokumen Fase Terperinci
Untuk melihat lebih detail apa saja batasan, tampilan, dan logika di masing-masing tahapan, silakan merujuk pada dokumen berikut:

1. [Fase 0: Persiapan (Belum Dimulai)](./fase-0-persiapan.md)
2. [Fase 1: Tahap Pendaftaran](./fase-1-pendaftaran.md)
3. [Fase 2: Tahap Verifikasi](./fase-2-verifikasi.md)
4. [Fase 3: Tahap Pengumuman](./fase-3-pengumuman.md)
5. [Fase 4: Tahap Daftar Ulang](./fase-4-daftar-ulang.md)
6. [Fase 5: Awal Masuk (Selesai/Arsip)](./fase-5-awal-masuk.md)

---

## Roadmap Pengembangan Teknis (Master Plan)

Setelah konsep dari Fase 0 hingga 5 disepakati, pengembangan akan dilakukan dalam urutan berikut:

1. **Database & Model Layer**: 
   - Menambahkan field enum `status_fase` (nilai: 0, 1, 2, 3, 4, 5) pada tabel konfigurasi sistem atau `PpdbSchedule`.
2. **Admin Interface (UI Kendali)**: 
   - Membuat antarmuka di menu Pengaturan SPMB bagi Admin untuk menggeser `status_fase` ini (berupa deretan tombol radio atau sakelar langkah/stepper).
3. **Security / Middleware Layer (Penting!)**: 
   - Membuat *Middleware* Laravel (misal: `CheckSpmbPhase`) yang mencegat permintaan *request* ke server. Contoh: Jika ada permintaan POST data pendaftaran baru namun `status_fase` bukan 1, maka sistem akan langsung memberikan error 403 Forbidden. Ini mencegah celah dari peretas.
4. **Panitia Dashboard UI Layer**: 
   - Menyembunyikan/menampilkan kartu menu dan mematikan/menyalakan form berdasarkan nilai `status_fase` saat ini.
5. **Public & Student UI Layer**: 
   - Mengubah tampilan portal publik (menampilkan tombol daftar, papan pengumuman, dsb) sesuai dengan nilai `status_fase`.
