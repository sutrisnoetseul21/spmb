# Rencana Pengembangan Seleksi & Rekap Pendaftaran

Dokumen ini berisi rencana pengembangan fitur PPDB untuk tahap selanjutnya, khususnya mengenai sistem perangkingan dan rekapitulasi data pendaftar.

## 1. Kriteria Perangkingan per Jalur SPMB

Saat ini, semua jalur pendaftaran memiliki struktur data yang sama. Namun, untuk proses seleksi, masing-masing jalur membutuhkan kriteria perangkingan yang berbeda. 

**Kebutuhan:**
- Menambahkan opsi pada form master "Jalur SPMB" (Tabel `admission_paths`) untuk menentukan **Dasar Seleksi (Patokan Urutan)**.
- **Pilihan Dasar Seleksi:**
    1.  **Total Nilai**: Perangkingan didasarkan pada poin Total Nilai (dari tertinggi ke terendah). Biasanya digunakan untuk Jalur **Prestasi**.
    2.  **Jarak ke Sekolah**: Perangkingan didasarkan pada jarak domisili ke sekolah (dari terdekat ke terjauh). Biasanya digunakan untuk Jalur **Zonasi**, **Afirmasi**, dan **Perpindahan Tugas Orang Tua (PTO)**.

**Rencana Teknis (Database & UI):**
- Menambahkan kolom `dasar_seleksi` (Enum/String: 'nilai', 'jarak') pada tabel `admission_paths`.
- Memperbarui halaman `Create/Edit Admission Path` di Filament untuk memasukkan opsi ini.

## 2. Menu Pemantauan / Rekap Pendaftaran Otomatis

Aplikasi membutuhkan tampilan khusus untuk memantau peringkat siswa yang mendaftar secara *real-time* sesuai dengan kuota dan dasar seleksi masing-masing jalur.

**Kebutuhan:**
- Membuat menu baru (misal: "Rekap Seleksi" atau "Live Ranking") di Admin Panel.
- Menu ini akan menampilkan tabel pendaftar yang sudah dikelompokkan/difilter berdasarkan Jalur SPMB.
- **Sistem Pengurutan Otomatis**:
    - Jika melihat Jalur Prestasi -> Data otomatis diurutkan berdasarkan **Total Nilai** menurun (Descending).
    - Jika melihat Jalur Zonasi -> Data otomatis diurutkan berdasarkan **Jarak** menaik (Ascending).
- **Indikator Kuota**: Menampilkan batas kuota (garis batas/warna berbeda) untuk melihat siapa yang masuk "Zona Aman" (Diterima) dan siapa yang tergeser (Cadangan/Tidak Diterima).
- **Dinamis**: Jika ada panitia yang mengubah jalur pendaftar (misal: pendaftar A dipindah dari Prestasi ke Zonasi karena tidak lolos), maka tampilan rekap di kedua jalur akan langsung menyesuaikan urutannya secara otomatis.

**Rencana Teknis (Filament & Logic):**
- Membuat `Resource` atau `Page` kustom di Filament untuk "Rekap Seleksi".
- Menggunakan Eloquent query lanjutan untuk melakukan pengurutan yang berbeda tergantung parameter jalur yang sedang dilihat.
- (Opsional) Mengklasifikasi status sekunder secara otomatis berdasarkan posisi peringkat vs daya tampung (kuota) jalur tersebut.

---

## 3. Status Implementasi (✅ SELESAI)

Fitur perangkingan dan rekap pendaftaran telah berhasil dikembangkan dengan spesifikasi berikut:

### A. Kriteria Perangkingan
- **Tabel & Model:** Kolom `dasar_seleksi` (`enum: 'nilai', 'jarak'`) telah ditambahkan pada tabel `admission_paths`.
- **Dinamika Query:** 
  - Jika **Prestasi/Nilai**: Sistem akan otomatis melakukan `LEFT JOIN` ke tabel `student_grades` dan mengurutkan berdasarkan `skor_akhir` tertinggi (DESC).
  - Jika **Zonasi/Jarak**: Sistem akan mengurutkan berdasarkan `jarak_sekolah_meter` terdekat (ASC).
- **Penanganan NULL:** Pengaturan query MySQL yang menggunakan instruksi `IS NULL ASC` untuk memastikan data yang belum lengkap (N/A) selalu berada di urutan paling bawah. 

### B. Live Ranking (Admin Panel)
- **Halaman Kustom:** Telah dibangun menu **Live Ranking PPDB** di dalam *Manajemen Pendaftaran* menggunakan fitur `Filament Page` dan `HasTable`.
- **Filter Estetik (Minimalis):** 
  - Menggunakan dropdown pilihan "Semua Jalur" yang ditempatkan **sejajar mendatar dengan kotak pencarian (search bar)**.
  - Memanfaatkan *Render Hook* `tables::toolbar.search.before` untuk tata letak yang profesional tanpa menghilangkan fungsi *native state filter* Filament.
- **Indikator Kuota:** 
  - Kolom **Indikator Kuota** akan memeriksa ID siswa pendaftar ke dalam *cache* batas penerimaan kuota. 
  - Siswa dalam batas mendapatkan badge **"Aman"** (Hijau), sedangkan yang terlempar mendapat status **"Tergeser"** (Merah).
- **Kolom Adaptif:** 
  - Jika admin memfilter jalur dengan dasar "Prestasi", tabel hanya akan menampilkan kolom **Total Skor Prestasi**.
  - Jika memfilter jalur "Zonasi", yang muncul hanya **Jarak ke Sekolah**.
- **Reaktivitas:** Tabel akan otomatis me-*reset* cache dan *query* secara live tanpa perlu me-reload halaman ketika jalur diubah.
