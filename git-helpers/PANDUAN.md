# 📖 Panduan Alur Kerja Git & Deployment (Spentika)

Folder `git-helpers` ini dibuat untuk membantu Anda melakukan commit, push ke branch khusus (`spentika`), membuat rilis tag (`v8.2.x`), dan **tidak lupa menggabungkannya ke branch `main`**.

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
5. **Gabung ke Main (Merge):** Menawarkan pilihan otomatis untuk menggabungkan revisi Anda ke branch `main`, mengunggahnya ke GitHub, lalu otomatis mengembalikan Anda ke branch `spentika` untuk melanjutkan pekerjaan.

---

## 🛠️ Alur Kerja Manual (Jika Tidak Menggunakan Script)

Jika sewaktu-waktu Anda ingin melakukan langkah-langkah ini secara manual lewat terminal, berikut urutan perintah yang benar:

### 1. Simpan Perubahan di Branch Kerja Anda (`spentika`)
```bash
git add .
git commit -m "pesan revisi Anda"
git push origin spentika
```

### 2. Gabungkan ke Branch `main` agar Tidak Lupa!
```bash
# Pindah ke branch main
git checkout main

# Tarik versi terbaru dari GitHub (jika ada perubahan dari luar)
git pull origin main

# Gabungkan revisi dari branch spentika ke main
git merge spentika

# Dorong perubahan main ke GitHub
git push origin main

# Kembali ke branch spentika untuk melanjutkan koding
git checkout spentika
```

### 3. Buat Tag Rilis Khusus untuk VPS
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
