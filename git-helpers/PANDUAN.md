# 📖 Panduan Alur Kerja Git & Deployment (Spentika - ISOLATED)

> [!WARNING]
> **PANTANG KE MAIN!** Branch `spentika` berisi perubahan tampilan khusus untuk sekolah SMPN 3 Kedungreja. **Jangan pernah menggabungkan (merge) branch ini ke branch `main`** agar kode umum/sekolah lain tidak terganggu.

Folder `git-helpers` ini dibuat untuk membantu Anda melakukan commit, push ke branch khusus (`spentika`), dan membuat rilis tag (`v8.2.x`) dengan aman tanpa menyentuh branch `main`.

---

## 🚀 Cara Menggunakan Script Otomatis

Kami telah menyediakan script interaktif **`push-revisi.sh`** yang akan memandu Anda langkah demi langkah secara aman.

### Cara Menjalankan Script di Terminal:
1. Buka terminal di folder proyek Anda.
2. Jalankan perintah berikut:
   ```bash
   ./git-helpers/push-revisi.sh
   ```
   *(Jika script tidak bisa berjalan, berikan izin eksekusi sekali saja dengan perintah: `chmod +x git-helpers/push-revisi.sh`)*

### Apa saja yang dilakukan script ini?
1. **Mengecek Status:** Menampilkan file apa saja yang berubah.
2. **Commit Otomatis:** Meminta Anda memasukkan pesan revisi, lalu melakukan commit.
3. **Push Branch:** Menawarkan pilihan untuk langsung push branch aktif (`spentika`) ke GitHub.
4. **Membuat Tag Rilis:** Menawarkan pilihan untuk membuat Tag baru (misal: `v8.2.2-spentika`) untuk memudahkan penarikan (pull) di VPS.

---

## 🛠️ Alur Kerja Manual (Jika Tidak Menggunakan Script)

Jika sewaktu-waktu Anda ingin melakukan langkah-langkah ini secara manual lewat terminal, berikut urutan perintah yang benar:

### 1. Simpan Perubahan di Branch Kerja Anda (`spentika`)
```bash
git add .
git commit -m "pesan revisi Anda"
git push origin spentika
```

### 2. Buat Tag Rilis Khusus untuk VPS
```bash
git tag -a v8.2.2-spentika -m "Revisi tampilan khusus spentika"
git push origin v8.2.2-spentika
```

---

## 🖥️ Perintah Pull di VPS Setelah Push/Merge

Setelah salah satu proses di atas selesai, Anda tinggal masuk ke terminal VPS Anda dan jalankan:

### Jika Menggunakan Branch:
```bash
git checkout spentika
git pull origin spentika
php artisan optimize:clear
```

### Jika Menggunakan Tag:
```bash
git fetch --all --tags
git checkout v8.2.2-spentika
php artisan optimize:clear
```
