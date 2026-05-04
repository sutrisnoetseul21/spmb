# Panduan Frontend PPDB - Portal SPMB

Dokumen ini berisi aturan penting mengenai arsitektur CSS dan JavaScript pada proyek PPDB agar tampilan tetap konsisten dan performa optimal.

## ⚠️ PERINGATAN PENTING

1. **JANGAN GUNAKAN TAILWIND CDN**
   - Website ini sudah menggunakan **Vite & Tailwind CSS v3 (Local Build)**.
   - Menambahkan `<script src="https://cdn.tailwindcss.com"></script>` di file Blade akan merusak performa dan bisa menyebabkan konflik tampilan.
   - Gunakan perintah `npm run build` setelah mengedit file Blade untuk memperbarui CSS.

2. **KONFLIK ALPINE.JS**
   - Halaman yang menggunakan **Livewire** (seperti Pendaftaran, Rekapitulasi, Daftar Peserta) sudah memiliki Alpine.js bawaan.
   - **DILARANG** menambahkan script Alpine CDN manual di halaman Livewire karena akan menyebabkan error "Multiple instances of Alpine running" yang merusak fungsi dropdown/modal.

---

## 🛠️ TEKNOLOGI YANG DIGUNAKAN

- **CSS Framework**: Tailwind CSS v3 (Stable).
- **Asset Bundler**: Vite.
- **Interactivity**: Alpine.js (via Livewire atau CDN pada halaman statis).
- **Custom Header**: 
  - `public/css/frontend-header.css` (Halaman Publik)
  - `public/css/panitia-header.css` (Halaman Panitia)

---

## 🚀 CARA MENGEMBANGKAN (DEVELOPMENT)

### 1. Menambahkan Class Tailwind Baru
Jika Anda menambahkan class Tailwind baru di file `.blade.php`, Anda harus menjalankan perintah build agar class tersebut terdaftar di file CSS final:
```bash
npm run build
```

### 2. Struktur File
- **Blade Files**: Lokasi scan otomatis ada di `resources/views/**/*.blade.php`.
- **CSS Utama**: `resources/css/app.css`.
- **Custom CSS**: Jika butuh CSS murni yang sangat spesifik, tambahkan di folder `public/css/`.

---

## 📝 CATATAN SEJARAH (LOG)
- **Mei 2026**: Downgrade dari Tailwind v4 ke v3 karena ketidakcocokan engine v4 dengan codingan dashboard lama (v3). Keputusan diambil untuk menjaga stabilitas tampilan tanpa mengorbankan performa (Zero CDN).
