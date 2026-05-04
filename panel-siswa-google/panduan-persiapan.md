# Panduan Persiapan Infrastruktur Google Login (Siswa Only)

Dokumen ini berisi langkah-langkah teknis untuk menyiapkan infrastruktur login Google menggunakan model `Student` secara terpisah dari Admin.

## 1. Persiapan Google Cloud Console
1.  Buka [Google Cloud Console](https://console.cloud.google.com/).
2.  Buat Project baru.
3.  Atur **OAuth Consent Screen** (Pilih External).
4.  Buat **Credentials** > **OAuth Client ID** > **Web Application**.
5.  Masukkan Authorized Redirect URIs:
    *   Lokal: `http://localhost:8000/auth/google/callback`
    *   VPS: `http://domain-bapak.com/auth/google/callback`
6.  Simpan **Client ID** dan **Client Secret**.

## 2. Instalasi Library
Jalankan perintah ini di terminal proyek:
```bash
composer require laravel/socialite
```

## 3. Konfigurasi Environment (`.env`)
Tambahkan baris berikut di bagian paling bawah file `.env`:
```env
GOOGLE_CLIENT_ID=isi_dengan_client_id_bapak
GOOGLE_CLIENT_SECRET=isi_dengan_client_secret_bapak
GOOGLE_REDIRECT_URL=http://localhost:8000/auth/google/callback
```

## 4. Konfigurasi Layanan (`config/services.php`)
Tambahkan array `google` di dalam return array:
```php
'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect' => env('GOOGLE_REDIRECT_URL'),
],
```

## 5. Migrasi Database Peserta
Buat migrasi baru untuk menambahkan kolom otentikasi di tabel `students`:
```bash
php artisan make:migration add_google_auth_to_students_table --table=students
```
Isi file migrasinya:
```php
public function up(): void
{
    Schema::table('students', function (Blueprint $table) {
        $table->string('google_id')->nullable()->after('email')->unique();
        $table->string('avatar')->nullable()->after('google_id');
        $table->rememberToken()->after('avatar');
    });
}
```
Jalankan `php artisan migrate`.

## 6. Update Model Student (`app/Models/Student.php`)
Ubah model agar bisa digunakan untuk login:
```php
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use HasFactory, SoftDeletes, Notifiable;
    // ... isi model lainnya ...
}
```

## 7. Daftarkan Guard Khusus (`config/auth.php`)
Agar login siswa tidak tercampur dengan admin/user biasa.

**Tambah Guard:**
```php
'guards' => [
    'web' => [...],
    'student' => [
        'driver' => 'session',
        'provider' => 'students',
    ],
],
```

**Tambah Provider:**
```php
'providers' => [
    'users' => [...],
    'students' => [
        'driver' => 'eloquent',
        'model' => App\Models\Student::class,
    ],
],
```

---
*Status: Infrastruktur Selesai.*

## 8. Pembuatan Controller Login (`app/Http/Controllers/StudentAuthController.php`)
Controller ini menangani logika "Jembatan Google" secara aman:
- **Siswa Lama**: Jika email cocok, sistem langsung login menggunakan `Auth::guard('student')`.
- **Siswa Baru**: Jika email belum ada, sistem **TIDAK** membuat baris di database. Info Google (Nama/Email/ID) disimpan di **Session** (`google_auth_data`) dan siswa diarahkan ke form pendaftaran.

## 9. Pendaftaran Route (`routes/web.php`)
Tambahkan di dalam grup middleware `school.resolve`:
```php
// Google OAuth Routes
Route::get('/auth/google', [\App\Http\Controllers\StudentAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [\App\Http\Controllers\StudentAuthController::class, 'handleGoogleCallback']);
Route::post('/logout-siswa', [\App\Http\Controllers\StudentAuthController::class, 'logout'])->name('logout-siswa');

// Route Dashboard Siswa (Protected)
Route::middleware('auth:student')->group(function () {
    Route::get('/dashboard-siswa', function () {
        return view('student-dashboard-page');
    })->name('student.dashboard');
});
```

## 10. Keamanan Data (Rollback Nullable)
Berdasarkan reviu, tabel `students` tetap dipertahankan dengan skema asli (Mandatory fields). Tidak perlu migrasi *nullable* tambahan untuk menjaga integritas data pendaftaran agar tidak ada "data sampah" dari login Google yang belum mengisi biodata lengkap.

*Status: Tahap 2 (Routing & Secure Logic) Selesai. Siap lanjut ke Tahap 3 (Dashboard Siswa).*
