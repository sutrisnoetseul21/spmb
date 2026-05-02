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

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles
    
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

        @include('partials.registration-styles')
    </style>
</head>
<body class="antialiased">
    @include('panitia.partials.header')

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
</body>
</html>
