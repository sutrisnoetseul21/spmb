# Dokumentasi Pengerjaan: Nama Sekolah Dinamis & Shortcut Dashboard

> **Tanggal Selesai:** 30 April 2026  
> **Nomor Dokumen:** 21  
> **Status:** ✅ Selesai

---

## 1. Nama Sekolah Dinamis (Multitenancy UI)
Sistem sekarang mendeteksi nama sekolah yang harus ditampilkan berdasarkan konteks akses:

### Halaman Publik (Welcome, Informasi, Kuota, Peringkat, Statistik):
- **Mode Subdomain/Slug:** Menampilkan nama sekolah spesifik yang sedang diakses (Contoh: "SMP Negeri 3 Kedungreja").
- **Mode Global (Domain Utama):** Menampilkan nama instansi global dari menu **Pengaturan Aplikasi** (Contoh: "KOMDA SIDAREJA").

### Panel Admin (Header):
- **Akun Sekolah:** Jika admin login menggunakan akun yang terikat ke sekolah tertentu, judul di pojok kiri atas otomatis berubah menjadi nama sekolahnya.
- **Akun Superadmin:** Menampilkan judul global dari pengaturan aplikasi.

---

## 2. Pembaruan Shortcut Dashboard Utama
Empat kartu shortcut di tengah halaman beranda telah diperbarui agar selaras dengan menu navigasi utama untuk kemudahan akses user:

| Shortcut Baru | Fungsi | Ikon |
|---------------|--------|------|
| **Informasi** | Menuju halaman jadwal dan pengumuman | ℹ️ (Info) |
| **Kuota Pendaftaran** | Menuju detail daya tampung sekolah | 🏢 (Gedung) |
| **Peringkat** | Menuju live ranking real-time | 📊 (Chart) |
| **Statistik** | Menuju dashboard data agregat | 📈 (Stats) |

*Semua link pada kartu sudah aktif dan otomatis mengikuti mode domain/slug sekolah.*

---

## 3. Detail Teknis
- **Filament Admin:** Menggunakan callback dinamis pada `brandName()` di `AdminPanelProvider.php`.
- **Blade Views:** Menggunakan pengecekan variabel `$currentSchool` di seluruh template untuk memastikan konsistensi nama sekolah di Title, Header, dan Footer.
- **SVG Icons:** Memperbarui path SVG pada setiap kartu shortcut agar lebih modern dan representatif.

---

## Status Pekerjaan
- [x] Nama sekolah dinamis di Dashboard Publik
- [x] Nama sekolah dinamis di Header Admin
- [x] Link & Ikon Shortcut Beranda baru
- [x] Testing mode Global vs Per-Sekolah
- [x] Dokumentasi Selesai
