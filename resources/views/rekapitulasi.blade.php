<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekapitulasi Pendaftaran - {{ get_setting('site_name', 'SPMB') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        .header {
            position: sticky; top: 0; width: 100%; padding: 0.75rem 2rem;
            display: flex; justify-content: space-between; align-items: center;
            z-index: 50; background: linear-gradient(90deg, #00b4d8 0%, #0077b6 100%);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .header-brand { background: white; padding: 0.25rem 0.75rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.75rem; }
        .header-logo { height: 2.5rem; }
        .header-logo-fallback { width: 2.25rem; height: 2.25rem; background: var(--primary); border-radius: 0.5rem; color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .header-title { font-weight: 800; font-size: 1.125rem; color: #0f172a; }
        .nav-link { font-size: 0.875rem; font-weight: 700; color: rgba(255,255,255,0.9); text-decoration: none; margin: 0 0.75rem; transition: color 0.2s; }
        .nav-link:hover { color: white; }
        .admin-link { padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 700; background: #ffcc00; color: #000; text-decoration: none; }
        
        .page-header-rekap {
            text-align: center; padding: 4rem 1.5rem 3rem; background: white; border-bottom: 1px solid #e2e8f0; margin-bottom: 3rem;
        }
        .page-header-rekap h1 { font-size: 2.5rem; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; margin-bottom: 0.5rem; }
        .page-header-rekap p { font-size: 1.125rem; color: #64748b; font-weight: 500; }

        .page-content { padding: 0 1.5rem 5rem; max-width: 64rem; margin: 0 auto; }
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
            display: grid; grid-template-columns: repeat(auto-fit, minmax(11rem, 1fr));
            gap: 1rem; margin-bottom: 1rem;
        }
        .stat-card { border-radius: 0.75rem; padding: 1.25rem 1rem; text-align: center; color: white; }
        .stat-card.dt { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .stat-card.pendaftar { background: linear-gradient(135deg, #0077b6, #00b4d8); }
        .stat-card.rasio { background: linear-gradient(135deg, #0077b6, #0096c7); }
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
<body>
    @include('frontend.partials.header')

    <div class="page-header-rekap">
        <h1>Rekapitulasi Pendaftaran</h1>
        <p>Transparansi data sebaran pendaftar secara real-time</p>
    </div>

    <div class="page-content">
        <!-- Main Statistics Card -->
        <div class="main-card">
            <h1 class="main-card-title">📊 Statistik Pendaftaran & Persaingan {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }} {{ date('Y') }}</h1>
            <div class="main-card-line"></div>

            <!-- Stat Cards -->
            <div class="stat-grid">
                <div class="stat-card dt">
                    <div class="stat-label">Total Daya Tampung (DT)</div>
                    <div class="stat-value">{{ number_format($totalDT) }}</div>
                    <div class="stat-sub">Kursi Tersedia</div>
                </div>
                <div class="stat-card pendaftar">
                    <div class="stat-label">Total Pendaftar Saat Ini</div>
                    <div class="stat-value">{{ number_format($totalPendaftar) }}</div>
                    <div class="stat-sub">Peserta Terverifikasi</div>
                </div>
                <div class="stat-card rasio">
                    <div class="stat-label">Rasio Persaingan</div>
                    <div class="stat-value">{{ $rasioGlobal }} : 1</div>
                    <div class="stat-sub">Pendaftar per Kursi</div>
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
                    <div class="bar-label">{{ $jalur['nama'] }} ({{ $jalur['persen'] }}%)</div>
                    <div class="bar-track">
                        <div class="bar-fill {{ $colors[$i % count($colors)] }}" style="width: {{ $maxPendaftar > 0 ? max(($jalur['pendaftar'] / $maxPendaftar) * 100, 8) : 8 }}%;">
                            {{ number_format($jalur['pendaftar']) }} Pendaftar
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
