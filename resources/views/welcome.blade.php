<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ get_setting('site_name', 'SPMB Sekolah') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary: {{ get_setting('primary_color', '#6366f1') }};
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            overflow-x: hidden;
            background: #f8fafc;
            color: #1e293b;
        }

        /* ===== Soft Gradient Background ===== */
        .bg-gradient {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 80% 50% at 50% -10%, color-mix(in srgb, var(--primary) 12%, transparent), transparent),
                radial-gradient(ellipse 50% 40% at 90% 60%, rgba(147, 197, 253, 0.15), transparent),
                radial-gradient(ellipse 50% 40% at 10% 80%, rgba(196, 181, 253, 0.12), transparent),
                #f8fafc;
        }

        /* Soft floating shapes */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.35;
            animation: float 25s ease-in-out infinite;
            z-index: 0;
        }
        .orb-1 {
            width: 500px; height: 500px;
            background: color-mix(in srgb, var(--primary) 25%, #c7d2fe);
            top: -15%; right: -10%;
            animation-delay: 0s;
        }
        .orb-2 {
            width: 400px; height: 400px;
            background: #bfdbfe;
            bottom: -10%; left: -5%;
            animation-delay: -8s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(20px, -30px) scale(1.03); }
            50% { transform: translate(-15px, 15px) scale(0.97); }
            75% { transform: translate(10px, 20px) scale(1.01); }
        }

        /* Dot pattern overlay */
        .dot-pattern {
            position: fixed;
            inset: 0;
            z-index: 1;
            background-image: radial-gradient(circle, rgba(0,0,0,0.04) 1px, transparent 1px);
            background-size: 24px 24px;
            mask-image: radial-gradient(ellipse 60% 60% at 50% 50%, black 30%, transparent 70%);
        }

        /* ===== Header (Original Blue Style) ===== */
        .header {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 0.75rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
            background: linear-gradient(90deg, #00b4d8 0%, #0077b6 100%);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .header-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: white;
            padding: 0.25rem 0.75rem;
            border-radius: 0.5rem;
            text-decoration: none;
        }
        .header-logo {
            height: 2.5rem;
            width: auto;
        }
        .header-title {
            font-weight: 800;
            font-size: 1.125rem;
            letter-spacing: -0.01em;
            color: #0f172a;
        }
        .admin-link {
            display: flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 700;
            color: #000;
            background: #ffcc00;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: none;
        }
        .admin-link:hover {
            background: #e6b800;
            transform: translateY(-1px);
        }

        /* ===== New Hero Style (Based on Request) ===== */
        .hero-custom {
            position: relative;
            width: 100%;
            height: 50vh;
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            background: url('{{ asset('storage/images/hero-bg.png') }}') no-repeat center center;
            background-size: cover;
            margin-top: 60px; /* Offset for fixed header */
            z-index: 10;
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 1;
        }
        .hero-content-custom {
            position: relative;
            z-index: 10;
            max-width: 900px;
            padding: 2rem;
        }
        .hero-welcome { font-size: 1.5rem; font-weight: 600; margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .hero-main-title { font-size: clamp(2rem, 6vw, 3.5rem); font-weight: 800; margin-bottom: 0.5rem; text-shadow: 0 2px 8px rgba(0,0,0,0.5); line-height: 1.2; }
        .hero-year { font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .hero-school-name { font-size: clamp(1.5rem, 5vw, 2.75rem); font-weight: 800; text-shadow: 0 2px 8px rgba(0,0,0,0.5); }
        
        .hero-btns-custom { display: flex; gap: 1rem; justify-content: center; margin-top: 2rem; flex-wrap: wrap; }
        .btn-custom { padding: 0.75rem 2rem; border-radius: 999px; font-weight: 700; text-decoration: none; transition: all 0.3s ease; }
        .btn-orange { background: #f59e0b; color: white; }
        .btn-orange:hover { background: #d97706; transform: translateY(-2px); }
        .btn-glass { background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.3); color: white; }
        .btn-glass:hover { background: rgba(255, 255, 255, 0.3); transform: translateY(-2px); }

        /* ===== Marquee Style (Running Text) ===== */
        .marquee-section {
            width: 100%;
            background: #0077b6;
            color: white;
            display: flex;
            align-items: center;
            height: 45px;
            overflow: hidden;
            position: relative;
            z-index: 10;
        }
        .marquee-label {
            background: #ffcc00;
            color: #000;
            padding: 0 20px 0 15px;
            height: 100%;
            display: flex;
            align-items: center;
            font-weight: 800;
            font-size: 0.8125rem;
            z-index: 2;
            clip-path: polygon(0 0, 90% 0, 100% 100%, 0% 100%);
            white-space: nowrap;
        }
        .marquee-content { flex: 1; overflow: hidden; }
        .marquee-text { display: inline-block; white-space: nowrap; animation: marquee 30s linear infinite; padding-left: 100%; font-weight: 600; }
        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-100%); } }

        /* ===== Header Nav ===== */
        .header-nav { display: none; gap: 1.5rem; align-items: center; }
        @media (min-width: 768px) { .header-nav { display: flex; } }
        .nav-link { font-size: 0.875rem; font-weight: 700; color: rgba(255, 255, 255, 0.9); text-decoration: none; transition: color 0.2s ease; }
        .nav-link:hover { color: white; }

        /* ===== Main Content (Original Cards) ===== */
        .main {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1200px;
            padding: 4rem 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .section-title { font-size: 2rem; font-weight: 800; margin-bottom: 3rem; color: #1e293b; }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            width: 100%;
        }
        .card {
            background: white;
            padding: 2rem;
            border-radius: 1.25rem;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 1px solid rgba(0,0,0,0.03);
        }
        .card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); border-color: var(--primary); }
        .card-icon { width: 3.5rem; height: 3.5rem; border-radius: 1rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem; }
        .card-icon-informasi { background: #eff6ff; color: #3b82f6; }
        .card-icon-kuota { background: #fff7ed; color: #f97316; }
        .card-icon-peringkat { background: #f0fdf4; color: #22c55e; }
        .card-icon-statistik { background: #faf5ff; color: #a855f7; }
        .card-label { font-size: 1rem; font-weight: 700; color: #334155; }

        /* Google Button */
        .google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.875rem;
            width: 100%;
            max-width: 24rem;
            padding: 0.9375rem 1.75rem;
            margin-top: 3rem;
            background: white;
            color: #334155;
            border: 1.5px solid rgba(0,0,0,0.08);
            border-radius: 0.875rem;
            font-size: 1rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .google-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .google-btn svg { width: 1.375rem; height: 1.375rem; }

        /* ===== Footer ===== */
        .footer { width: 100%; padding: 2.5rem; text-align: center; font-size: 0.875rem; color: #94a3b8; background: #1e293b; z-index: 10; }
    </style>
</head>
<body>
    <!-- Background -->
    <div class="bg-gradient"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="dot-pattern"></div>

    <!-- Header -->
    <header class="header">
        <a href="{{ url('/') }}" class="header-brand">
            @if(get_setting('site_logo'))
                <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" class="header-logo">
            @else
                <div style="background: var(--primary); color: white; width: 35px; height: 35px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-weight: 800;">S</div>
            @endif
            <span class="header-title">{{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</span>
        </a>

        <nav class="header-nav">
            <a href="#" class="nav-link">Beranda</a>
            <a href="{{ public_url('/informasi') }}" class="nav-link">Informasi</a>
            <a href="{{ public_url('/kuota-pendaftaran') }}" class="nav-link">Kuota Pendaftaran</a>
            <a href="{{ public_url('/peringkat') }}" class="nav-link">Peringkat</a>
            <a href="{{ public_url('/statistik') }}" class="nav-link">Statistik</a>
        </nav>

        @if(Auth::check())
            <div style="display: flex; gap: 1rem; align-items: center;">
                @if(Auth::user()->hasRole('input_peserta'))
                    <a href="{{ public_url('/pendaftaran') }}" class="admin-link" style="background: #e0e7ff; color: #4338ca;">
                        <span>📋</span>
                        <span>Input Pendaftar</span>
                    </a>
                @else
                    <a href="{{ url('/admin') }}" class="admin-link">
                        <span>🔒</span>
                        <span>Dashboard Admin</span>
                    </a>
                @endif
                <form method="POST" action="{{ public_url('/logout-panitia') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="admin-link" style="background: #fee2e2; color: #b91c1c; border:none; cursor:pointer;">
                        <span>🚪</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        @else
            <div style="display: flex; gap: 1rem;">
                <a href="{{ public_url('/login-panitia') }}" class="admin-link" style="background: #e0e7ff; color: #4338ca;">
                    <span>👨‍💻</span>
                    <span>Login Panitia</span>
                </a>
                <a href="{{ url('/admin') }}" class="admin-link">
                    <span>🔒</span>
                    <span>Login SPMB</span>
                </a>
            </div>
        @endif
    </header>

    <!-- 1. Hero Section -->
    @include('frontend.partials.hero')

    <!-- 2. Marquee Section (Running Text) -->
    @include('frontend.partials.marquee')

    <!-- 3. Main Menu Content -->
    <main class="main">
        <h2 class="section-title">Menu Utama</h2>
        
        @include('frontend.partials.menu-cards')

        <!-- Google Login -->
        <a href="{{ url('/login') }}" class="google-btn">
            <svg viewBox="0 0 24 24">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
            </svg>
            <span>Masuk dengan Google</span>
        </a>
    </main>

    <!-- Footer -->
    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
        <p style="margin-top: 0.5rem; opacity: 0.6;">Website Resmi Penerimaan Peserta Didik Baru</p>
    </footer>
</body>
</html>
