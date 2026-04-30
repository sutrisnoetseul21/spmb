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
            justify-content: center;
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

        /* ===== Header ===== */
        .header {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 0.75rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 50;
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
        }
        .header-logo {
            height: 2.5rem;
            width: auto;
        }
        .header-logo-fallback {
            height: 2.25rem;
            width: 2.25rem;
            background: linear-gradient(135deg, var(--primary), color-mix(in srgb, var(--primary) 70%, #8b5cf6));
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.875rem;
            color: white;
            box-shadow: 0 2px 8px color-mix(in srgb, var(--primary) 30%, transparent);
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
        .admin-link svg { width: 0.9375rem; height: 0.9375rem; }

        /* ===== Header Nav ===== */
        .header-nav {
            display: none;
            gap: 1.5rem;
            align-items: center;
        }
        @media (min-width: 768px) {
            .header-nav { display: flex; }
        }
        .nav-link {
            font-size: 0.875rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: color 0.2s ease;
            position: relative;
        }
        .nav-link:hover {
            color: white;
        }

        /* ===== Main Content ===== */
        .main {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 52rem;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        /* Badge */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.375rem 1rem;
            background: white;
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 999px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 1.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .badge-dot {
            width: 0.5rem;
            height: 0.5rem;
            background: #22c55e;
            border-radius: 50%;
            animation: pulse-dot 2s ease-in-out infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(34,197,94,0.4); }
            50% { opacity: 0.8; box-shadow: 0 0 0 5px rgba(34,197,94,0); }
        }

        /* Hero text */
        .hero-subtitle {
            font-size: 0.9375rem;
            font-weight: 600;
            color: #94a3b8;
            margin-bottom: 0.5rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .hero-title {
            font-size: clamp(1.875rem, 5.5vw, 3.25rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.03em;
            margin-bottom: 0.5rem;
            color: #0f172a;
        }
        .hero-school {
            font-size: clamp(1.375rem, 4vw, 2.5rem);
            font-weight: 800;
            line-height: 1.2;
            background: linear-gradient(135deg, var(--primary), color-mix(in srgb, var(--primary) 60%, #8b5cf6));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 2.5rem;
        }

        /* ===== Info Cards Grid ===== */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.875rem;
            width: 100%;
            max-width: 36rem;
        }
        @media (min-width: 640px) {
            .cards-grid { grid-template-columns: repeat(4, 1fr); gap: 1rem; }
        }
        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.375rem 0.875rem;
            background: white;
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 1rem;
            text-decoration: none;
            color: #475569;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .card:hover {
            transform: translateY(-4px);
            border-color: color-mix(in srgb, var(--primary) 25%, transparent);
            box-shadow:
                0 12px 24px -6px rgba(0,0,0,0.08),
                0 0 0 1px color-mix(in srgb, var(--primary) 10%, transparent);
        }
        .card-icon {
            width: 2.75rem;
            height: 2.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
            margin-bottom: 0.625rem;
            transition: transform 0.3s ease;
        }
        .card:hover .card-icon { transform: scale(1.1); }
        .card-icon-informasi { background: #eff6ff; color: #3b82f6; }
        .card-icon-kuota { background: #fff7ed; color: #f97316; }
        .card-icon-peringkat { background: #f0fdf4; color: #22c55e; }
        .card-icon-statistik { background: #faf5ff; color: #a855f7; }
        .card-label {
            font-size: 0.8125rem;
            font-weight: 600;
            color: #475569;
            transition: color 0.2s ease;
        }
        .card:hover .card-label { color: #0f172a; }

        /* Google Button */
        .google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.875rem;
            width: 100%;
            max-width: 24rem;
            padding: 0.9375rem 1.75rem;
            margin-top: 2rem;
            background: white;
            color: #334155;
            border: 1.5px solid rgba(0,0,0,0.08);
            border-radius: 0.875rem;
            font-size: 1rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }
        .google-btn:hover {
            transform: translateY(-3px);
            border-color: color-mix(in srgb, var(--primary) 30%, transparent);
            box-shadow:
                0 8px 20px -4px rgba(0,0,0,0.1),
                0 0 0 1px color-mix(in srgb, var(--primary) 12%, transparent);
        }
        .google-btn:active { transform: translateY(-1px); }
        .google-btn svg { width: 1.375rem; height: 1.375rem; flex-shrink: 0; }

        /* ===== Footer ===== */
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            padding: 1.25rem;
            text-align: center;
            font-size: 0.75rem;
            color: #cbd5e1;
            z-index: 10;
        }

        /* ===== Animations ===== */
        @keyframes fade-up {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .anim { animation: fade-up 0.7s cubic-bezier(0.4, 0, 0.2, 1) forwards; opacity: 0; }
        .d1 { animation-delay: 0.05s; }
        .d2 { animation-delay: 0.12s; }
        .d3 { animation-delay: 0.2s; }
        .d4 { animation-delay: 0.3s; }
        .d5 { animation-delay: 0.4s; }
        .d6 { animation-delay: 0.48s; }
        .d7 { animation-delay: 0.56s; }
        .d8 { animation-delay: 0.64s; }
        .d9 { animation-delay: 0.72s; }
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
        <div class="header-brand">
            @if(get_setting('site_logo'))
                <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" class="header-logo">
            @else
                <div class="header-logo-fallback">S</div>
            @endif
            <span class="header-title">SPMB</span>
        </div>

        <!-- Navigation Menu -->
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

    <!-- Main -->
    <main class="main">
        <div class="badge anim d1">
            <span class="badge-dot"></span>
            Pendaftaran Dibuka
        </div>

        <!-- Hero Text -->
        <p class="anim d2" style="font-size: clamp(1.875rem, 5.5vw, 3.25rem); font-weight: 800; color: #0f172a; letter-spacing: -0.02em; margin-bottom: 0.25rem;">Selamat Datang</p>
        <h1 class="anim d3" style="font-size: clamp(1.5rem, 3.5vw, 2.25rem); font-weight: 700; color: #334155; margin-bottom: 0.25rem; line-height: 1.15;">Sistem Penerimaan Murid Baru (SPMB)</h1>
        <p class="anim d3" style="font-size: clamp(1.5rem, 3.5vw, 2.25rem); font-weight: 700; color: #334155; margin-bottom: 1rem;">Tahun {{ date('Y') }}</p>
        <h2 class="anim d4" style="font-size: clamp(1.875rem, 5.5vw, 3.25rem); font-weight: 800; line-height: 1.2; background: linear-gradient(135deg, var(--primary), color-mix(in srgb, var(--primary) 60%, #8b5cf6)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 2.5rem;">{{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</h2>
        <p class="anim d5" style="font-size: 1rem; font-weight: 500; color: #94a3b8; max-width: 40rem; margin: 0 auto 2.5rem; line-height: 1.7;">Laman untuk memfasilitasi sistem penerimaan murid baru secara daring berdasarkan Permendikdasmen Nomor 3 Tahun 2026</p>

        <!-- Info Cards -->
        <div class="cards-grid">
            <a href="{{ public_url('/informasi') }}" class="card anim d5">
                <div class="card-icon card-icon-informasi">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="card-label">Informasi</span>
            </a>
            <a href="{{ public_url('/kuota-pendaftaran') }}" class="card anim d6">
                <div class="card-icon card-icon-kuota">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <span class="card-label">Kuota Pendaftaran</span>
            </a>
            <a href="{{ public_url('/peringkat') }}" class="card anim d7">
                <div class="card-icon card-icon-peringkat">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <span class="card-label">Peringkat</span>
            </a>
            <a href="{{ public_url('/statistik') }}" class="card anim d8">
                <div class="card-icon card-icon-statistik">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <span class="card-label">Statistik</span>
            </a>
        </div>

        <!-- Google Login -->
        <a href="{{ url('/login') }}" class="google-btn anim d9">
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
    </footer>
</body>
</html>
