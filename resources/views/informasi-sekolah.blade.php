<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Sekolah - {{ get_setting('site_name', 'SPMB') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @livewireStyles
    @filamentStyles
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #eff6ff;
            --text: #0f172a;
            --muted: #64748b;
            --bg: #f8fbff;
            --line: #e2e8f0;
            --header-from: #00b4d8;
            --header-to: #0077b6;
            --card-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* Topbar matching Pendaftaran */
        .topbar-shell {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 100;
            background: linear-gradient(90deg, #00b4d8 0%, #0077b6 100%);
            box-shadow: 0 10px 24px -18px rgba(15, 23, 42, 0.45);
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: min(1080px, calc(100% - 2rem));
            margin: 0 auto;
            padding: 0.75rem 0;
        }

        .brand-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.45rem 1.1rem;
            background: #ffffff;
            border-radius: 1rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 12px 24px -20px rgba(0, 0, 0, 0.1);
        }

        .brand-logo {
            width: 2.5rem;
            height: 2.5rem;
            background: linear-gradient(135deg, #2563eb, #14b8a6);
            color: #ffffff;
            border-radius: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.1rem;
        }

        .brand-meta { display: grid; line-height: 1.2; }
        .brand-title { font-size: 1.1rem; font-weight: 800; color: #0f172a; }
        .brand-subtitle { font-size: 0.78rem; font-weight: 700; color: #64748b; letter-spacing: 0.02em; }

        .topbar-actions { display: flex; align-items: center; gap: 0.85rem; }
        .user-pill {
            padding: 0.65rem 1rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #334155;
            box-shadow: 0 10px 20px -15px rgba(0,0,0,0.1);
        }

        .top-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.2s;
        }

        .top-link:hover { color: rgba(255,255,255,0.8); }

        /* Hero */
        .hero-shell {
            background:
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.18), transparent 20rem),
                radial-gradient(circle at 80% 0%, rgba(125, 211, 252, 0.3), transparent 18rem),
                linear-gradient(135deg, var(--header-from) 0%, #1497de 42%, var(--header-to) 100%);
            padding: 7.5rem 0 6.6rem;
            position: relative;
            overflow: hidden;
        }

        .hero-shell::after {
            content: "";
            position: absolute;
            inset: auto -10% -5.5rem;
            height: 10rem;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.2) 30%, #eef6ff 100%);
            pointer-events: none;
        }

        .hero-inner, .content-inner { width: min(1080px, calc(100% - 2rem)); margin: 0 auto; }

        .hero-copy { text-align: center; color: #fff; }
        .hero-copy h1 { font-size: 3.25rem; font-weight: 800; margin-bottom: 0.85rem; letter-spacing: -0.03em; }
        .hero-copy p { font-size: 1.05rem; color: rgba(255,255,255,0.85); max-width: 42rem; margin: 0 auto; line-height: 1.6; font-weight: 500; }

        /* Content */
        .content-wrap {
            margin-top: -4.5rem;
            padding-bottom: 5rem;
            position: relative;
            z-index: 10;
        }

        .form-card {
            background: #ffffff;
            border-radius: 1.8rem;
            padding: 3rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        }

        /* Footer */
        .footer {
            margin-top: 4rem;
            text-align: center;
            color: #94a3b8;
            font-size: 0.88rem;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-shell { padding-top: 10rem; }
            .hero-copy h1 { font-size: 2.2rem; }
            .topbar { flex-direction: column; gap: 1rem; padding: 1rem 0; }
            .form-card { padding: 1.5rem; }
        }

        @include('partials.registration-styles')
    </style>
</head>
<body class="antialiased">
    <div class="topbar-shell">
        <div class="topbar">
            <div class="brand-card">
                @if(get_setting('site_logo'))
                    <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" style="height: 2.5rem; width: auto;">
                @else
                    <div class="brand-logo">S</div>
                @endif
                <div class="brand-meta">
                    <div class="brand-title">{{ get_setting('site_name', 'SPMB') }}</div>
                    <div class="brand-subtitle">{{ (isset($currentSchool) && $currentSchool) ? strtoupper($currentSchool->nama_sekolah) : 'ADMIN PANEL' }}</div>
                </div>
            </div>

            <div class="topbar-actions">
                <div class="user-pill">Petugas: {{ Auth::user()->name }}</div>
                <a href="{{ url('/dashboard-panitia') }}" class="top-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Beranda
                </a>
            </div>
        </div>
    </div>

    <div class="hero-shell">
        <div class="hero-inner">
            <div class="hero-copy">
                <h1>Informasi Sekolah</h1>
                <p>Kelola profil lengkap sekolah Anda yang akan ditampilkan pada halaman pendaftaran publik dan laporan resmi.</p>
            </div>
        </div>
    </div>

    <main class="content-wrap">
        <div class="content-inner">
            <div class="form-card">
                @livewire('school-info-manager')
            </div>

            <footer class="footer">
                &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }} - Professional Admission Portal.
            </footer>
        </div>
    </main>

    @livewireScripts
    @filamentScripts
</body>
</html>
