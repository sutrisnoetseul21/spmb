# Rencana Refactor Sistem Pendaftaran (Split Large Files)

Dokumen ini mencatat rencana dan progres pemecahan file-file besar dalam sistem pendaftaran agar lebih terstruktur dan mudah dikelola.

## 1. Daftar File Utama yang Akan Dipecah

| Nama File | Ukuran (Baris) | Target Refactor | Status |
| :--- | :---: | :--- | :---: |
| `resources/views/livewire/mandiri-registration-v3.blade.php` | 1.011 | Split HTML per Step (1-7) ke folder `partials` | ✅ Selesai |
| `app/Livewire/FrontendRegistrationV3.php` | 771 | Gunakan Livewire Form Objects untuk memisah logika validasi | ⏳ Pending |
| `app/Livewire/MandiriRegistrationV3.php` | 593 | Gunakan Livewire Form Objects & Trait untuk logika navigasi | ✅ Selesai |
| `resources/views/print/student-registration.blade.php` | 454 | Pisahkan CSS & gunakan partial untuk komponen surat | ⏳ Pending |

---

## 2. Rencana Kerja (Action Plan)

### Fase 1: Refactor View (Prioritas Utama)
- [x] Buat folder `resources/views/livewire/mandiri-registration/partials/`.
- [x] Pindahkan HTML Step 1 ke `step1.blade.php`.
- [x] Pindahkan HTML Step 2 ke `step2.blade.php`.
- [x] Pindahkan HTML Step 3 ke `step3.blade.php`.
- [x] Pindahkan HTML Step 4 ke `step4.blade.php`.
- [x] Pindahkan HTML Step 5 ke `step5.blade.php`.
- [x] Pindahkan HTML Step 6 ke `step6.blade.php`.
- [x] Pindahkan HTML Step 7 ke `step7.blade.php`.
- [x] Update file utama untuk menggunakan `@include`.

### Fase 2: Refactor Logic (Livewire Component)
- [x] Identifikasi properti dan aturan validasi per step.
- [x] Buat 7 Form Objects (`RegistrationDataForm`, `PersonalDataForm`, dll).
- [x] Refactor `MandiriRegistrationV3.php` untuk menggunakan Form Objects.
- [x] Update binding `wire:model` di seluruh partials.

### Fase 3: Integrasi & Testing
- [ ] Pastikan transisi antar step tetap berjalan mulus.
- [ ] Verifikasi proses simpan akhir ke database tidak terganggu.

---

## 3. Catatan Progres
- **2026-05-12:** Backup file asli telah dilakukan di folder `dokumentasi/.../pendaftaran/`.
- **2026-05-12:** Rencana refactor dibuat dan diupload ke GitHub.
- **2026-05-12:** Debugging navigasi Step 2 selesai. Implementasi `wire:key` dan perbaikan injeksi email otomatis.
- **2026-05-12:** Penambahan validasi "Paten" untuk NISN (10 digit) dan NIK (16 digit) serta opsional untuk No KK.
- **2026-05-12:** Transisi ke Fase 2 (Refactor Logic dengan Form Objects) selesai. Seluruh logika pendaftaran kini modular.
- **2026-05-12:** Perbaikan bug "Undefined variable $school_of_origin_id" pada Step 1 setelah refactor.
- **2026-05-12:** Seluruh perubahan Fase 2 telah di-push ke GitHub.
