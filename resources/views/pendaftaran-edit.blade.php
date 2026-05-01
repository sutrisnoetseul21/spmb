<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Peserta - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: {{ get_setting('primary_color', '#6366f1') }};
            --header-from: #0f5bd7;
            --header-to: #14b8a6;
            --text: #0f172a;
            --muted: #64748b;
            --line: #dbe7f5;
            --line-strong: #bfd3ec;
            --page: #eef6ff;
            --card-shadow: 0 24px 60px -34px rgba(15, 23, 42, 0.32);
            --card-white: #ffffff;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: 
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.12), transparent 26rem),
                radial-gradient(circle at top right, rgba(20, 184, 166, 0.12), transparent 22rem),
                linear-gradient(180deg, #f4f9ff 0%, var(--page) 46%, #edf4ff 100%);
            color: var(--text);
            min-height: 100vh;
        }

        .hero-shell {
            background: 
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.18), transparent 20rem),
                radial-gradient(circle at 80% 0%, rgba(125, 211, 252, 0.3), transparent 18rem),
                linear-gradient(135deg, var(--header-from) 0%, #1497de 42%, var(--header-to) 100%);
            padding: 6.4rem 0 6.6rem;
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

        .hero-inner,
        .content-inner {
            width: min(1080px, calc(100% - 2rem));
            margin: 0 auto;
        }

        .topbar-shell {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 80;
            background: linear-gradient(90deg, #00b4d8 0%, #0077b6 100%);
            box-shadow: 0 10px 24px -18px rgba(15, 23, 42, 0.45);
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            width: min(1080px, calc(100% - 2rem));
            margin: 0 auto;
            padding: 0.75rem 0;
        }

        .brand-card {
            display: inline-flex;
            align-items: center;
            gap: 0.85rem;
            background: rgba(255,255,255,0.98);
            border-radius: 1rem;
            padding: 0.7rem 1rem;
            border: 1px solid rgba(255,255,255,0.72);
            box-shadow: 0 18px 34px -24px rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(12px);
        }

        .brand-logo {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 0.9rem;
            background: linear-gradient(135deg, #2563eb, #14b8a6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 800;
            font-size: 0.95rem;
            box-shadow: 0 16px 28px -18px rgba(37, 99, 235, 0.7);
        }

        .brand-meta {
            display: grid;
            gap: 0.12rem;
        }

        .brand-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--text);
            line-height: 1;
        }

        .brand-subtitle {
            font-size: 0.9rem;
            font-weight: 700;
            color: #334155;
            letter-spacing: 0.01em;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 1rem;
            border-radius: 999px;
            background: rgba(255,255,255,0.98);
            font-size: 0.86rem;
            font-weight: 700;
            color: #1e293b;
            border: 1px solid rgba(255,255,255,0.68);
            box-shadow: 0 16px 32px -22px rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(10px);
        }

        .top-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .hero-copy {
            text-align: center;
            color: #fff;
        }

        .hero-copy h1 {
            font-size: clamp(2rem, 5vw, 3.1rem);
            font-weight: 800;
            margin-bottom: 0.65rem;
            letter-spacing: -0.03em;
        }

        .hero-copy p {
            max-width: 50rem;
            margin: 0 auto;
            font-size: 1.02rem;
            font-weight: 500;
            color: rgba(255,255,255,0.92);
            line-height: 1.7;
        }

        .content-wrap {
            margin-top: -4.5rem;
            padding-bottom: 4rem;
            position: relative;
            z-index: 1;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.98);
            border: 1.5px solid var(--line);
            border-radius: 1.4rem;
            box-shadow: var(--card-shadow);
            padding: 2.5rem;
            border: 1.5px solid rgba(203, 221, 240, 0.92);
        }

        .footer {
            text-align: center;
            padding: 2rem 1rem 0;
            color: #94a3b8;
            font-size: 0.8rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-shell { padding-top: 8.75rem; padding-bottom: 5.5rem; }
            .topbar { flex-direction: column; align-items: stretch; }
            .topbar-actions { justify-content: space-between; }
        }

        @include('partials.registration-styles')
    </style>
</head>
<body class="antialiased">
    <div class="topbar-shell">
        <div class="topbar">
            <div class="brand-card">
                @if(get_setting('site_logo'))
                    <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" style="height: 2.75rem; width: auto;">
                @else
                    <div class="brand-logo">S</div>
                @endif
                <div class="brand-meta">
                    <div class="brand-title">{{ get_setting('site_name', 'SPMB') }}</div>
                    <div class="brand-subtitle">{{ (isset($currentSchool) && $currentSchool) ? strtoupper($currentSchool->nama_sekolah) : 'PORTAL PENDAFTARAN' }}</div>
                </div>
            </div>

            <div class="topbar-actions">
                <div class="user-pill">Petugas: {{ Auth::user()->name }}</div>
                <a href="{{ url('/daftar-peserta') }}" class="top-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>

    <div class="hero-shell">
        <div class="hero-inner">
            <div class="hero-copy">
                <h1>Edit Data Peserta</h1>
                <p>Perbarui informasi calon peserta didik dengan teliti. Pastikan data yang diubah sudah sesuai dengan dokumen pendukung yang valid.</p>
            </div>
        </div>
    </div>

    <main class="content-wrap">
        <div class="content-inner">
            <div class="form-card filament-form-wrapper">
                @livewire('frontend-registration-form-v2', ['student' => $student])
            </div>

            <footer class="footer">
                &copy; {{ date('Y') }} {{ get_setting('site_name', 'SPMB') }} - Professional Admission Portal.
            </footer>
        </div>
    </main>

    @livewireScripts
</body>
</html>
