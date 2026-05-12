# Rencana Refactor Pendaftaran Panitia (FrontendRegistrationV3)

Dokumen ini mencatat rencana dan progres pemecahan file pendaftaran sisi panitia agar menggunakan standar Form Objects yang sama dengan pendaftaran mandiri.

## 1. File yang Akan Direfactor

| Nama File | Ukuran | Target Refactor | Status |
| :--- | :---: | :--- | :---: |
| `resources/views/livewire/frontend-registration-v3.blade.php` | 1.100+ | Split HTML ke folder `partials/panitia/` | ✅ Selesai |
| `app/Livewire/FrontendRegistrationV3.php` | 772 | Migrasi ke Form Objects & Integrasi Ukur Jarak | ✅ Selesai |

---

## 2. Rencana Kerja (Action Plan)

### Fase 1: Refactor View (Partial Views)
- [x] Buat folder `resources/views/livewire/panitia-registration/partials/`.
- [x] Pecah 7 Step ke file terpisah (re-use logic dari mandiri tapi sesuaikan UI panitia).
- [x] Pisahkan modal konfirmasi dan modal sukses ke file terpisah.

### Fase 2: Refactor Logic (Form Objects)
- [x] Hubungkan komponen dengan 7 Form Objects yang sudah ada.
- [x] Pindahkan logika `selectUkurJarakStudent` agar kompatibel dengan Form Objects.
- [x] Pastikan default `status_seleksi` adalah `verified` (khusus panitia).

### Fase 3: Testing & Sinkronisasi
- [x] Uji coba pendaftaran manual oleh panitia.
- [x] Uji coba fitur cari data "Ukur Jarak" dan auto-fill nya.
- [x] Pastikan file upload (berkas pendukung) tersimpan dengan benar.

---

## 3. Catatan Progres
- **2026-05-12:** Backup file asli dilakukan di `dokumentasi/pendaftaran-panitia-v3/`.
- **2026-05-12:** Implementasi Fase 1, 2, dan 3 Selesai. Komponen Panitia kini modular.
