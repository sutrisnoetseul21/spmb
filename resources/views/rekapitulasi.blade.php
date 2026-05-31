<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JURNAL SPMB {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }} - {{ date('Y') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/frontend-header.css') }}">
    @auth
    <meta http-equiv="refresh" content="30">
    @endauth
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { 
            --primary: {{ get_setting('primary_color', '#0077b6') }}; 
            --bg: #f8fafc;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg); color: #0f172a; line-height: 1.5;
        }

        
        .page-content { padding: 5rem 1.5rem 5rem; max-width: 64rem; margin: 0 auto; }
        .search-banner {
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            border-radius: 1rem;
            padding: 2.5rem 2rem;
            text-align: center;
            margin-bottom: 2.5rem;
            color: white;
            box-shadow: 0 4px 15px rgba(0,119,182,0.15);
        }
        .search-banner h1 {
            font-size: 1.875rem;
            font-weight: 800;
            margin-bottom: 0.375rem;
            letter-spacing: -0.02em;
        }
        .search-banner h2 {
            font-size: 1.5rem;
            font-weight: 700;
            opacity: 0.95;
            margin-bottom: 0.375rem;
        }
        .search-banner p {
            font-size: 0.9375rem;
            font-weight: 700;
            opacity: 0.85;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .footer { text-align: center; padding: 3rem 1.5rem; color: #94a3b8; font-size: 0.875rem; border-top: 1px solid #e2e8f0; margin-top: 4rem; }

        /* ===== Statistics Styles ===== */
        .main-card {
            background: white; border-radius: 1rem; padding: 2rem 2.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 4px 12px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.04); margin-bottom: 1.5rem;
        }
        .main-card-title {
            font-size: clamp(1.25rem, 3vw, 1.625rem); font-weight: 800; color: #0f172a;
            margin-bottom: 0.25rem; display: flex; align-items: center; gap: 0.5rem;
        }
        .main-card-line {
            height: 3px; background: linear-gradient(90deg, #00b4d8, #0077b6);
            border-radius: 999px; margin-bottom: 1.5rem;
        }
        .stat-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(13rem, 1fr));
            gap: 1.25rem; margin-bottom: 1.5rem;
        }
        .stat-card {
            border-radius: 1rem;
            padding: 1.5rem 1.25rem;
            text-align: center;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .stat-card.kuota { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .stat-card.total { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        .stat-card.aktif { background: linear-gradient(135deg, #10b981, #047857); }
        .stat-card.cabut { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .stat-label {
            font-size: 0.75rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.05em; opacity: 0.9; margin-bottom: 0.375rem;
        }
        .stat-value { font-size: 2.25rem; font-weight: 800; line-height: 1.1; margin-bottom: 0.25rem; }
        .stat-sub { font-size: 0.75rem; opacity: 0.85; }
        
        .section-card {
            background: white; border-radius: 1rem; padding: 1.75rem 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 4px 12px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.04); margin-bottom: 2rem;
        }
        .section-title { font-size: 1.125rem; font-weight: 800; color: #0f172a; margin-bottom: 0.375rem; }
        .section-desc { font-size: 0.875rem; color: #64748b; margin-bottom: 1.25rem; }

        .bar-chart { display: flex; flex-direction: column; gap: 0.875rem; }
        .bar-row { display: flex; align-items: center; gap: 0.75rem; }
        .bar-label { min-width: 8rem; text-align: right; font-size: 0.8125rem; font-weight: 700; color: #334155; white-space: nowrap; }
        .bar-track { flex: 1; height: 2rem; background: #e2e8f0; border-radius: 0.375rem; overflow: hidden; position: relative; }
        .bar-fill {
            height: 100%; border-radius: 0.375rem; display: flex; align-items: center;
            padding-left: 0.75rem; font-size: 0.75rem; font-weight: 700; color: white;
            white-space: nowrap; min-width: fit-content; transition: width 0.6s ease;
        }
        .bar-fill.c1 { background: linear-gradient(90deg, #f59e0b, #eab308); }
        .bar-fill.c2 { background: linear-gradient(90deg, #0077b6, #00b4d8); }
        .bar-fill.c3 { background: linear-gradient(90deg, #22c55e, #16a34a); }
        .bar-fill.c4 { background: linear-gradient(90deg, #ef4444, #dc2626); }
        .bar-fill.c5 { background: linear-gradient(90deg, #8b5cf6, #7c3aed); }
    </style>
    @livewireStyles
</head>
<body class="theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    @include('frontend.partials.header')

    <div class="page-content">
        <div class="search-banner">
            <h1>JURNAL SPMB</h1>
            <h2>{{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : 'SMP NEGERI 3 KEDUNGREJA' }}</h2>
            <p>PANTAU DAYA TAMPUNG DAN SEBARAN PENDAFTAR SECARA REAL-TIME</p>
        </div>
        <!-- Main Statistics Card -->
        <div class="main-card">
            <h1 class="main-card-title">📊 JURNAL SPMB & Persaingan {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }} {{ date('Y') }}</h1>
            <div class="main-card-line"></div>

            <!-- Stat Cards -->
            <div class="stat-grid">
                <div class="stat-card kuota">
                    <div class="stat-label">Total Daya Tampung</div>
                    <div class="stat-value">{{ number_format($totalDT) }}</div>
                    <div class="stat-sub">Kursi Tersedia</div>
                </div>
                <div class="stat-card total">
                    <div class="stat-label">Total Pendaftar Masuk</div>
                    <div class="stat-value">{{ number_format($totalPendaftarMasuk) }}</div>
                    <div class="stat-sub">Semua Berkas Terdata</div>
                </div>
                <div class="stat-card aktif">
                    <div class="stat-label">Pendaftar Aktif</div>
                    <div class="stat-value">{{ number_format($totalPendaftar) }}</div>
                    <div class="stat-sub">Mengikuti Seleksi</div>
                </div>
                <div class="stat-card cabut">
                    <div class="stat-label">Cabut Berkas</div>
                    <div class="stat-value">{{ number_format($totalWithdrawn) }}</div>
                    <div class="stat-sub">Mengundurkan Diri</div>
                </div>
            </div>
        </div>

        <!-- Distribusi Pendaftar per Jalur -->
        @if($distribusiJalur->count() > 0)
        <div class="section-card">
            <h2 class="section-title">Distribusi Pendaftar Berdasarkan Jalur</h2>
            <p class="section-desc">Lihat bagaimana peserta mendistribusikan pendaftaran mereka di antara jalur utama.</p>

            <div class="bar-chart">
                @php
                    $maxPendaftar = $distribusiJalur->max('pendaftar') ?: 1;
                    $colors = ['c1', 'c2', 'c3', 'c4', 'c5'];
                @endphp
                @foreach($distribusiJalur as $i => $jalur)
                <div class="bar-row">
                    <div class="bar-label">
                        <div class="font-bold">{{ $jalur['nama'] }}</div>
                        <div class="text-[10px] text-slate-400">Kuota: {{ number_format($jalur['kuota']) }} Siswa</div>
                    </div>
                    <div class="bar-track">
                        @php
                            $pendaftar = $jalur['pendaftar'];
                            $kuota = $jalur['kuota'] ?: 1;
                            $fillWidth = ($pendaftar / $maxPendaftar) * 100;
                            // Jika melebihi kuota, warnanya bisa beda atau tetap
                        @endphp
                        <div class="bar-fill {{ $colors[$i % count($colors)] }}" style="width: {{ max($fillWidth, 8) }}%;">
                            {{ number_format($pendaftar) }} Pendaftar ({{ round(($pendaftar/$kuota)*100) }}%)
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div style="margin-bottom: 1.5rem; border-bottom: 2px dashed #e2e8f0; padding-bottom: 1rem;">
            <h2 style="font-size: 1.25rem; font-weight: 800; color: #0f172a;">📋 Detail Sebaran Pendaftar</h2>
        </div>

        @livewire('rekapitulasi-pendaftaran')
    </div>

    <footer class="footer">
        &copy; {{ date('Y') }} {{ get_setting('site_name', 'SPMB') }} - Seluruh data diperbarui secara otomatis.
    </footer>

    @livewireScripts
</body>
</html>
