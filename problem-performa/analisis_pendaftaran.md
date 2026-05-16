# Analisis Performa Halaman Pendaftaran (/pendaftaran)

Berdasarkan analisis teknis terhadap komponen `FrontendRegistrationV3` dan struktur kodenya, berikut adalah identifikasi masalah yang menyebabkan halaman terasa berat dan rekomendasi optimasinya.

## 1. Masalah Utama: State Payload Terlalu Besar
Komponen `FrontendRegistrationV3` menggunakan pola *all-in-one wizard* yang menampung 7 Form Object sekaligus (`regForm`, `personalForm`, `addressForm`, `parentForm`, `periodicForm`, `academicForm`, dan `docForm`).
- **Analisis:** Dalam Livewire, seluruh properti publik (termasuk form objects) diserialisasi dan dikirim bolak-balik antara server dan browser pada setiap *request*.
- **Dampak:** Payload JSON menjadi sangat besar, memperlambat proses *hydration* dan meningkatkan penggunaan memori pada browser maupun server.

## 2. Kurangnya Debounce pada Pencarian Real-time
Ditemukan penggunaan `wire:model.live` tanpa batas waktu tunggu (debounce) pada fitur pencarian penting.
- **Lokasi:** File `step1.blade.php`, pada input `search_ukur_jarak`.
- **Analisis:** Pengetikan satu huruf memicu satu request HTTP lengkap. Jika user mengetik cepat, server akan menerima rentetan request yang saling tumpang tindih.
- **Dampak:** UI terasa *laggy* dan beban server meningkat drastis (N+1 request pada setiap ketukan keyboard).

## 3. Query Database Tidak Efisien dalam Kalkulasi Skor
Metode `calculateTotalScore()` di `AcademicDataForm.php` melakukan query database setiap kali data akademik berubah.
- **Kode Bermasalah:**
  ```php
  $bobotRapot = (float)(AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
  $bobotTka = (float)(AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);
  ```
- **Analisis:** Fungsi ini dipanggil melalui hook `updated()` di komponen utama. Setiap kali nilai input berubah, sistem melakukan query ke tabel `app_settings`.
- **Dampak:** Latensi server meningkat karena I/O database yang sebenarnya bisa dihindari.

## 4. Redundansi Query pada Siklus Render
Metode `render()` melakukan penarikan data `AdmissionPath`, `PpdbSchedule`, dan pencarian `SchoolOfOrigin` pada setiap siklus pembaruan.
- **Analisis:** Data seperti jalur pendaftaran dan jadwal sebenarnya bersifat statis selama sesi pengisian form, namun tetap di-query ulang setiap kali ada interaksi kecil di UI.

## 5. Overhead File Uploads pada Komponen Kompleks
Penggabungan logika unggah berkas (langkah 7) dengan form input data diri (langkah 1-6) dalam satu kelas Livewire yang sama.
- **Analisis:** Livewire harus mengelola status *temporary uploads* di tengah ribuan baris state data teks lainnya.

---

## Rekomendasi Perbaikan (Optimasi)

1. **Implementasi Debounce:** Tambahkan `.debounce.500ms` pada semua input pencarian (`wire:model.live.debounce.500ms`).
2. **Gunakan .blur untuk Data Statis:** Gunakan `wire:model.blur` untuk field identitas (Nama, NIK, NISN) agar request hanya dikirim saat user berpindah field.
3. **Caching Settings:** Pindahkan pengambilan nilai bobot rapor/TKA dari fungsi kalkulasi ke dalam fungsi `mount()` dan simpan dalam properti kelas.
4. **Pemisahan Komponen (Refactoring):** Idealnya, pecah setiap langkah wizard menjadi komponen Livewire terpisah. Gunakan *Parent Component* atau *Browser Session* untuk menjaga sinkronisasi data antar langkah.
5. **Optimize Render:** Simpan data statis (seperti list jalur pendaftaran) ke dalam properti privat atau gunakan cache agar tidak selalu melakukan query di fungsi `render()`.
