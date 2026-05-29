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

        // Lebih efisien menggunakan object URL untuk menghindari boros RAM dari base64
        onProgress(30);
        const objectUrl = URL.createObjectURL(file);
        const img = new Image();
        img.src = objectUrl;
        img.onerror = error => reject(error);
        img.onload = () => {
            URL.revokeObjectURL(objectUrl); // Bersihkan memory URL
            onProgress(50);

                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');

                let width = img.width;
                let height = img.height;

                const ratio = Math.min(maxWidth / width, maxHeight / height, 1);
                width = Math.round(width * ratio);
                height = Math.round(height * ratio);

                canvas.width = width;
                canvas.height = height;

                // Isi background putih dulu sebelum drawImage agar PNG transparan tidak hitam pekat
                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(0, 0, width, height);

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
        isHovered: false,

        handlePaste(event) {
            const items = event.clipboardData?.items;
            if (!items) return;

            for (let i = 0; i < items.length; i++) {
                if (items[i].type.indexOf('image') !== -1) {
                    const blob = items[i].getAsFile();
                    const file = new File([blob], 'screenshot_' + new Date().getTime() + '.png', { type: blob.type });
                    
                    // Buat event buatan untuk diteruskan ke handleFileChange
                    const fakeEvent = {
                        target: {
                            files: [file],
                            value: ''
                        }
                    };
                    this.handleFileChange(fakeEvent);
                    return; // Hanya ambil 1 gambar pertama
                }
            }
        },

        async handleFileChange(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Batas ukuran berbeda berdasarkan konteks
            // Mandiri: 7MB, Panitia: tidak dibatasi di JS
            const MAX_SIZE_MB = config.maxSizeMb || null;

            if (MAX_SIZE_MB && file.size > MAX_SIZE_MB * 1024 * 1024) {
                this.errorMsg = `Ukuran file maksimal ${MAX_SIZE_MB}MB. File Anda: ${(file.size / 1024 / 1024).toFixed(1)}MB`;
                event.target.value = ''; // reset input
                return;
            }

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
                    
                    // Cetak log hasil kompresi di Console Browser
                    console.log(`%c[Client-Side Compression Success]`, 'color: #10B981; font-weight: bold; font-size: 11px; background: #ECFDF5; padding: 2px 6px; border-radius: 4px;');
                    console.log(`- Nama Berkas: ${file.name} -> ${compressedFile.name}`);
                    console.log(`- Ukuran Asli : ${(file.size / 1024 / 1024).toFixed(2)} MB (${(file.size / 1024).toFixed(1)} KB)`);
                    console.log(`- Hasil Kompresi : ${(compressedFile.size / 1024 / 1024).toFixed(2)} MB (${(compressedFile.size / 1024).toFixed(1)} KB)`);
                    console.log(`- Hemat Bandwidth : %c${((1 - compressedFile.size / file.size) * 100).toFixed(1)}% lebih ringan`, 'color: #059669; font-weight: bold;');

                    this.isCompressing = false;
                    this.startUpload(compressedFile);
                } catch (err) {
                    console.error('Kompresi gagal, fallback mengunggah file asli:', err);
                    this.isCompressing = false;
                    this.startUpload(file); // Fallback aman
                }
            } else {
                // Untuk file non-gambar (seperti PDF), langsung unggah berkas asli
                this.compressionProgress = 0;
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
