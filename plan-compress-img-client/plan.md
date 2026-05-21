# Rancangan Teknis Matang: Client-Side Image Compression di Browser (PPDB SPMB)

Dokumen ini berisi panduan, rancangan arsitektur, dan referensi kode lengkap mengenai cara mengimplementasikan **Client-Side Compression** (kompresi gambar langsung di browser siswa/panitia) sebelum file diunggah ke server Laravel menggunakan Livewire v3 dan Alpine.js.

---

## 1. Konsep & Alur Kerja Terintegrasi

Metode ini mencegat pemuatan gambar berukuran besar (misal **5MB - 10MB** dari jepretan kamera HP pendaftar) di tingkat browser. Gambar tersebut dikompresi di sisi klien menjadi sekitar **150KB - 250KB** dalam milidetik menggunakan HTML5 Canvas. Hanya file hasil kompresi yang sangat ringan inilah yang dikirim via jaringan internet ke server.

```mermaid
graph TD
    A[Siswa/Panitia Pilih File] --> B{Apakah File Gambar?}
    B -- Tidak (PDF/Lainnya) --> C[Skip Kompresi: Upload File Asli]
    B -- Ya (JPG/PNG/WebP) --> D[Baca File via FileReader]
    D --> E[Muat ke Objek Image JS]
    E --> F[Hitung Proporsi Baru max 1200px]
    F --> G[Gambar Ulang ke Canvas HTML5]
    G --> H[Ekspor Canvas ke Blob JPEG Kualitas 75%]
    H --> I[Bungkus Blob ke Objek File Baru .jpg]
    I --> J[Picu API Livewire JS @this.upload]
    C --> J
    J --> K[Simpan di Server Laravel]
```

---

## 2. Pustaka Javascript Mandiri: `image-compressor.js`

Kita membagi sistem menjadi dua bagian independen untuk menjamin prinsip **DRY (Don't Repeat Yourself)**:
1. **Fungsi Core Kompresi** (`compressImageClient`) - murni menangani kompresi berkas gambar menggunakan Canvas.
2. **Komponen Pembungkus Alpine.js** (`clientUploader`) - mengelola daur hidup input berkas, visual feedback, dan pemanggilan API Livewire.

Buat file baru di `/home/projek/ppdb-app-one-school/resources/js/image-compressor.js`:

```javascript
/**
 * Kompresi gambar di sisi klien menggunakan HTML5 Canvas.
 * 
 * @param {File} file - Berkas gambar asli dari input file.
 * @param {Object} options - Pengaturan tambahan (maxWidth, quality, dll).
 * @returns {Promise<File>} - Mengembalikan Promise yang menghasilkan objek File baru terkompresi.
 */
window.compressImageClient = function(file, options = {}) {
    return new Promise((resolve, reject) => {
        const maxWidth = options.maxWidth || 1200;
        const maxHeight = options.maxHeight || 1200;
        const quality = options.quality || 0.75;
        const onProgress = options.onProgress || (() => {});

        // Mulai progress kompresi
        onProgress(10); 

        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onerror = error => reject(error);
        reader.onload = (event) => {
            onProgress(30);

            const img = new Image();
            img.src = event.target.result;
            img.onerror = error => reject(error);
            img.onload = () => {
                onProgress(50);

                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');

                let width = img.width;
                let height = img.height;

                // Hitung dimensi baru secara proporsional (preserve aspect ratio)
                if (width > height) {
                    if (width > maxWidth) {
                        height = Math.round((height * maxWidth) / width);
                        width = maxWidth;
                    }
                } else {
                    if (height > maxHeight) {
                        width = Math.round((width * maxHeight) / height);
                        height = maxHeight;
                    }
                }

                canvas.width = width;
                canvas.height = height;

                // Gambar ulang foto ke canvas dengan dimensi baru
                ctx.drawImage(img, 0, 0, width, height);
                onProgress(80);

                // Ekspor ke blob dengan format JPEG kualitas 75%
                canvas.toBlob((blob) => {
                    if (!blob) {
                        reject(new Error('Gagal mengekspor gambar ke canvas blob.'));
                        return;
                    }

                    // Buat objek File baru dari blob dengan ekstensi .jpg
                    const cleanName = file.name.replace(/\.[^/.]+$/, "") + ".jpg";
                    const compressedFile = new File([blob], cleanName, {
                        type: 'image/jpeg',
                        lastModified: Date.now()
                    });

                    onProgress(100);
                    resolve(compressedFile);
                }, 'image/jpeg', quality);
            };
        };
    });
};

/**
 * Komponen Alpine.js untuk membungkus input berkas dan berintegrasi dengan Livewire.
 */
window.clientUploader = function(config) {
    return {
        model: config.model,
        isCompressing: false,
        compressionProgress: 0,
        isUploading: false,
        uploadProgress: 0,
        errorMsg: '',

        async handleFileChange(event) {
            const file = event.target.files[0];
            if (!file) return;

            this.isCompressing = false;
            this.isUploading = false;
            this.errorMsg = '';
            this.compressionProgress = 0;
            this.uploadProgress = 0;

            // Jika berkas adalah gambar, jalankan kompresi klien
            if (file.type.startsWith('image/')) {
                this.isCompressing = true;
                try {
                    const compressedFile = await compressImageClient(file, {
                        maxWidth: config.maxWidth || 1200,
                        maxHeight: config.maxHeight || 1200,
                        quality: config.quality || 0.75,
                        onProgress: (progress) => {
                            this.compressionProgress = progress;
                        }
                    });
                    this.isCompressing = false;
                    this.startUpload(compressedFile);
                } catch (err) {
                    console.error('Kompresi gagal, fallback mengunggah file asli:', err);
                    this.isCompressing = false;
                    this.startUpload(file); // Fallback aman
                }
            } else {
                // Untuk file non-gambar (seperti PDF), langsung unggah berkas asli
                this.startUpload(file);
            }
        },

        startUpload(fileToUpload) {
            this.isUploading = true;
            this.uploadProgress = 0;

            if (!this.$wire) {
                console.error('Konteks Livewire $wire tidak ditemukan.');
                this.isUploading = false;
                this.errorMsg = 'Koneksi komponen gagal.';
                return;
            }

            // Memanggil Livewire JS Upload API secara programatis
            this.$wire.upload(
                this.model,
                fileToUpload,
                (uploadedUrl) => {
                    this.isUploading = false;
                    this.uploadProgress = 0;
                    console.log('Unggah sukses:', uploadedUrl);
                },
                (error) => {
                    this.isUploading = false;
                    this.errorMsg = error || 'Gagal mengunggah berkas.';
                    console.error('Unggah gagal:', error);
                },
                (progressEvent) => {
                    this.uploadProgress = progressEvent.detail.progress;
                }
            );
        }
    };
};
```

---

## 3. Integrasi ke Setup Aset Laravel Vite

Untuk mendaftarkan library ini secara global, kita masukkan ke dalam bundle `app.js` utama.

Edit file `resources/js/app.js`:
```javascript
import './bootstrap';
import './image-compressor'; // Tambahkan impor ini di bagian paling atas/bawah file
```

Setelah itu, jalankan perintah kompilasi produksi agar file JS terdistribusi secara optimal:
```bash
npm run build
```

---

## 4. Penerapan di Form Blade (Livewire)

Kita menerapkan markup pembungkus Alpine.js ini ke seluruh input file di kedua modul pendaftaran (`/pendaftaran` dan `/pendaftaran-siswa`).

### A. Pola Input File Tunggal (Contoh: `berkas_rapor`, `berkas_tka`, `temp_bukti_jarak`)

Markup asli sebelum modifikasi:
```html
<input type="file" wire:model="berkas_rapor" class="...">
```

Markup matang sesudah modifikasi (menggunakan pembungkus Alpine.js):
```html
<div x-data="clientUploader({ model: 'berkas_rapor' })">
    <!-- Hapus wire:model agar tidak terjadi upload ganda otomatis. Gunakan @change -->
    <input type="file" 
           @change="handleFileChange($event)" 
           class="...">

    <!-- Indikator Kompresi Premium (Visual micro-interaction) -->
    <div x-show="isCompressing" class="mt-2 text-[10px] font-bold text-amber-500 flex items-center gap-1.5" x-cloak>
        <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
        </svg>
        Mengompresi gambar (<span x-text="compressionProgress"></span>%)...
    </div>

    <!-- Progress Bar Upload Premium -->
    <div x-show="isUploading" class="mt-2 animate-in fade-in" x-cloak>
        <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
            <div class="bg-blue-600 h-1.5 rounded-full transition-all duration-300" :style="`width: ${uploadProgress}%`"></div>
        </div>
        <p class="text-[9px] font-bold text-blue-500 mt-1 flex items-center gap-1">
            Mengunggah... <span x-text="uploadProgress"></span>%
        </p>
    </div>

    <!-- Pesan Kesalahan Upload -->
    <div x-show="errorMsg" class="mt-1 text-[10px] font-bold text-rose-500" x-cloak>
        <span x-text="errorMsg"></span>
    </div>
</div>
```

---

### B. Pola Input File Dinamis / Array Iteratif

Pada input dokumen pendukung (`uploadedFiles`) dan piagam prestasi (`file_piagam`), model Livewire bertindak sebagai array dinamis terindeks. Kita dapat langsung mengoper indeks tersebut ke konfigurasi model Alpine.

#### 1. Contoh pada Berkas Dokumen Pendukung (`uploadedFiles.{{ $index }}`):
Di dalam loop `@foreach($docForm->documents_data as $index => $doc)` pada berkas `step7.blade.php`:

```html
<div x-data="clientUploader({ model: 'uploadedFiles.{{ $index }}' })">
    <input type="file" 
           @change="handleFileChange($event)" 
           id="upload_doc_{{ $index }}"
           accept="{{ $isImageOnly ? '.jpg,.jpeg,.png,.webp' : '.jpg,.jpeg,.png,.pdf' }}"
           class="...">

    <!-- Status Kompresi -->
    <div x-show="isCompressing" class="mt-2 text-[10px] font-bold text-amber-500 flex items-center gap-1.5" x-cloak>
        <svg class="animate-spin w-3 h-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
        Mengompresi gambar (<span x-text="compressionProgress"></span>%)...
    </div>

    <!-- Status Upload -->
    <div x-show="isUploading" class="mt-2" x-cloak>
        <div class="w-full bg-slate-100 rounded-full h-1 h-1.5 overflow-hidden">
            <div class="bg-blue-600 h-1.5 rounded-full transition-all duration-300" :style="`width: ${uploadProgress}%`"></div>
        </div>
        <p class="text-[9px] font-bold text-blue-500 mt-1">Mengunggah... <span x-text="uploadProgress"></span>%</p>
    </div>

    <!-- Pesan Kesalahan -->
    <div x-show="errorMsg" class="mt-1 text-[10px] font-bold text-rose-500" x-cloak>
        <span x-text="errorMsg"></span>
    </div>
</div>
```

#### 2. Contoh pada Piagam Prestasi (`academicForm.achievements_data.{{ $index }}.file_piagam`):
Di dalam loop prestasi pada berkas `step1.blade.php` atau `step6.blade.php`:

```html
<div x-data="clientUploader({ model: 'academicForm.achievements_data.{{ $index }}.file_piagam' })">
    <input type="file" 
           @change="handleFileChange($event)" 
           class="...">

    <!-- Status Kompresi & Upload -->
    <div x-show="isCompressing" class="mt-2 text-[10px] font-bold text-amber-500 flex items-center gap-1.5" x-cloak>
        <svg class="animate-spin w-3 h-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
        Mengompresi (<span x-text="compressionProgress"></span>%)...
    </div>
    <div x-show="isUploading" class="mt-2" x-cloak>
        <div class="w-full bg-slate-100 rounded-full h-1 h-1.5 overflow-hidden">
            <div class="bg-blue-600 h-1.5 rounded-full transition-all duration-300" :style="`width: ${uploadProgress}%`"></div>
        </div>
        <p class="text-[9px] font-bold text-blue-500 mt-1">Mengunggah... <span x-text="uploadProgress"></span>%</p>
    </div>
    <div x-show="errorMsg" class="mt-1 text-[10px] font-bold text-rose-500" x-cloak>
        <span x-text="errorMsg"></span>
    </div>
</div>
```

---

## 5. Keuntungan & Dampak pada Sistem

1. **Beban CPU Server Turun Secara Masif**: Backend Laravel tidak perlu lagi memproses manipulasi library GD / Intervention Image yang memakan daya komputasi tinggi pada CPU untuk setiap berkas gambar berukuran besar.
2. **Koneksi Jaringan Super Ringan**: Kecepatan unggah data dari HP pendaftar akan meningkat drastis hingga **50x lipat lebih cepat** karena ukuran file yang dikirim sudah terpangkas signifikan di tingkat peramban (browser) pendaftar.
3. **Penyimpanan Teroptimasi Sejak Awal**: Tidak ada penumpukan berkas temporary berukuran besar di folder `/tmp` server Anda.
4. **Indikator Progresif**: Memberikan responsivitas instan kepada pendaftar dengan presentasi visual kemajuan pemrosesan yang mulus dan modern.
