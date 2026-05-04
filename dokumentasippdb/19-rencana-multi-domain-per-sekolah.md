# Rencana Pengembangan: Multi-Domain Per Sekolah

> **Tanggal Perencanaan:** 30 April 2026  
> **Nomor Dokumen:** 19  
> **Status:** 📋 Rencana (Belum Diimplementasi)

---

## 1. Latar Belakang & Tujuan

Sistem SPMB saat ini berjalan dalam satu domain dan menampilkan data **semua sekolah** di halaman publik. Rencana pengembangan ini bertujuan agar **setiap sekolah memiliki domain/subdomain sendiri**, sehingga:

- Dashboard publik (Beranda, Informasi, Kuota, Peringkat, Statistik) otomatis hanya menampilkan data **sekolah tersebut**.
- Admin panel tetap terpusat (satu panel, multi-sekolah).
- Tetap ada opsi halaman gabungan semua sekolah di domain utama.

---

## 2. Pendekatan: Custom Domain Mapping

**Dipilih:** Custom Domain Mapping  
**Alasan:** Setiap sekolah memiliki domain berbeda-beda yang dikelola secara manual oleh admin infra. Contoh:

| Sekolah | Domain |
|---------|--------|
| SMP Negeri 3 Kedungreja | `spmb.smpn3kedungreja.sch.id` |
| SMP Negeri 1 Kedungreja | `ppdb.smpn1kedungreja.sch.id` |
| Domain Utama (Semua Sekolah) | `spmb.cilacap.id` |

---

## 3. Perubahan Database

### 3.1 Migrasi Tabel `school_infos`

Tambah 2 kolom baru:

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `slug` | `string`, unique, nullable | Slug unik untuk URL path-based (development). Contoh: `smpn3kedungreja` |
| `domain` | `string`, unique, nullable | Domain lengkap yang dipetakan. Contoh: `spmb.smpn3kedungreja.sch.id` |

```php
Schema::table('school_infos', function (Blueprint $table) {
    $table->string('slug')->unique()->nullable()->after('nama_sekolah');
    $table->string('domain')->unique()->nullable()->after('slug');
});
```

### 3.2 Update Model `SchoolInfo`

Tambahkan `slug` dan `domain` ke `$fillable`.

---

## 4. Middleware: `ResolveSchoolDomain`

Middleware ini mendeteksi sekolah aktif berdasarkan domain request:

### Alur Logika:
```
Request masuk (domain: spmb.smpn3kedungreja.sch.id)
    ↓
Cek tabel school_infos WHERE domain = request->getHost()
    ↓
Ditemukan → Set $currentSchool ke session/request
    ↓
Tidak ditemukan → Tampilkan mode "Semua Sekolah" (global)
```

### Pseudocode:
```php
class ResolveSchoolDomain
{
    public function handle($request, Closure $next)
    {
        $host = $request->getHost();
        $school = SchoolInfo::where('domain', $host)->first();

        // Fallback: cek path-based (/s/{slug}) untuk development
        if (!$school && $request->route('schoolSlug')) {
            $school = SchoolInfo::where('slug', $request->route('schoolSlug'))->first();
        }

        // Set ke request (view bisa akses via $currentSchool)
        app()->instance('currentSchool', $school);
        view()->share('currentSchool', $school);

        return $next($request);
    }
}
```

---

## 5. Perubahan Route

### 5.1 Mode Domain (Production)

Semua route publik tetap sama (`/`, `/informasi`, `/kuota-pendaftaran`, `/peringkat`, `/statistik`), tetapi data difilter berdasarkan `$currentSchool` yang dideteksi middleware.

### 5.2 Mode Path-Based (Development)

Tambahkan route group dengan prefix `/s/{schoolSlug}` untuk testing lokal:

```
http://localhost:8000/s/smpn3kedungreja          → Beranda SMPN 3
http://localhost:8000/s/smpn3kedungreja/peringkat → Peringkat SMPN 3
http://localhost:8000/                            → Semua Sekolah (Global)
```

### 5.3 Admin Setting

Di `SchoolInfoResource` (form edit), admin bisa mengisi:
- **Slug:** `smpn3kedungreja` (otomatis generate dari nama sekolah)
- **Domain:** `spmb.smpn3kedungreja.sch.id` (input manual)

---

## 6. Perubahan View

### 6.1 Logika Conditional di Semua View

Setiap view publik akan mengecek `$currentSchool`:

```blade
@if($currentSchool)
    {{-- Mode per-sekolah: langsung tampilkan data sekolah ini --}}
    Data: {{ $currentSchool->nama_sekolah }}
@else
    {{-- Mode global: tampilkan filter/dropdown sekolah --}}
    <select>Pilih Sekolah...</select>
@endif
```

### 6.2 Halaman yang Terpengaruh

| Halaman | Mode Global (tanpa domain) | Mode Per-Sekolah (domain aktif) |
|---------|---------------------------|-------------------------------|
| **Beranda** | Menampilkan nama dari `site_name` | Menampilkan nama + info sekolah spesifik |
| **Informasi** | Sama untuk semua | Bisa dikustomisasi per sekolah (future) |
| **Kuota** | Tabel semua sekolah | Hanya kuota sekolah ini |
| **Peringkat** | Dropdown pilih sekolah | Langsung tampil semua jalur |
| **Statistik** | Total semua sekolah | Hanya statistik sekolah ini |

---

## 7. Konfigurasi Admin

### 7.1 Update `SchoolInfoResource` Form

Tambahkan section "Domain & Akses":

```php
Forms\Components\Grid::make(2)->schema([
    Forms\Components\TextInput::make('slug')
        ->label('Slug URL')
        ->unique(ignoreRecord: true)
        ->helperText('Untuk akses: /s/slug-sekolah'),
    Forms\Components\TextInput::make('domain')
        ->label('Domain Publik')
        ->unique(ignoreRecord: true)
        ->helperText('Contoh: spmb.smpn3kedungreja.sch.id'),
]),
```

### 7.2 Pengaturan Global (di PengaturanAplikasi)

Tambah setting:
- `mode_tampilan_publik`: `global` | `per_sekolah` (apakah domain utama menampilkan semua atau redirect)
- `domain_utama`: Domain utama untuk halaman gabungan. Contoh: `spmb.cilacap.id`

---

## 8. Fitur Lanjutan (Next Phase)

Berikut fitur yang **belum dikerjakan sekarang** tapi sudah direncanakan:

| Fitur | Keterangan | Prioritas |
|-------|------------|-----------|
| Logo per sekolah | Field `logo` di `school_infos`, tampil di header dashboard | 🟡 Sedang |
| Warna tema per sekolah | Field `primary_color`, `secondary_color` di `school_infos` | 🟡 Sedang |
| Konten informasi per sekolah | Tabel `school_settings` (key-value per sekolah) | 🟢 Rendah |
| SSL per domain | Konfigurasi Nginx + Let's Encrypt wildcard | 🔴 Infra |

---

## 9. Konfigurasi Server (Nginx)

Untuk production, setiap domain perlu diarahkan ke server yang sama. Contoh konfigurasi Nginx:

```nginx
# Domain per sekolah
server {
    listen 80;
    server_name spmb.smpn3kedungreja.sch.id ppdb.smpn1kedungreja.sch.id spmb.cilacap.id;

    root /var/www/ppdb-app/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

> **Catatan:** Semua domain diarahkan ke satu server dan satu aplikasi Laravel. Middleware yang menentukan sekolah mana yang aktif berdasarkan `$request->getHost()`.

---

## 10. Urutan Implementasi

| Tahap | Pekerjaan | Estimasi |
|-------|-----------|----------|
| **1** | Migrasi database (slug, domain) + Update model | 15 menit |
| **2** | Buat Middleware `ResolveSchoolDomain` | 30 menit |
| **3** | Update `SchoolInfoResource` (tambah field slug & domain) | 15 menit |
| **4** | Update semua route publik (inject `$currentSchool`) | 45 menit |
| **5** | Update semua view publik (conditional per-sekolah/global) | 60 menit |
| **6** | Tambah route group `/s/{slug}` untuk development | 20 menit |
| **7** | Testing & debugging | 30 menit |
| **Total** | | **~3.5 jam** |

---

## 11. Testing Development

Untuk testing tanpa konfigurasi DNS, bisa pakai dua cara:

### Cara 1: Path-based (Paling Mudah)
```
http://localhost:8000/s/smpn3kedungreja
http://localhost:8000/s/smpn1kedungreja
```

### Cara 2: Edit `/etc/hosts` (Simulasi Domain)
```
# /etc/hosts
127.0.0.1   spmb.smpn3kedungreja.sch.id
127.0.0.1   ppdb.smpn1kedungreja.sch.id
127.0.0.1   spmb.cilacap.id
```
Lalu akses: `http://spmb.smpn3kedungreja.sch.id:8000`
