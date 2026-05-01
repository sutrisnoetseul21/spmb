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
            --secondary: #0077b6;
            --accent: #ffcc00;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            overflow-x: hidden;
        }

        /* ===== Header ===== */
        .header {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 0.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .header-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }
        .header-logo {
            height: 3rem;
            width: auto;
        }
        .header-title {
            font-weight: 800;
            font-size: 1.25rem;
            color: #0077b6;
            letter-spacing: -0.02em;
        }
        .header-nav {
            display: none;
            gap: 1.5rem;
        }
        @media (min-width: 768px) {
            .header-nav { display: flex; }
        }
        .nav-link {
            font-size: 0.875rem;
            font-weight: 700;
            color: #475569;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .nav-link:hover { color: var(--primary); }

        .hamburger {
            display: flex;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
        }
        .hamburger span {
            width: 25px;
            height: 3px;
            background: #0077b6;
            border-radius: 2px;
        }

        /* ===== Hero Section ===== */
        .hero {
            position: relative;
            width: 100%;
            height: 85vh;
            min-height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 2rem;
            background: url('{{ asset('storage/images/hero-bg.png') }}') no-repeat center center;
            background-size: cover;
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 1;
        }
        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 900px;
        }
        .hero-title {
            font-size: clamp(2.5rem, 8vw, 4.5rem);
            font-weight: 800;
            margin-bottom: 1rem;
            line-height: 1.1;
            text-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        .hero-subtitle {
            font-size: clamp(1.125rem, 3vw, 1.75rem);
            font-weight: 500;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            text-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }
        .hero-btns {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            padding: 1rem 2rem;
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-primary {
            background: var(--accent);
            color: #000;
        }
        .btn-primary:hover {
            background: #e6b800;
            transform: translateY(-3px);
        }
        .btn-outline {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: white;
        }
        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-3px);
        }

        /* ===== Marquee Section ===== */
        .marquee-section {
            width: 100%;
            height: 45px;
            background: #0077b6;
            display: flex;
            align-items: center;
            overflow: hidden;
            position: relative;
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
            z-index: 10;
            white-space: nowrap;
            clip-path: polygon(0 0, 85% 0, 100% 100%, 0% 100%);
        }
        .marquee-content {
            flex: 1;
            overflow: hidden;
            position: relative;
        }
        .marquee-text {
            display: inline-block;
            white-space: nowrap;
            padding-left: 100%;
            animation: marquee 25s linear infinite;
            color: white;
            font-weight: 600;
            font-size: 0.9375rem;
        }
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        /* ===== Main Content (Cards) ===== */
        .main-container {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 2rem;
            text-align: center;
        }
        .section-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 3rem;
            color: #0f172a;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
        }
        .card {
            background: white;
            padding: 2.5rem 2rem;
            border-radius: 1.5rem;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 1px solid rgba(0,0,0,0.03);
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border-color: var(--primary);
        }
        .card-icon {
            width: 4rem;
            height: 4rem;
            border-radius: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        .card-icon-info { background: #eff6ff; color: #3b82f6; }
        .card-icon-kuota { background: #fff7ed; color: #f97316; }
        .card-icon-peringkat { background: #f0fdf4; color: #22c55e; }
        .card-icon-statistik { background: #faf5ff; color: #a855f7; }
        .card-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1e293b;
        }

        /* ===== Admin Links ===== */
        .admin-section {
            margin-top: 4rem;
            padding: 2rem;
            background: #f1f5f9;
            border-radius: 1rem;
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
        .admin-link {
            padding: 0.75rem 1.5rem;
            background: white;
            border-radius: 0.75rem;
            text-decoration: none;
            font-weight: 700;
            color: #334155;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
        }
        .admin-link:hover {
            background: var(--primary);
            color: white;
            transform: scale(1.05);
        }

        /* ===== Footer ===== */
        .footer {
            background: #1e293b;
            color: #94a3b8;
            padding: 3rem 2rem;
            text-align: center;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <a href="{{ url('/') }}" class="header-brand">
            @if(get_setting('site_logo'))
                <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" class="header-logo">
            @else
                <div style="background: var(--primary); color: white; width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 800;">S</div>
            @endif
            <span class="header-title">{{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</span>
        </a>

        <div class="header-nav">
            <a href="#" class="nav-link">Beranda</a>
            <a href="{{ public_url('/informasi') }}" class="nav-link">Informasi</a>
            <a href="{{ public_url('/kuota-pendaftaran') }}" class="nav-link">Kuota Pendaftaran</a>
            <a href="{{ public_url('/peringkat') }}" class="nav-link">Peringkat</a>
            <a href="{{ public_url('/statistik') }}" class="nav-link">Statistik</a>
        </div>

        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </header>

    <!-- 1. Hero Section -->
    @include('frontend.partials.hero')

    <!-- 2. Marquee Section (Info Terkini) -->
    @include('frontend.partials.marquee')

    <!-- 3. Menu Utama (PPDB Menu) -->
    <main class="main-container">
        <h2 class="section-title">Menu Utama</h2>
        
        @include('frontend.partials.menu-cards')

        <!-- Admin Access Section -->
        <div class="admin-section">
            @if(Auth::check())
                @if(Auth::user()->hasRole('input_peserta'))
                    <a href="{{ public_url('/pendaftaran') }}" class="admin-link">
                        <span>📋</span> Input Pendaftar
                    </a>
                @else
                    <a href="{{ url('/admin') }}" class="admin-link">
                        <span>🔒</span> Dashboard Admin
                    </a>
                @endif
                <form method="POST" action="{{ public_url('/logout-panitia') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="admin-link" style="border:none; cursor:pointer;">
                        <span>🚪</span> Keluar
                    </button>
                </form>
            @else
                <a href="{{ public_url('/login-panitia') }}" class="admin-link">
                    <span>👨‍💻</span> Login Panitia
                </a>
                <a href="{{ url('/admin') }}" class="admin-link">
                    <span>🔒</span> Login SPMB
                </a>
                <a href="{{ url('/login') }}" class="admin-link" style="background: #ea4335; color: white;">
                    <span><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/></svg></span> 
                    Login Google
                </a>
            @endif
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}</p>
        <p style="margin-top: 0.5rem; opacity: 0.7;">Website Resmi Penerimaan Peserta Didik Baru</p>
    </footer>
</body>
</html>
