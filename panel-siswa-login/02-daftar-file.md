# 02 — Daftar File yang Dibuat & Dimodifikasi

## File Baru (Dibuat)

### Controller
| File | Keterangan |
|---|---|
| `app/Http/Controllers/StudentAuthController.php` | Controller utama untuk alur OAuth Google: redirect, callback, dan logout siswa |

### Livewire Component
| File | Keterangan |
|---|---|
| `app/Livewire/StudentDashboard.php` | Komponen Livewire untuk Dashboard Siswa (4 menu interaktif) |
| `resources/views/livewire/student-dashboard.blade.php` | Tampilan (View) komponen Dashboard Siswa |

### Views / Blade
| File | Keterangan |
|---|---|
| `resources/views/login-siswa.blade.php` | Halaman login portal siswa dengan tombol "Masuk dengan Google" |
| `resources/views/student-dashboard-page.blade.php` | Wrapper halaman Dashboard Siswa (memanggil header + Livewire) |
| `resources/views/pendaftaran-siswa.blade.php` | Halaman form pendaftaran mandiri siswa (clone dari v3, pakai header siswa) |
| `resources/views/student/partials/header.blade.php` | Header khusus Portal Siswa (gradien biru seragam dengan header panitia) |

### Database Migration
| File | Keterangan |
|---|---|
| `database/migrations/2026_05_04_020910_add_google_auth_to_students_table.php` | Menambahkan kolom `google_id`, `avatar`, `remember_token` ke tabel `students` |

---

## File yang Dimodifikasi

### Model
| File | Perubahan |
|---|---|
| `app/Models/Student.php` | Diubah extend dari `Model` ke `Authenticatable`, ditambah trait `Notifiable` dan import `SoftDeletes` |

### Config
| File | Perubahan |
|---|---|
| `config/auth.php` | Ditambah guard `student` dan provider `students` yang terpisah dari Panitia |
| `config/services.php` | Ditambah konfigurasi `google` (client_id, client_secret, redirect) |

### Routes
| File | Perubahan |
|---|---|
| `routes/web.php` | Ditambah route: `/login-siswa`, `/auth/google`, `/auth/google/callback`, `/logout-siswa`, `/dashboard-siswa`, `/pendaftaran-siswa`. Route `/pendaftaran` dikembalikan ke dalam middleware panitia. |

### Environment
| File | Perubahan |
|---|---|
| `.env` | Ditambah `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URL`. `APP_URL` diubah ke `http://localhost:8000` |

### Livewire Component (Modifikasi)
| File | Perubahan |
|---|---|
| `app/Livewire/FrontendRegistrationV3.php` | Ditambah auto-fill Nama & Email dari sesi Google di `mount()`. Saat `save()`, menyimpan `google_id` & `avatar`, lalu auto-login siswa & redirect ke dashboard. |

### Composer
| File | Perubahan |
|---|---|
| `composer.json` & `composer.lock` | Ditambah dependency `laravel/socialite` |
