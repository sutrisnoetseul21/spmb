<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Siswa Baru - {{ get_setting('site_name', 'SPMB') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-['Plus_Jakarta_Sans'] min-h-screen flex items-center justify-center p-4 theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-200 p-8 text-center">
        <!-- Logo Placeholder -->
        <div class="w-20 h-20 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg shadow-blue-200">
            <span class="text-3xl text-white font-black">S</span>
        </div>

        <h1 class="text-2xl font-black text-slate-900 mb-2">Portal Siswa Baru</h1>
        <p class="text-slate-500 text-sm mb-8 font-medium italic">"Kelola pendaftaranmu dengan mudah dan transparan."</p>

        <div class="space-y-4">
            <!-- Google Login Button -->
            <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center gap-3 py-3.5 bg-white border-2 border-slate-300 rounded-2xl font-black text-slate-700 hover:bg-slate-50 transition-all group">
                <svg class="w-5 h-5 group-hover:scale-110 transition-transform" viewBox="0 0 24 24">
                    <path fill="#EA4335" d="M12.48 10.92v3.28h7.84c-.24 1.84-.92 3.32-2.12 4.4-1.36 1.36-3.44 2.4-6.2 2.4-4.84 0-8.76-3.92-8.76-8.76s3.92-8.76 8.76-8.76c2.6 0 4.6 1.04 6.08 2.44l2.32-2.32C18.44 1.52 15.68 0 12.48 0 5.56 0 0 5.56 0 12.48s5.56 12.48 12.48 12.48c3.28 0 6.16-1.08 8.12-3.12 2.12-2.12 2.84-5.12 2.84-7.68 0-.52-.04-1.04-.12-1.52H12.48z"/>
                </svg>
                Masuk dengan Google
            </a>

            <div class="relative py-2">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
                <div class="relative flex justify-center text-xs uppercase"><span class="bg-white px-3 text-slate-400 font-bold tracking-widest">Informasi</span></div>
            </div>

            <p class="text-[11px] text-slate-400 leading-relaxed font-medium">
                Gunakan akun Google yang telah didaftarkan oleh panitia, atau daftar baru jika Anda belum pernah mendaftar sebelumnya.
            </p>
        </div>

        <div class="mt-10 pt-6 border-t border-slate-50">
            <a href="{{ url('/') }}" class="text-xs font-black text-blue-600 hover:text-blue-700 uppercase tracking-widest transition-colors">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
