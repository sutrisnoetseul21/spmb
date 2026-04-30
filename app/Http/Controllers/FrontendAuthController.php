<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FrontendAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login-panitia');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            
            // Check if user has input_peserta role
            if ($user->hasRole('input_peserta')) {
                if ($user->schoolInfo && $user->schoolInfo->slug) {
                    return redirect('/s/' . $user->schoolInfo->slug . '/dashboard-panitia');
                }
                return redirect(public_url('/dashboard-panitia'));
            }
            
            // If not input_peserta, log them out and show error
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return back()->withErrors([
                'email' => 'Anda tidak memiliki akses sebagai panitia/inputer.',
            ])->onlyInput('email');
        }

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
