# Panduan Update & Deploy Server PPDB

Dokumen ini berisi langkah-langkah yang harus dilakukan saat Anda memindahkan kode atau melakukan update di server lain (Production/Staging).

## ⚠️ PERHATIAN
Karena proyek ini telah bermigrasi dari **Tailwind CDN** ke **Vite Local Build** dan menggunakan **Tailwind v3 + Alpine.js Lokal**, Anda **WAJIB** menjalankan perintah build di server tujuan.

---

## 🚀 LANGKAH-LANGKAH UPDATE

Jalankan perintah berikut secara berurutan di terminal server tujuan:

### 1. Ambil Kode Terbaru
```bash
git pull origin main
```

### 2. Instal Dependensi JavaScript (WAJIB)
Karena ada penambahan library `alpinejs` dan `tailwindcss`, Anda harus menginstalnya terlebih dahulu:
```bash
npm install
```

### 3. Lakukan Build Aset (SANGAT PENTING)
Langkah ini akan menghasilkan file CSS dan JS final di folder `public/build/`. Tanpa langkah ini, tampilan web akan berantakan atau CSS tidak muncul.
```bash
npm run build
```

### 4. Bersihkan Cache Laravel
Agar server langsung mengenali perubahan file Blade dan konfigurasi terbaru:
```bash
php artisan optimize:clear
```

---

## 🛠️ TROUBLESHOOTING

- **Tampilan Berantakan?**: Pastikan perintah `npm run build` berhasil dijalankan tanpa error.
- **Dropdown Tidak Berfungsi?**: Pastikan folder `node_modules` sudah terisi (jalankan `npm install`).
- **Error Vite Manifest?**: Pastikan file `public/build/manifest.json` ada. Jika tidak ada, jalankan ulang `npm run build`.

---

## 📝 CATATAN KONFIGURASI
- **Node.js Version**: Disarankan menggunakan Node v18 atau lebih baru.
- **Tailwind Version**: v3.4.17 (Stable).
- **Alpine.js**: Bundled via Vite (Local).
