kita review kode ya 
file image-compressor.js 
## Review Kode `compressImageClient` & `clientUploader`

Secara keseluruhan kodenya sudah solid dan polanya sudah benar. Berikut review lengkapnya:

---

### ✅ Yang Sudah Bagus

- **Aspect ratio preserved** — logika proporsional sudah benar
- **Fallback aman** — jika kompresi gagal, file asli tetap diupload
- **Progress feedback** — `onProgress` membantu UX
- **Separation of concern** — kompresi dan upload dipisah dengan baik

---

### ⚠️ Isu & Rekomendasi

**1. Logika resize tidak simetris — ada bug halus**

Kode saat ini hanya cek satu sisi (terpanjang), tapi tidak handle kasus di mana *keduanya* melebihi batas:

```js
// ❌ Kondisi sekarang: jika width > height tapi width < maxWidth,
// height yang melebihi maxHeight tidak dicek sama sekali

// ✅ Ganti dengan:
const ratio = Math.min(maxWidth / width, maxHeight / height, 1);
width = Math.round(width * ratio);
height = Math.round(height * ratio);
```

Lebih pendek, lebih aman, cover semua kasus.

---

**2. Memory leak — `img.src` dan blob URL tidak di-revoke**

Di mobile, ini penting karena RAM terbatas:

```js
// Setelah img.onload selesai, tambahkan:
img.onload = () => {
    // ... logika canvas ...
    canvas.toBlob((blob) => {
        // ...
        URL.revokeObjectURL(img.src); // ✅ cleanup jika pakai object URL
    });
};
```

> Catatan: karena kamu pakai `readAsDataURL` (bukan `createObjectURL`), ini tidak critical sekarang — tapi worth dipertimbangkan jika nanti beralih ke `createObjectURL` yang lebih efisien.

---

**3. `readAsDataURL` boros memori di mobile — pertimbangkan `createObjectURL`**

`readAsDataURL` mengubah file jadi base64 string (33% lebih besar dari file asli) sebelum dimuat ke `<img>`. Di HP dengan RAM terbatas, ini bisa jadi masalah untuk foto 10MB+:

```js
// ✅ Lebih efisien:
const objectUrl = URL.createObjectURL(file);
img.src = objectUrl;

img.onload = () => {
    URL.revokeObjectURL(objectUrl); // Langsung revoke setelah load
    // ... lanjut ke canvas ...
};
```

---

**4. File non-JPEG (PNG transparan) kehilangan transparansi tanpa peringatan**

Jika user upload PNG dengan background transparan, hasil `.jpg`-nya akan jadi hitam/putih solid:

```js
// ✅ Isi background putih dulu sebelum drawImage:
ctx.fillStyle = '#FFFFFF';
ctx.fillRect(0, 0, width, height);
ctx.drawImage(img, 0, 0, width, height);
```

---

**5. Tidak ada validasi tipe/ukuran file di awal**

```js
// ✅ Tambahkan di awal handleFileChange:
const MAX_SIZE_MB = 20;
if (file.size > MAX_SIZE_MB * 1024 * 1024) {
    this.errorMsg = `Ukuran file maksimal ${MAX_SIZE_MB}MB.`;
    return;
}
```

---

**6. `compressionProgress` tidak di-reset jika upload langsung (non-gambar)**

```js
// Di blok else (non-image), tambahkan reset:
} else {
    this.compressionProgress = 0; // ✅
    this.startUpload(file);
}
```

Kalau tidak, jika user upload gambar dulu lalu ganti ke PDF, progress bar kompresi sebelumnya masih kelihatan.

---

### Ringkasan Prioritas

| # | Isu | Prioritas |
|---|-----|-----------|
| 1 | Bug resize tidak simetris | 🔴 Tinggi |
| 2 | PNG transparan jadi hitam | 🔴 Tinggi |
| 3 | `readAsDataURL` boros RAM | 🟡 Medium |
| 4 | Validasi ukuran file | 🟡 Medium |
| 5 | Reset progress non-image | 🟢 Rendah |
| 6 | Memory leak object URL | 🟢 Rendah |


untuk app.js 
## Review `app.js`

Logikanya sudah kreatif, tapi ada beberapa isu yang perlu diperhatikan.

---

### ⚠️ Isu Utama

**1. Race condition — deteksi Livewire tidak reliable**

`DOMContentLoaded` kadang jalan *sebelum* Livewire sempat inject `window.Livewire` atau `[wire:id]`. Jadi `hasLivewire` bisa `false` padahal Livewire ada, lalu Alpine di-start dua kali.

```js
// ❌ Tidak aman — window.Livewire mungkin belum ada saat DOMContentLoaded
const hasLivewire = !!window.Livewire || ...
```

Deteksi paling reliable adalah via `<script>` tag Livewire yang ada di `<head>` — karena itu sudah ada sebelum DOM selesai parse:

```js
// ✅ Lebih stabil — script tag ada di HTML sejak awal
const hasLivewire = !!document.querySelector('script[data-laravel-livewire-path]');
```

Kalau kamu sudah pakai ini sebagai kondisi utama, sudah cukup. Hapus cek `window.Livewire` dan `[wire:id]` karena keduanya rawan race condition.

---

**2. Kenapa Alpine perlu dimuat manual di halaman Livewire 3?**

Livewire 3 sudah otomatis bundle dan start Alpine. Kalau kamu juga load Alpine dari `app.js` di halaman Livewire, memang akan conflict. Solusi yang lebih bersih adalah:

```js
// ✅ Opsi lebih simpel — tidak perlu deteksi sama sekali
// Di halaman Livewire: jangan include app.js, atau pisah entry point
// Di halaman statis: include app.js yang load Alpine normal
```

Pisah jadi dua entry point (`app.js` dan `app-livewire.js`) lebih predictable daripada deteksi runtime.

---

**3. Guard `if (!window.Alpine)` sudah bagus, tapi...**

```js
if (!window.Alpine) {
    window.Alpine = Alpine;
    Alpine.start();
}
```

Ini sebagai safety net oke, tapi kalau guard ini yang jadi andalan utama, berarti ada kemungkinan kode sampai ke sini padahal Livewire ada — artinya deteksi di atas sudah gagal. Jangan rely pada guard ini sebagai solusi utama.

---

**4. `console.log` sebaiknya dihapus di production**

```js
// ❌ Jangan tinggalkan di production
console.log('Alpine loaded locally (Static Page)');
console.log('Alpine handled by Livewire');
```

Kalau butuh debugging, pakai:
```js
if (import.meta.env?.DEV) {
    console.log('Alpine loaded locally (Static Page)');
}
```

---

### Versi yang Lebih Bersih

```js
import './bootstrap';
import './image-compressor';

const hasLivewire = !!document.querySelector('script[data-laravel-livewire-path]');

if (!hasLivewire) {
    import('alpinejs').then(({ default: Alpine }) => {
        if (!window.Alpine) {
            window.Alpine = Alpine;
            Alpine.start();
        }
    });
}
```

Tidak perlu `DOMContentLoaded` karena deteksi `<script>` tag bisa dilakukan kapan saja — tag itu sudah ada di HTML dari awal parse.

---

### Ringkasan

| # | Isu | Prioritas |
|---|-----|-----------|
| 1 | Race condition `window.Livewire` & `[wire:id]` | 🔴 Tinggi |
| 2 | Pertimbangkan pisah entry point | 🟡 Medium |
| 3 | `console.log` di production | 🟡 Medium |
| 4 | Hapus `DOMContentLoaded` wrapper | 🟢 Rendah | 


## Review — Form Mandiri (Step 1 Jalur Pendaftaran)

Ini versi "mandiri" (peserta langsung), jadi ada perbedaan konteks dari template sebelumnya. Berikut temuannya:

---

### 🔴 Isu Tinggi

**1. Syntax error — tag `</h5>` duplikat**

```html
{{-- ❌ Ada dua closing tag </h5> berturutan --}}
            </h5>
                    </h5>
```

Ini akan merusak DOM structure. Salah satu harus dihapus.

---

**2. `@js($allSchoolsOfOrigin)` — masalah yang sama dari template sebelumnya**

Masih inject semua data sekolah ke DOM. Di konteks mandiri (publik), ini bahkan lebih berisiko karena:
- Halaman ini diakses ratusan/ribuan user bersamaan
- Setiap request bawa payload data yang sama besar
- Data sekolah bisa berisi info yang tidak perlu diekspos ke publik

---

**3. Pencarian Ukur Jarak pakai `wire:model.live.debounce` — beda pendekatan dari template panitia**

```html
{{-- Template mandiri: server-side search --}}
wire:model.live.debounce.500ms="search_ukur_jarak"

{{-- Template panitia: client-side Alpine filter --}}
measurements: @js($allMeasurements),
```

Ini tidak konsisten. Yang mana yang benar? Kalau data ukur jarak sensitif (ada NIK, NISN), **server-side lebih aman** untuk mandiri. Tapi pastikan ini disengaja, bukan karena copy-paste yang tidak selesai disesuaikan.

---

**4. XSS — `{!! $waLink !!}` menerima output dari `@php` block**

```php
$waLink = $noWaClean ? '<a href="https://wa.me/' . $noWaClean . '" ...>' . $noWa . '</a>' : '';
```

`$noWa` dari `get_setting()` dirender unescaped. Kalau setting ini bisa diedit oleh admin yang tidak dipercaya, ini XSS. Minimal wrap dengan:

```php
$waLink = $noWaClean ? '<a href="https://wa.me/' . e($noWaClean) . '"...>' . e($noWa) . '</a>' : '';
```

---

### 🟡 Isu Medium

**5. Dropdown hasil search ukur jarak tidak ada kondisi "Ketik minimal N karakter"**

```html
{{-- ❌ Tidak ada hint minimal karakter — dropdown muncul kosong saat focus --}}
<div x-show="open" class="absolute z-50 w-full mt-2 ...">
    @forelse($this->ukurJarakStudents as $ujData)
        ...
    @empty
        @if(strlen($search_ukur_jarak) >= 6)
            <div>Kode tidak ditemukan...</div>
        @endif
    @endforelse
</div>
```

Masalahnya: saat user baru focus (belum ketik apa-apa), dropdown muncul tapi kosong total — tidak ada feedback sama sekali. Tambahkan hint seperti "Ketik 6 digit kode registrasi...".

---

**6. `maxlength="6"` di input kode registrasi — tidak ada feedback visual**

User tidak tahu kenapa tiba-tiba tidak bisa ketik lebih dari 6 karakter. Tambahkan counter atau hint:

```html
<p class="text-[10px] font-bold text-slate-400 mt-1">Maksimal 6 karakter</p>
```

---

**7. Markdown `**bold**` di dalam HTML tidak akan render**

```html
{{-- ❌ Ini akan tampil sebagai teks literal **...** --}}
<p class="...">Silakan hubungi **Panitia SPMB** ... **Kode Registrasi Jarak**</p>
```

Ganti dengan tag HTML:

```html
<strong>Panitia SPMB</strong> ... <strong>Kode Registrasi Jarak</strong>
```

Masalah yang sama juga ada di template sebelumnya (review #3).

---

**8. Field "Skor Poin Tambahan" terekspos ke user mandiri**

```html
{{-- Ini ada di form MANDIRI (peserta) --}}
<label>Skor Poin Tambahan</label>
<input type="number" wire:model.blur="academicForm.achievements_data.{{ $index }}.skor">
```

Di template panitia ini masuk akal. Di form mandiri, user bisa isi sendiri skornya — ini seharusnya readonly atau tidak ditampilkan sama sekali, dan skor dihitung otomatis dari tingkat + peringkat di backend.

---

### 🟢 Isu Rendah

**9. `animate-in shake` class tidak standar Tailwind**

```html
<div class="... animate-in shake duration-500">
```

`shake` bukan bagian dari `tailwindcss-animate`. Kalau tidak ada custom plugin, animasi ini tidak jalan. Cek apakah class ini didefinisikan di CSS custom.

**10. Konsistensi label — "Piagam Prestasi" wajib (`*`) di mandiri, opsional di panitia**

Beda requirement antara dua template untuk field yang sama. Pastikan ini memang disengaja sesuai aturan bisnis.

---

### Ringkasan

| # | Isu | Prioritas |
|---|-----|-----------|
| 1 | Tag `</h5>` duplikat — syntax error | 🔴 Tinggi |
| 2 | `@js()` data besar ke DOM publik | 🔴 Tinggi |
| 3 | Inkonsistensi pendekatan search ukur jarak | 🔴 Tinggi |
| 4 | XSS pada `{!! $waLink !!}` | 🔴 Tinggi |
| 5 | Dropdown kosong tanpa feedback | 🟡 Medium |
| 6 | Tidak ada hint `maxlength` | 🟡 Medium |
| 7 | Markdown `**bold**` tidak render di HTML | 🟡 Medium |
| 8 | User mandiri bisa isi skor sendiri | 🟡 Medium |
| 9 | `animate-in shake` tidak standar | 🟢 Rendah |
| 10 | Inkonsistensi wajib/opsional piagam | 🟢 Rendah |


## Review — Step 6 Nilai & Akademik (Mandiri)

Template ini lebih bersih dari step sebelumnya. Berikut temuannya:

---

### 🔴 Isu Tinggi

---

**2. Tidak ada batas maksimal tambah prestasi**

```html
{{-- ❌ Tidak ada kondisi < 5, tombol selalu tampil --}}
<button type="button" wire:click="addAchievement">TAMBAH PRESTASI</button>
```

Di template step 1 mandiri dan panitia ada guard `@if(count(...) < 5)`, tapi di sini hilang. User bisa tambah tak terbatas dari sisi template. Backend method `addAchievement()` harus punya guard juga.

---

**3. `number_format($academicForm->grade_data['skor_akhir'], 2)` tanpa null-safe**

```php
{{-- ❌ Akan error jika key 'skor_akhir' tidak ada --}}
{{ number_format($academicForm->grade_data['skor_akhir'], 2) }}

{{-- ✅ Template lain sudah pakai null coalescing, ini ketinggalan --}}
{{ number_format($academicForm->grade_data['skor_akhir'] ?? 0, 2, '.', '') }}
```

---

### 🟡 Isu Medium

**4. Spinner upload duplikat 4+ kali — masalah yang sama**

Blok `isCompressing`/`isUploading` masih copy-paste di setiap uploader (file_piagam per loop, berkas_rapor, berkas_tka). Sudah dibahas di review sebelumnya, prioritas untuk diextract ke Blade component.

---

**5. Tidak ada `accept` di semua `<input type="file">`**

```html
{{-- ❌ Semua file diterima --}}
<input type="file" @change="handleFileChange($event)">
```

Tapi di hint bawah ada keterangan:
```html
<p>* Format JPG, PNG, PDF. Maksimal 20MB per file.</p>
```

Hint ada tapi filter tidak aktif. Tambahkan:
```html
<input type="file" accept="image/jpeg,image/png,application/pdf" @change="handleFileChange($event)">
```

---

**6. Klaim "Maksimal 20MB" tidak konsisten dengan kompressor**

```html
<p>* Format JPG, PNG, PDF. Maksimal 20MB per file.</p>
```

Di `compressImageClient` dari review pertama, tidak ada validasi ukuran. User bisa upload foto 50MB — kompressor akan mencoba memprosesnya di memory HP yang terbatas dan kemungkinan crash/freeze. Batas di hint harus diikuti validasi nyata di `handleFileChange`.

---

**7. `@foreach` tanpa empty state**

```html
@foreach($academicForm->achievements_data as $index => $achievement)
    ...
@endforeach
{{-- Tidak ada @empty / kondisi kosong --}}
```

Template step lainnya punya state kosong ("Belum ada data prestasi..."). Di sini langsung `@foreach` saja, jadi kalau kosong tidak ada visual feedback sama sekali — bagian "Data Prestasi" kelihatan seperti hilang.

---

**8. Label field nilai tidak ada placeholder**

```html
{{-- ❌ Input kosong tanpa placeholder --}}
<input type="number" step="0.01" wire:model.blur="academicForm.grade_data.rata_rata_rapor"
    class="w-full text-2xl font-black ...">
```

Template step 1 punya `placeholder="0.00"`, di sini tidak ada. Konsistensi kecil tapi berpengaruh ke UX mobile.

---

### 🟢 Isu Rendah

**9. Info jarak "cadangan validasi pindah jalur" terlalu teknis untuk user**

```html
<p class="... italic text-xs">Data ini tersimpan sebagai cadangan validasi jika pendaftar melakukan pindah jalur.</p>
```

Ini bahasa internal sistem yang tidak perlu diekspos ke peserta. Cukup tampilkan data jaraknya saja tanpa penjelasan teknis ini.

**10. `wire:model` tanpa `.blur` di field `nama_lomba` dan `tahun`**

```html
{{-- Ini sync setiap keystroke → trigger Livewire request tiap huruf --}}
<input type="text" wire:model="academicForm.achievements_data.{{ $index }}.nama_lomba">
<input type="number" wire:model="academicForm.achievements_data.{{ $index }}.tahun">
```

Konsisten pakai `.blur` atau `.lazy` untuk semua field di dalam loop prestasi.

---

### Ringkasan

| # | Isu | Prioritas |
|---|-----|-----------|

| 2 | Tidak ada batas maksimal prestasi | 🔴 Tinggi |
| 3 | `skor_akhir` tanpa null-safe | 🔴 Tinggi |
| 4 | Spinner upload duplikat | 🟡 Medium |
| 5 | Tidak ada `accept` di input file | 🟡 Medium |
| 6 | Klaim 20MB tanpa validasi nyata | 🟡 Medium |
| 7 | `@foreach` tanpa `@empty` state | 🟡 Medium |
| 8 | Input nilai tanpa placeholder | 🟢 Rendah |
| 9 | Teks teknis "cadangan validasi" | 🟢 Rendah |
| 10 | `wire:model` tanpa `.blur` di loop | 🟢 Rendah |


## Review — Step 7 Unggah Berkas & Bantuan (Mandiri)

Template ini lebih ringkas dari sebelumnya. Berikut temuannya:

---

### 🔴 Isu Tinggi



**2. Klaim "maksimal 2MB" di hint tapi tidak ada validasi nyata**

```html
<p>...Format: JPG, PNG, atau PDF, maksimal 2MB per file.</p>
```

Sama seperti step 6 — tidak ada validasi ukuran di `handleFileChange`. Bahkan lebih kritis di sini karena dokumen seperti KK/Akta sering berupa PDF scan yang bisa besar. Validasi harus ada di JS sebelum upload.

---

**3. Model Livewire `uploadedFiles.{{ $index }}` — index bisa bergeser saat hapus**

```html
x-data="clientUploader({ model: 'uploadedFiles.{{ $index }}' })"
```

Kalau user hapus dokumen index 1 dari 3, maka index 2 jadi 1. Alpine sudah diinit dengan model string lama (`uploadedFiles.2`) dan tidak akan update. File bisa tersimpan ke slot yang salah. Pertimbangkan key unik berbasis `jenis_dokumen` daripada integer index:

```html
{{-- Lebih stabil --}}
model: 'uploadedFiles.{{ $doc['jenis_dokumen'] }}'
```

---

### 🟡 Isu Medium

**4. `border border-2` redundan di dua tempat**

```html
{{-- ❌ Dua class border yang conflict --}}
<div class="bg-white rounded-2xl border border-2 border-slate-300 p-6">
```

`border` (1px) dan `border-2` (2px) tidak bisa dipakai bersamaan — `border-2` yang menang tapi `border` tidak perlu ada. Ada di dua container berbeda di template ini.

---

**5. Select KIP tidak ada `border` styling yang visible**

```html
{{-- Input di dark background tapi tidak ada border class yang jelas --}}
<input type="text" wire:model="docForm.nomor_kip" 
    class="w-full bg-white/5 border-white/10 rounded-xl px-4 py-3 ...">
```

`border-white/10` sangat transparan — di dark background hasilnya hampir tidak kelihatan. User tidak tahu ini input field. Tambahkan minimal `border` class yang visible atau `ring`.

---



**7. Tombol "Tambah Berkas Lain" tidak ada batas maksimal**

```html
<button type="button" wire:click="addLainnya">Tambah Berkas Lain</button>
```

Tidak ada guard jumlah maksimal dokumen tambahan, sama seperti prestasi di step 6. Backend `addLainnya()` harus punya guard.

---

**8. Spinner upload masih duplikat — konsistensi dengan review sebelumnya**

Sudah dibahas, tapi tetap relevan dicatat untuk tracking.

---

### 🟢 Isu Rendah

**9. Emoji `📷` di keterangan format**

```html
<div class="mt-1 text-[9px] font-bold text-amber-600">📷 Format: JPG/PNG saja</div>
```

Emoji tidak konsisten dengan desain sistem yang lain — semua tempat lain pakai SVG icon. Di beberapa browser lama/device tertentu emoji bisa render berbeda ukuran.

**10. Kartu welfare tidak ada empty state**

```html
@foreach($docForm->welfares_data as $index => $welfare)
    ...
@endforeach
{{-- Tidak ada kondisi kosong --}}
```

Kalau kosong, section "Kartu Lain" hanya menampilkan header dan tombol `+` saja — tidak ada hint bahwa belum ada kartu. Tambahkan teks kecil "Belum ada kartu bantuan lain."

**11. Option value welfare pakai prefix angka**

```html
<option value="01) PKH">PKH</option>
<option value="02) PIP">PIP/KIP</option>
```

Value `"01) PKH"` terlihat seperti display label, bukan value bersih. Idealnya value dan label dipisah:

```html
<option value="PKH">PKH</option>
<option value="PIP">PIP/KIP</option>
```

---

### Ringkasan

| # | Isu | Prioritas |
|---|-----|-----------|

| 2 | Klaim 2MB tanpa validasi nyata | 🔴 Tinggi |
| 3 | Index bergeser saat hapus dokumen | 🔴 Tinggi |
| 4 | `border border-2` redundan | 🟡 Medium |
| 5 | Input KIP tidak visible di dark bg | 🟡 Medium |

| 7 | Tidak ada batas tambah berkas | 🟡 Medium |
| 8 | Spinner duplikat | 🟡 Medium |
| 9 | Emoji tidak konsisten dengan sistem | 🟢 Rendah |
| 10 | Welfare tanpa empty state | 🟢 Rendah |
| 11 | Value option welfare pakai prefix angka | 🟢 Rendah |


## Review — Step 1 Panitia (Versi Terbaru)

Konteks penting: ini form **panitia** (internal/admin), bukan publik. Jadi beberapa isu dari review mandiri memang tidak berlaku di sini. Fokus review disesuaikan.

---

### 🔴 Isu Tinggi

**1. `@js($allMeasurements)` — data NIK/NISN semua peserta diinject ke DOM**

Di konteks panitia ini lebih berbahaya dari sisi privasi:

```html
measurements: @js($allMeasurements),
```

Seluruh data ukur jarak (termasuk NIK, NISN) dikirim ke browser panitia dalam satu payload. Kalau halaman ini dibuka dan di-inspect, semua data raw terekspos. Pertimbangkan:
- Filter hanya field yang perlu: `id`, `nama_lengkap`, `registration_code`, `jarak_meter` — hapus `nik`/`nisn` dari payload Alpine
- Atau batasi dengan `->select([...])`  di controller/computed property sebelum di-pass ke view

---

**2. `previewUrl`/`showPreview` scope Alpine tidak jelas**

Sudah diidentifikasi di review pertama, tapi belum ada perbaikan di file ini:

```html
@click.prevent="previewUrl = '{{ Storage::url($selected_measurement->bukti_jarak) }}'; previewType = 'image'; showPreview = true"
```

Kalau parent `x-data` tidak mendefinisikan ketiga variabel ini, klik tombol "Lihat" akan silent fail. Pastikan ada parent scope yang mendefinisikannya, atau pindahkan ke component Alpine tersendiri.

---

### 🟡 Isu Medium

**3. Upload file di form panitia — tidak ada `accept` attribute**

Kamu bilang "agak longgar soal upload file" untuk panitia, tapi tetap ada batas minimal yang masuk akal:

```html
{{-- Semua file diterima tanpa filter --}}
<input type="file" @change="handleFileChange($event)">
```

Untuk `temp_bukti_jarak` (bukti jarak), hint sudah ada:
```html
<p>* Surat Domisili/KK/Peta (PDF/JPG max 2MB)</p>
```

Tapi filter `accept` tidak aktif. Minimal untuk bukti jarak yang memang sudah diketahui formatnya:

```html
accept=".jpg,.jpeg,.png,.pdf"
```

Untuk upload piagam prestasi dan SKHNR/SHTKA — kalau panitia memang perlu lebih fleksibel (misal upload scan format lain), bisa tetap tanpa `accept`. Ini judgment call berdasarkan kebutuhan operasional.

---

**4. `$allSchoolsOfOrigin` — masih inject semua data sekolah**

Sama seperti review sebelumnya. Di konteks panitia mungkin lebih acceptable karena traffic lebih sedikit, tapi kalau datanya ribuan record tetap berdampak ke performa render halaman.

---

**5. Field "Skor Poin Tambahan" — di panitia ini wajar diisi manual**

Berbeda dari form mandiri, **panitia memang berwenang isi skor langsung**. Jadi field ini tidak perlu dipermasalahkan di sini. ✅

---

**6. `wire:model` tanpa `.blur` di field `nama_lomba` dan `tahun` dalam loop**

```html
{{-- Sync setiap keystroke, trigger request tiap huruf --}}
wire:model="academicForm.achievements_data.{{ $index }}.nama_lomba"
wire:model="academicForm.achievements_data.{{ $index }}.tahun"
```

Panitia sering input data cepat — ini bisa menyebabkan banyak request bersamaan.

---

### 🟢 Isu Rendah

**7. Label SKHNR/SHTKA tanpa tanda `*` wajib di versi panitia**

```html
{{-- Panitia: tidak ada tanda * --}}
<p>Upload SKHNR</p>

{{-- Mandiri: ada tanda * --}}
<p>Upload SKHNR <span class="text-rose-500">*</span></p>
```

Kalau di panitia memang opsional (karena bisa diupload belakangan), ini benar. Tapi kalau tetap wajib, perlu konsisten.

**8. Piagam prestasi label "Opsional" di panitia vs wajib `*` di mandiri**

Sama seperti poin 7 — pastikan ini memang disengaja sesuai rule bisnis, bukan kelewatan saat copy-paste.

---

### Ringkasan

| # | Isu | Prioritas |
|---|-----|-----------|
| 1 | NIK/NISN diinject via `@js($allMeasurements)` | 🔴 Tinggi |
| 2 | Scope Alpine `previewUrl`/`showPreview` tidak jelas | 🔴 Tinggi |
| 3 | Minimal `accept` untuk `temp_bukti_jarak` | 🟡 Medium |
| 4 | `@js($allSchoolsOfOrigin)` data besar | 🟡 Medium |
| 5 | `wire:model` tanpa `.blur` di loop | 🟡 Medium |
| 6 | Konsistensi wajib/opsional SKHNR & piagam | 🟢 Rendah |


## Review — Step Nilai & Akademik (Panitia)

Membandingkan dengan versi mandiri (document index 4), ada beberapa perbedaan konteks yang perlu dicatat.

---

### 🔴 Isu Tinggi

**1. `number_format($academicForm->grade_data['skor_akhir'], 2)` tanpa null-safe**

```php
{{-- ❌ Error jika key tidak ada --}}
{{ number_format($academicForm->grade_data['skor_akhir'], 2) }}

{{-- ✅ Versi mandiri sudah benar --}}
{{ number_format($academicForm->grade_data['skor_akhir'] ?? 0, 2, '.', '') }}
```

Ini regresi — versi mandiri sudah fix, versi panitia belum. Panitia mungkin sering buka form kosong/baru, jadi risiko error ini lebih tinggi.

---

**2. Tidak ada batas maksimal tambah prestasi**

```html
{{-- ❌ Tombol selalu tampil, tidak ada guard --}}
<button type="button" wire:click="addAchievement">TAMBAH PRESTASI</button>
```

Sama seperti mandiri step 6. Di versi panitia justru lebih rawan karena panitia mungkin input data banyak sekaligus dan tidak sadar ada batas.

---

**3. `wire:model` tanpa `.blur` di field dalam loop**

```html
{{-- ❌ Sync setiap keystroke --}}
wire:model="academicForm.achievements_data.{{ $index }}.nama_lomba"
wire:model="academicForm.achievements_data.{{ $index }}.tahun"
```

Panitia cenderung input data lebih cepat dari peserta mandiri. Ini akan menyebabkan banyak request Livewire bersamaan saat panitia mengetik nama lomba.

---

### 🟡 Isu Medium

**4. `@foreach` tanpa `@empty` state**

```html
@foreach($academicForm->achievements_data as $index => $achievement)
    ...
@endforeach
{{-- Tidak ada @empty --}}
```

Kalau belum ada prestasi, area di bawah header "Data Prestasi" langsung kosong tanpa visual apapun. Berbeda dari versi step 1 panitia yang punya empty state. Perlu konsisten:

```html
@forelse($academicForm->achievements_data as $index => $achievement)
    ...
@empty
    <div class="py-10 border-2 border-dashed border-slate-200 rounded-2xl text-center">
        <p class="text-xs font-bold text-slate-400">Belum ada data prestasi.</p>
    </div>
@endforelse
```

---

**5. Klaim "Maksimal 20MB" tanpa validasi di JS**

```html
<p>* Format JPG, PNG, PDF. Maksimal 20MB per file.</p>
```

Konteks panitia memang lebih longgar, tapi 20MB tetap perlu divalidasi di `handleFileChange`. Foto scan dokumen yang besar bisa freeze browser panitia juga, apalagi kalau panitia pakai laptop sekolah yang spesifikasinya rendah.

---

**6. Teks "cadangan validasi pindah jalur" masih ada**

```html
<p class="... italic text-xs">Data ini tersimpan sebagai cadangan validasi jika pendaftar melakukan pindah jalur.</p>
```

Di konteks panitia ini lebih acceptable karena panitia adalah pengguna internal. Tapi masih terasa seperti komentar kode yang bocor ke UI. Kalau mau dipertahankan, minimal jadikan tooltip atau hilangkan.

---

### 🟢 Isu Rendah

**7. Input nilai tidak ada `placeholder`**

```html
{{-- ❌ Tidak ada placeholder --}}
<input type="number" step="0.01" wire:model.blur="academicForm.grade_data.rata_rata_rapor"
    class="w-full text-2xl font-black ...">
```

Versi mandiri punya `placeholder="0.00"`. Konsistensi kecil tapi membantu panitia tahu format yang diharapkan.

**8. Upload piagam wajib (`*`) di panitia — sama seperti mandiri**

Di versi mandiri step 6 ini sudah dibahas. Pastikan ini memang disengaja rule bisnisnya wajib di kedua konteks.

**9. Spinner upload masih duplikat**

Sudah dibahas berulang kali, masih belum diekstrak ke component.

---

### Perbedaan Positif vs Versi Mandiri ✅

- Skor bisa diisi manual panitia — **benar dan wajar**
- Tidak ada masalah `@js()` data besar di step ini — **bersih**
- Upload longgar tanpa `accept` — **sesuai konteks panitia**

---

### Ringkasan

| # | Isu | Prioritas |
|---|-----|-----------|
| 1 | `skor_akhir` tanpa null-safe — regresi dari mandiri | 🔴 Tinggi |
| 2 | Tidak ada batas maksimal prestasi | 🔴 Tinggi |
| 3 | `wire:model` tanpa `.blur` di loop | 🔴 Tinggi |
| 4 | `@foreach` tanpa empty state | 🟡 Medium |
| 5 | Klaim 20MB tanpa validasi JS | 🟡 Medium |
| 6 | Teks teknis "cadangan validasi" | 🟡 Medium |
| 7 | Input nilai tanpa placeholder | 🟢 Rendah |
| 8 | Konsistensi wajib/opsional piagam | 🟢 Rendah |
| 9 | Spinner duplikat | 🟢 Rendah |


## Review — Step Berkas & Bantuan (Panitia)

Membandingkan dengan versi mandiri (document index 5), ada beberapa perubahan positif dan beberapa isu baru.

---

### ✅ Perubahan Positif vs Versi Mandiri

Hint keterangan sudah disesuaikan konteks panitia:
```html
{{-- ✅ Sudah ada keterangan eksplisit untuk panitia --}}
<p>Pengunggahan berkas oleh Panitia bersifat <strong>Opsional</strong>. Format: JPG, PNG, atau PDF, maksimal 2MB per file.</p>
```

Bagus — ini menjawab pertanyaan "longgar untuk panitia" dengan cara yang tepat: eksplisit di UI.

---

### 🔴 Isu Tinggi

**1. Semua dokumen ditandai "Opsional" termasuk KIP**

```php
@if(in_array($doc['jenis_dokumen'], ['KK', 'Akta', 'Ijazah', 'Pas Foto']))
    <span ...>Opsional</span>
@endif
```

KIP masuk list ini — tapi `KIP` tidak ada di kondisi `@if` di atas, jadi KIP tidak dapat label "Opsional". Tapi logika ini inkonsisten dengan mandiri yang `$isWajib` mencakup `['KK', 'Akta', 'Ijazah']`. Di panitia semuanya opsional — kalau memang begitu, label "Opsional" seharusnya muncul di **semua** dokumen, bukan hanya sebagian. Sekarang KIP dan dokumen tambahan tidak dapat label apapun — terkesan ambigu.

---

**2. Index bergeser saat hapus dokumen — masalah sama seperti mandiri**

```html
{{-- ❌ Masih pakai integer index --}}
x-data="clientUploader({ model: 'uploadedFiles.{{ $index }}' })"
```

Isu ini belum diperbaiki dari review mandiri. Kalau panitia hapus dokumen di tengah list, Alpine component yang sudah diinit tidak akan update model string-nya.

---

**3. Klaim "maksimal 2MB" tanpa validasi JS**

Sama seperti mandiri. Di konteks panitia justru lebih berisiko karena panitia mungkin upload scan dokumen fisik yang besar.

---

### 🟡 Isu Medium

**4. `border border-2` redundan — masih ada**

```html
{{-- ❌ Dua kali di template ini --}}
<div class="bg-white rounded-2xl border border-2 border-slate-300 p-6">
<div class="bg-white rounded-2xl border border-2 border-slate-300 p-6">
```

Sudah diidentifikasi di review mandiri, belum diperbaiki.

---

**5. Input KIP tidak visible di dark background — masih ada**

```html
<input type="text" wire:model="docForm.nomor_kip" 
    class="w-full bg-white/5 border-white/10 rounded-xl px-4 py-3 ...">
```

`border-white/10` hampir invisible. Sudah dibahas di review mandiri. Panitia yang input data cepat mungkin tidak sadar ini field yang bisa diedit.

---

**6. Welfare tanpa empty state — masih ada**

```html
@foreach($docForm->welfares_data as $index => $welfare)
    ...
@endforeach
{{-- Tidak ada kondisi kosong --}}
```

Kalau kosong, section "Kartu Lain" hanya menampilkan header + tombol `+`. Tidak ada feedback visual.

---

**7. Option value welfare pakai prefix angka — masih ada**

```html
<option value="01) PKH">PKH</option>
<option value="02) PIP">PIP/KIP</option>
```

Belum diperbaiki dari review mandiri.

---

**8. Tidak ada batas maksimal `addLainnya` dan `addWelfare`**

```html
<button type="button" wire:click="addLainnya">Tambah Berkas Lain</button>
<button type="button" wire:click="addWelfare">+</button>
```

Keduanya tidak ada guard di template. Backend harus punya batas, tapi UI juga sebaiknya konsisten.

---

### 🟢 Isu Rendah

**9. Emoji `📷` masih ada**

```html
<div class="mt-1 text-[9px] font-bold text-amber-600">📷 Format: JPG/PNG saja</div>
```

Sudah dibahas di review mandiri. Ganti dengan SVG icon yang konsisten dengan sistem.

**10. Nomor KIP tanpa placeholder**

```html
<input type="text" wire:model="docForm.nomor_kip" 
    class="w-full bg-white/5 ...">
{{-- Tidak ada placeholder --}}
```

Sudah dibahas di review mandiri — minimal tambahkan placeholder hint.

---

### Ringkasan

| # | Isu | Prioritas | Status vs Mandiri |
|---|-----|-----------|-------------------|
| 1 | Label "Opsional" tidak konsisten untuk semua dokumen | 🔴 Tinggi | Baru |
| 2 | Index bergeser saat hapus dokumen | 🔴 Tinggi | Sama |
| 3 | Klaim 2MB tanpa validasi JS | 🔴 Tinggi | Sama |
| 4 | `border border-2` redundan | 🟡 Medium | Sama |
| 5 | Input KIP tidak visible di dark bg | 🟡 Medium | Sama |
| 6 | Welfare tanpa empty state | 🟡 Medium | Sama |
| 7 | Option value welfare prefix angka | 🟡 Medium | Sama |
| 8 | Tidak ada batas `addLainnya`/`addWelfare` | 🟡 Medium | Sama |
| 9 | Emoji `📷` tidak konsisten | 🟢 Rendah | Sama |
| 10 | Nomor KIP tanpa placeholder | 🟢 Rendah | Sama |

---

### Catatan untuk Tahap Perbaikan

Sebelum kita mulai ubah semua file, ada baiknya kita sepakati dulu beberapa hal:

1. **Komponen Blade reusable** — spinner upload, file preview state, dan progress indicator sebaiknya diekstrak sekarang sebelum diubah di 7+ template
2. **Validasi ukuran file di JS** — perlu diputuskan: batas berapa untuk mandiri vs panitia, lalu update sekali di `image-compressor.js`
3. **Index bergeser** — perlu keputusan apakah pakai `jenis_dokumen` sebagai key atau solusi lain, karena ini mempengaruhi backend juga