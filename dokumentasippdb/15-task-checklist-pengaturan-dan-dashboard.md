# Checklist Pekerjaan: Pengaturan Aplikasi & Dashboard Minimalis

Berikut adalah daftar pekerjaan (task) yang harus diselesaikan untuk mengimplementasikan fitur pengaturan aplikasi dan perombakan halaman dashboard utama. Beri tanda centang (`x`) jika tahapan sudah diselesaikan.

## Tahap 1: Persiapan Database & Model (Pengaturan Aplikasi)
- [x] Buat file *migration* untuk tabel `app_settings` (kolom: `key`, `value`, `type`).
- [x] Buat model `AppSetting` beserta properti `fillable`.
- [x] Jalankan `php artisan migrate`.
- [x] Buat file `app/Helpers/SettingHelper.php` untuk fungsi `get_setting()`.
- [x] Tambahkan `get_setting_array()` untuk data JSON (Repeater jadwal).
- [x] Daftarkan *helper* tersebut di `composer.json` (`autoload.files`) dan jalankan `composer dump-autoload`.

## Tahap 2: Integrasi Halaman Admin (Filament)
- [x] Ubah `app/Filament/Pages/PengaturanAplikasi.php` menjadi halaman form interaktif.
- [x] Buat *Tab* form untuk "Umum", "Media" (Logo), dan "Tema Admin".
- [x] Tambah *Tab* "Halaman Informasi" dengan 5 section (Jadwal, Persyaratan, Jalur, Prosedur, Catatan).
- [x] Implementasi Repeater untuk data jadwal (disimpan sebagai JSON).
- [x] Buat logika untuk menyimpan (*save*) dan memuat (*load*) data dari model `AppSetting`.
- [x] Modifikasi `app/Providers/Filament/AdminPanelProvider.php` agar warna utama dan nama brand mengambil data dinamis dari `app_settings`.

## Tahap 3: Perombakan Dashboard Publik (Frontend)
- [x] Hapus semua kode bawaan Laravel di `resources/views/welcome.blade.php`.
- [x] Buat desain modern light-theme dengan gradien pastel, floating orbs, dan dot pattern.
- [x] Masukkan fungsi `get_setting()` untuk menampilkan nama sekolah secara dinamis.
- [x] Buat header/navbar dengan gradien biru, menu navigasi, dan tombol kuning "Login SPMB".
- [x] Desain hero section multi-baris (Selamat Datang, SPMB, Tahun, Nama Sekolah).
- [x] Desain *grid layout* untuk tombol informasi pendukung (Jadwal, Pengumuman, dll).
- [x] Desain tombol "Masuk dengan Google" di bawah kartu info.

## Tahap 3B: Halaman Informasi Publik (`/informasi`)
- [x] Buat route `GET /informasi` di `routes/web.php`.
- [x] Buat view `resources/views/informasi.blade.php`.
- [x] Section 1: Tabel Jadwal dari data Repeater (JSON).
- [x] Section 2: Persyaratan Umum dari RichEditor (otomatis pakai ikon 👉).
- [x] Section 3: Jalur Pendaftaran dari RichEditor (otomatis pakai ikon 👉).
- [x] Section 4: Prosedur Pendaftaran dari RichEditor (otomatis pakai lingkaran biru bernomor).
- [x] Alert Catatan Penting (kotak kuning dengan ikon ⚠️).
- [x] Tombol CTA "Hubungi Layanan Pengaduan SPMB".
- [x] Hubungkan link "Informasi" di navbar dashboard ke `/informasi`.

## Tahap 4: Verifikasi Akhir
- [ ] Verifikasi perubahan warna, logo, dan teks di *header* panel Admin berfungsi dengan baik.
- [ ] Verifikasi tampilan *welcome page* terlihat proporsional di Desktop dan rapi di HP (*Mobile-responsive*).
- [ ] Pastikan tidak ada *error* pada saat memanggil *helper* pengaturan jika *database* masih kosong.
- [ ] Verifikasi halaman `/informasi` menampilkan semua section dengan benar setelah diisi dari admin.

## Dokumentasi
- [x] Dokumentasi lengkap pekerjaan → `dokumentasippdb/16-dokumentasi-pengaturan-dan-dashboard.md`
