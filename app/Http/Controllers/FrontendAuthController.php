<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\HasMathCaptcha;
use App\Traits\HasCloudflareTurnstile;

use Illuminate\Support\Facades\Log;

class FrontendAuthController extends Controller
{
    use HasMathCaptcha, HasCloudflareTurnstile;
    public function showLoginForm()
    {
        $math_question = $this->generateMathCaptcha();
        return view('auth.login-panitia', compact('math_question'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'captcha' => ['required', 'numeric'],
            'cf-turnstile-response' => [config('services.cloudflare.secret_key') ? 'required' : 'nullable'],
        ]);

        if (config('services.cloudflare.secret_key') && !$this->verifyTurnstile($request->input('cf-turnstile-response'))) {
            return back()->withErrors([
                'captcha' => 'Verifikasi keamanan (Turnstile) gagal. Silakan coba lagi.',
            ])->withInput();
        }

        if (!$this->verifyMathCaptcha($request->captcha)) {
            return back()->withErrors([
                'captcha' => 'Jawaban perhitungan salah. Silakan coba lagi.',
            ])->withInput();
        }

        $authCredentials = [
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ];

        if (Auth::attempt($authCredentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            
            // Check if user has authorized roles
            if ($user->hasAnyRole(['input_peserta', 'superadmin', 'admin_sekolah'])) {
                return redirect(public_url('/dashboard-panitia'));
            }
            
            Log::warning('Login gagal: Hak akses tidak sah', [
                'ip' => $request->ip(),
                'email' => $request->email,
                'user_id' => $user->id,
            ]);

            // If not authorized, log them out and show error
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return back()->withErrors([
                'email' => 'Anda tidak memiliki akses ke halaman ini.',
            ])->onlyInput('email');
        }

        Log::warning('Login gagal: Kredensial tidak cocok', [
            'ip' => $request->ip(),
            'email' => $request->email,
        ]);

        return back()->withErrors([
            'email' => 'Kredensial yang diberikan tidak cocok dengan catatan kami.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect(public_url('/'));
    }
}
