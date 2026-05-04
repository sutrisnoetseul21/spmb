<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class StudentAuthController extends Controller
{
    /**
     * Redirect the student to the Google authentication page.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the student information from Google.
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // 1. Cari apakah email ini sudah ada di daftar peserta
            $student = Student::where('email', $googleUser->email)->first();

            if ($student) {
                // Jika sudah ada, update data Google jika diperlukan dan LOGIN
                $student->update([
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                ]);

                Auth::guard('student')->login($student);
                return redirect()->route('student.dashboard');
            } else {
                // 2. Jika BELUM ada, jangan buat data di DB dulu.
                // Simpan data Google di SESSION untuk dipakai di form pendaftaran
                session([
                    'google_auth_data' => [
                        'name' => $googleUser->name,
                        'email' => $googleUser->email,
                        'google_id' => $googleUser->id,
                        'avatar' => $googleUser->avatar,
                    ]
                ]);

                // Lempar ke halaman dashboard siswa (bukan langsung ke form)
                return redirect()->route('student.dashboard')->with('info', 'Selamat datang! Silakan lengkapi biodata pendaftaran Anda melalui menu Daftar Siswa.');
            }

        } catch (\Exception $e) {
            return redirect()->route('login-siswa')->with('error', 'Gagal login melalui Google: ' . $e->getMessage());
        }
    }

    /**
     * Logout the student.
     */
    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login-siswa');
    }
}
