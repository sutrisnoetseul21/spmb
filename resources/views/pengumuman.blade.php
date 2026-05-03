<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengumuman Hasil Seleksi - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/frontend-header.css') }}">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f8fafc;
            color: #1e293b;
        }
        .page-container {
            max-width: 48rem;
            margin: 0 auto;
            padding: 8rem 1.5rem 4rem;
            text-align: center;
        }
        .announcement-card {
            background: white;
            border-radius: 2rem;
            padding: 3rem 2rem;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05), 0 4px 6px -2px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        .icon-box {
            width: 5rem; height: 5rem;
            background: #fff7ed; color: #f59e0b;
            border-radius: 1.25rem;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
        }
        h1 { font-size: 1.75rem; font-weight: 800; color: #0f172a; margin-bottom: 1rem; }
        p { color: #64748b; font-size: 1rem; line-height: 1.6; margin-bottom: 2rem; }
        .btn-check {
            display: inline-flex; align-items: center; gap: 0.75rem;
            background: #0077b6; color: white;
            padding: 0.875rem 2rem; border-radius: 0.75rem;
            font-weight: 700; text-decoration: none;
            transition: all 0.2s;
        }
        .btn-check:hover { background: #005f91; transform: translateY(-2px); }
    </style>
</head>
<body>
    @include('frontend.partials.header')

    <div class="page-container">
        <div class="announcement-card">
            <div class="icon-box">📢</div>
            <h1>Pengumuman Hasil Seleksi</h1>
            <p>Halaman pengumuman hasil seleksi akan dibuka sesuai dengan jadwal yang telah ditentukan. Pastikan Anda terus memantau peringkat Anda di menu Peringkat.</p>
            
            <div style="display: flex; flex-direction: column; gap: 1rem; justify-content: center; align-items: center;">
                <a href="{{ public_url('/peringkat') }}" class="btn-check">
                    <span>🏆</span>
                    <span>Cek Peringkat Saat Ini</span>
                </a>
                <a href="{{ public_url('/informasi') }}" class="btn-check" style="background: #f1f5f9; color: #475569;">
                    <span>📅</span>
                    <span>Lihat Jadwal</span>
                </a>
            </div>
        </div>
    </div>

    <footer style="text-align: center; padding: 2rem; color: #94a3b8; font-size: 0.75rem;">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}
    </footer>
</body>
</html>
