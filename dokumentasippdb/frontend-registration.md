# Dokumentasi Modernisasi Form Pendaftaran (V2)

## Deskripsi
Form pendaftaran telah dimodernisasi menggunakan Livewire dan Filament Forms v3 dengan tampilan kustom yang mewah (premium). Form ini mendukung tiga mode utama: **Buat Baru**, **Edit**, dan **View (Read-only)**.

## File Utama
1. **Component Livewire**: `app/Livewire/FrontendRegistrationFormV2.php`
2. **View Livewire**: `resources/views/livewire/frontend-registration-form-v2.blade.php`
3. **Partial CSS**: `resources/views/partials/registration-styles.blade.php` (Berisi seluruh styling premium)

## Halaman (Blade)
Semua halaman berikut menggunakan CSS yang sama melalui `@include('partials.registration-styles')`:
- **Input Baru**: `resources/views/pendaftaran.blade.php`
- **Edit Data**: `resources/views/pendaftaran-edit.blade.php`
- **View Data**: `resources/views/pendaftaran-view.blade.php`

## Catatan Penting (Troubleshooting)
### 1. CSS Tidak Aktif
Pastikan elemen pembungkus `@livewire` memiliki class `filament-form-wrapper`. 
Contoh:
```html
<div class="filament-form-wrapper">
    @livewire('frontend-registration-form-v2', ['student' => $student])
</div>
```
Tanpa class ini, selector CSS di `registration-styles.blade.php` tidak akan mengenai elemen form.

### 2. Masalah Background Hitam pada Dropdown (Select)
Jika dropdown memiliki background hitam dan teks tidak terlihat (efek dark mode OS), perbaikan sudah disertakan di CSS partial:
```css
.filament-form-wrapper select.fi-select-input option {
    background-color: #ffffff !important;
    color: #1f2937 !important;
}
```
Ini memaksa warna native `<option>` tetap putih di browser apa pun.

### 3. Mode Read-only
Untuk menampilkan data tanpa bisa diedit, kirim parameter `readonly => true` ke component:
```php
@livewire('frontend-registration-form-v2', ['student' => $student, 'readonly' => true])
```

## Struktur CSS
CSS dibagi menjadi beberapa bagian utama:
- **Wizard Header**: Styling untuk langkah-langkah (stepper) di atas.
- **Input Styling**: Membuat input, select, dan textarea terlihat modern dengan shadow lembut.
- **Custom Select**: Mengganti icon panah default select dengan icon kustom biru.
- **Reponsive Fixes**: Penyesuaian tampilan grid untuk perangkat mobile.
