# Solusi Optimasi Performa Halaman Pendaftaran (/pendaftaran)

Dokumen ini berisi rancangan solusi konkret untuk mengatasi masalah performa pada komponen
`FrontendRegistrationV3` (Panitia) dan `MandiriRegistrationV3` (Mandiri).

> **Status:** ✅ Semua solusi sudah disetujui dan siap diimplementasikan.

---

## SOLUSI 1: Dropdown Sekolah Asal Tanpa Livewire (Alpine.js Native) ✅ DISETUJUI

### Kondisi Saat Ini
Pencarian sekolah asal menggunakan `wire:model.live.debounce.300ms` yang memicu request
ke server setiap kali user mengetik. Di dalam `render()`, query ini dijalankan setiap siklus:
```php
'schoolsOfOrigin' => SchoolOfOrigin::where('nama', 'like', '%'.$search.'%')
    ->orderBy('nama')->take(50)->get()
```
Setiap ketikan → request HTTP → query DB → re-render seluruh komponen.

### Keputusan
Data sekolah asal paling banyak ~50 record. Sangat cocok untuk dimuat sekaligus di
sisi client. Payload ~5KB, filter instan tanpa request HTTP.

### Solusi yang Ditawarkan
**Muat seluruh data Sekolah Asal satu kali saat halaman load**, lalu gunakan Alpine.js
untuk pencarian & filtering di sisi client (browser).

#### Cara Kerja:
1. Di `mount()`, ambil semua data sekolah asal ke dalam properti publik:
   ```php
   public $allSchoolsOfOrigin = [];

   public function mount(): void
   {
       // ... kode existing ...
       $this->allSchoolsOfOrigin = SchoolOfOrigin::orderBy('nama')
           ->select('id', 'nama', 'npsn')
           ->get()
           ->toArray();
   }
   ```

2. Di Blade, gunakan Alpine.js untuk filter lokal (case-insensitive):
   ```html
   <div x-data="{
       open: false,
       search: '',
       schools: @js($allSchoolsOfOrigin),
       get filtered() {
           if (this.search.length < 2) return [];
           const q = this.search.toLowerCase();
           return this.schools.filter(s => s.nama.toLowerCase().includes(q)).slice(0, 30);
       }
   }">
       <input type="text" x-model="search" @focus="open = true"
              placeholder="Ketik Nama Sekolah..."
              class="...">
       <div x-show="open && search.length >= 2" class="...">
           <template x-for="school in filtered" :key="school.id">
               <button type="button"
                   @click="$wire.selectSchool(school.id, school.nama); open = false"
                   class="...">
                   <span x-text="school.nama"></span>
                   <span x-text="'NPSN: ' + (school.npsn || '-')"></span>
               </button>
           </template>
       </div>
   </div>
   ```

3. Hapus `searchOriginSchool` dari `RegistrationDataForm` dan query `schoolsOfOrigin`
   dari fungsi `render()`.

#### Keuntungan:
- ✅ **Zero HTTP request** saat user mengetik pencarian sekolah
- ✅ Pencarian instan di browser (filter JavaScript ~1ms untuk ~50 data)
- ✅ Menghilangkan satu computed query dari `render()`

---

## SOLUSI 2: Auto-Disable Field Saat Memilih Data Ukur Jarak ✅ DISETUJUI

### Kondisi Saat Ini
Saat panitia memilih data dari Ukur Jarak (`selectUkurJarakStudent`), data nama, NIK,
NISN, dan sekolah asal di-autofill. Tetapi field sekolah asal tetap bisa diedit dan
masih menjalankan pencarian Livewire secara aktif.

### Pertanyaan & Jawaban (Diskusi)

> **Q: Jika panitia tidak sengaja memilih Sekolah Asal dulu, baru memilih Jalur,
> kemudian memilih data Ukur Jarak — apakah otomatis mendisable dan mengganti?**
>
> **A: Ya, otomatis.** Alur kerjanya:
>
> 1. Panitia pilih Sekolah Asal dulu (misal "SDN 1 Sukamaju")
> 2. Panitia pilih Jalur Pendaftaran (misal "Zonasi")
> 3. Panitia klik "Ya, Sudah" → cari data ukur jarak → pilih satu data
> 4. Method `selectUkurJarakStudent()` **otomatis menimpa** sekolah asal:
>    ```php
>    $this->regForm->school_of_origin_id = $measurement->school_of_origin_id;
>    $this->regForm->searchOriginSchool = $measurement->schoolOfOrigin?->nama;
>    ```
> 5. `$distance_measurement_id` sekarang terisi → Blade langsung menampilkan mode
>    **readonly** (kotak hijau "Terisi otomatis dari Data Ukur Jarak")
>
> **Kesimpulan:** Sekolah yang sebelumnya dipilih manual akan ditimpa otomatis oleh
> data dari ukur jarak, dan field langsung berubah ke mode readonly. Tidak perlu
> aksi tambahan dari panitia.

### Solusi yang Ditawarkan
Jika data ukur jarak sudah dipilih (`$distance_measurement_id != null`), maka:

1. **Field Sekolah Asal otomatis disable** — tampilkan sebagai teks readonly (tidak
   perlu dropdown/pencarian lagi), karena data sekolah sudah diambil dari measurement.

2. **Field Nama, NIK, NISN di Step 2 otomatis readonly** — agar user tidak mengubah
   data yang sudah terverifikasi dari pengukuran jarak.

#### Implementasi di Blade (Step 1 - Sekolah Asal):
```blade
@if($distance_measurement_id && $regForm->school_of_origin_id)
    {{-- Mode Readonly: Data dari Ukur Jarak --}}
    <div class="w-full px-4 py-3 bg-emerald-50 border-2 border-emerald-200 rounded-xl">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-emerald-600" ...>✓</svg>
            </div>
            <div>
                <p class="text-sm font-black text-slate-800">{{ $regForm->searchOriginSchool }}</p>
                <p class="text-[9px] font-bold text-emerald-600 uppercase">
                    Terisi otomatis dari Data Ukur Jarak
                </p>
            </div>
        </div>
    </div>
@else
    {{-- Mode Normal: Pencarian/Dropdown Alpine.js (dari Solusi 1) --}}
    ...
@endif
```

#### Implementasi di Blade (Step 2 - Identitas):
```blade
<input type="text"
    wire:model="personalForm.nama_lengkap"
    {{ $distance_measurement_id ? 'readonly' : '' }}
    class="... {{ $distance_measurement_id ? 'bg-slate-100 cursor-not-allowed' : '' }}">

{{-- Idem untuk NIK dan NISN --}}
```

#### Keuntungan:
- ✅ Menghilangkan request pencarian sekolah yang tidak diperlukan
- ✅ UX lebih jelas: user tahu data sudah terisi dari sistem
- ✅ Mencegah human error (mengganti data yang sudah valid)
- ✅ Mengurangi jumlah interaksi Livewire secara signifikan
- ✅ Alur "pilih sekolah dulu → kemudian ukur jarak" tetap aman (auto-replace)

---

## SOLUSI 3: Cache AppSetting di mount() untuk Kalkulasi Skor ✅ DISETUJUI

### Kondisi Saat Ini
Setiap perubahan data akademik memicu `calculateTotalScore()` yang melakukan 2x query DB:
```php
AppSetting::where('key', 'bobot_rapot')->first()?->value
AppSetting::where('key', 'bobot_tka')->first()?->value
```

### Solusi yang Ditawarkan
Simpan bobot ke dalam properti komponen saat `mount()`:

```php
// Di FrontendRegistrationV3.php
public float $bobotRapot = 25;
public float $bobotTka = 75;

public function mount(): void
{
    // ... kode existing ...
    $this->bobotRapot = (float)(AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
    $this->bobotTka = (float)(AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);
}
```

Lalu ubah `AcademicDataForm::calculateTotalScore()` agar menerima parameter:
```php
public function calculateTotalScore(float $bobotRapot = 25, float $bobotTka = 75)
{
    // Tidak ada query DB lagi
    $skorPrestasi = array_reduce(...);
    $rapor = (float)($this->grade_data['rata_rata_rapor'] ?? 0) * ($bobotRapot / 100);
    $tka = $tkaAvg * ($bobotTka / 100);
    $this->grade_data['skor_akhir'] = round($rapor + $tka + $skorPrestasi, 2);
}
```

Panggilan di hook `updated()`:
```php
public function updated($property)
{
    if (str_contains($property, 'academicForm')) {
        $this->academicForm->calculateTotalScore($this->bobotRapot, $this->bobotTka);
    }
}
```

#### Keuntungan:
- ✅ Menghilangkan 2x query DB per interaksi input akademik
- ✅ Kalkulasi menjadi instan (pure math, tanpa I/O)

---

## SOLUSI 4: Pencarian Ukur Jarak Pakai Alpine.js (Panitia) + Case-Insensitive ✅ DISETUJUI

### Kondisi Saat Ini
```html
<!-- Panitia: tanpa debounce, setiap huruf langsung request HTTP -->
<input type="text" wire:model.live="search_ukur_jarak" ...>
```
```php
// Mandiri: cari berdasarkan kode registrasi, setelah 6 karakter
if (strlen($this->search_ukur_jarak) < 6) return [];
return DistanceMeasurement::where('registration_code', trim(strtoupper(...)))->take(1)->get();
```

### Keputusan
- Data ukur jarak maksimal ~500 record → cukup ringan untuk dimuat di client
- **Panitia:** Pakai pendekatan Alpine.js seperti Solusi 1 (client-side filter)
- **Mandiri:** Tetap pakai Livewire (cari setelah input 6 karakter pakai kode registrasi)
- **Semua pencarian case-insensitive** (huruf besar/kecil dianggap sama)

### Solusi Panitia: Alpine.js Client-Side

#### Cara Kerja:
1. Di `mount()`, muat semua data ukur jarak yang belum terpakai:
   ```php
   public $allMeasurements = [];

   public function mount(): void
   {
       // ... kode existing ...
       $this->allMeasurements = DistanceMeasurement::where('school_info_id', $this->school_info_id)
           ->where('is_used', false)
           ->select('id', 'nama_lengkap', 'nik', 'nisn', 'registration_code', 'jarak_meter')
           ->orderBy('nama_lengkap')
           ->get()
           ->toArray();
   }
   ```

2. Di Blade, gunakan Alpine.js untuk pencarian lokal (case-insensitive):
   ```html
   <div x-data="{
       open: false,
       search: '',
       measurements: @js($allMeasurements),
       get filtered() {
           if (this.search.length < 3) return [];
           const q = this.search.toLowerCase();
           return this.measurements.filter(m =>
               m.nama_lengkap.toLowerCase().includes(q) ||
               (m.nik && m.nik.includes(q)) ||
               (m.nisn && m.nisn.includes(q)) ||
               m.registration_code.toLowerCase().includes(q)
           ).slice(0, 10);
       }
   }">
       <input type="text" x-model="search" @focus="open = true"
              placeholder="Cari Nama, NIK, NISN, atau Kode..."
              class="...">
       <div x-show="open && search.length >= 3" class="...">
           <template x-for="m in filtered" :key="m.id">
               <button type="button"
                   @click="$wire.selectUkurJarakStudent(m.id); open = false"
                   class="...">
                   <span x-text="m.nama_lengkap"></span>
                   <span x-text="m.registration_code"></span>
                   <span x-text="'Jarak: ' + m.jarak_meter + 'm'"></span>
               </button>
           </template>
       </div>
   </div>
   ```

3. Hapus computed property `getUkurJarakStudentsProperty()` dan properti
   `$search_ukur_jarak` dari komponen Livewire (Panitia).

### Solusi Mandiri: Tetap Livewire + Case-Insensitive

Untuk Mandiri, mekanisme pencarian tetap menggunakan Livewire karena:
- User hanya mencari berdasarkan **Kode Registrasi** (6 karakter)
- Request hanya terjadi **1x** setelah 6 karakter diketik
- Sudah cukup efisien

Perubahan yang dilakukan:
1. Tambahkan debounce dan pastikan case-insensitive:
   ```html
   <input type="text" wire:model.live.debounce.500ms="search_ukur_jarak" ...>
   ```
2. Ubah query agar case-insensitive (untuk jaga-jaga):
   ```php
   // Di MandiriRegistrationV3.php
   public function getUkurJarakStudentsProperty()
   {
       if (strlen($this->search_ukur_jarak) < 6) return [];
       return DistanceMeasurement::where('school_info_id', $this->school_info_id)
           ->where('is_used', false)
           ->whereRaw('LOWER(registration_code) = ?', [strtolower(trim($this->search_ukur_jarak))])
           ->take(1)->get();
   }
   ```

#### Keuntungan:
- ✅ **Panitia:** Zero HTTP request saat mencari data ukur jarak
- ✅ **Mandiri:** Tetap efisien (1 request setelah 6 karakter)
- ✅ Case-insensitive: user tidak perlu bingung soal huruf besar/kecil
- ✅ ~500 record = payload ~25KB (sangat ringan untuk Alpine.js)

---

## SOLUSI 5: Pindahkan Data Statis dari render() ke mount() ✅ DISETUJUI

### Kondisi Saat Ini
Setiap kali `render()` dipanggil (setiap interaksi Livewire), query berikut diulang:
```php
$admissionPaths = AdmissionPath::where('school_info_id', $this->school_info_id)->get();
$schedule = PpdbSchedule::where('academic_year_id', ...)->first();
```

### Solusi yang Ditawarkan
Data ini **tidak berubah** selama sesi pengisian form. Pindahkan ke `mount()`:

```php
public $admissionPaths = [];
public $registrationDates = [];
public $schedule = null;

public function mount(): void
{
    // ... kode existing ...

    $this->admissionPaths = AdmissionPath::where('school_info_id', $this->school_info_id)
        ->get()->toArray();

    $schedule = PpdbSchedule::where('academic_year_id', $this->academic_year_id)->first();
    $this->schedule = $schedule;

    if ($schedule) {
        foreach (['tgl_pendaftaran_1', 'tgl_pendaftaran_2', 'tgl_pendaftaran_3', 'tgl_pendaftaran_4'] as $field) {
            if ($schedule->$field) {
                $this->registrationDates[$schedule->$field->format('Y-m-d')]
                    = $schedule->$field->locale('id')->isoFormat('dddd, D MMMM YYYY');
            }
        }
    }
}

public function render()
{
    // Hanya pass data yang sudah ada di properti
    return view('livewire.frontend-registration-v3', [
        'isBlocked' => auth()->check() && auth()->user()->hasAnyRole(['panitia', 'input_peserta'])
            && !get_setting('enable_pendaftaran_panitia', true),
    ]);
}
```

#### Keuntungan:
- ✅ Menghilangkan 2-3x query DB dari setiap siklus render
- ✅ `render()` menjadi sangat ringan

---

## Ringkasan Dampak Per Solusi

| # | Solusi | Effort | Dampak Performa | Keterangan |
|---|--------|--------|-----------------|------------|
| 1 | Dropdown Sekolah → Alpine.js | Sedang | ⭐⭐⭐⭐⭐ | ~50 record, zero request |
| 2 | Auto-disable field (Ukur Jarak) | Rendah | ⭐⭐⭐⭐ | Auto-replace + readonly |
| 3 | Cache AppSetting di mount() | Rendah | ⭐⭐⭐ | 2 query/interaksi terhapus |
| 4 | Ukur Jarak → Alpine.js (Panitia) | Sedang | ⭐⭐⭐⭐⭐ | ~500 record, case-insensitive |
| 5 | Data statis pindah ke mount() | Sedang | ⭐⭐⭐⭐ | 2-3 query/render terhapus |

## Rekomendasi Urutan Implementasi

1. **Solusi 3** (Cache Settings) → Perubahan paling kecil, dampak langsung
2. **Solusi 5** (Data statis ke mount) → Refactoring ringan, render lebih cepat
3. **Solusi 2** (Auto-disable field) → UX improvement + performa
4. **Solusi 1** (Dropdown Sekolah → Alpine.js) → Menghapus pencarian Livewire
5. **Solusi 4** (Ukur Jarak → Alpine.js Panitia + debounce Mandiri) → Finalisasi

> **Catatan:** Semua solusi ini bisa diterapkan secara bertahap tanpa harus
> mengubah arsitektur wizard secara keseluruhan. Solusi berlaku untuk kedua
> komponen: `FrontendRegistrationV3` (Panitia) dan `MandiriRegistrationV3` (Mandiri).
