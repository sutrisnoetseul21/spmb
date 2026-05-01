<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Statistik - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --primary: {{ get_setting('primary_color', '#6366f1') }}; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f1f5f9;
            color: #1e293b;
        }

        /* ===== Header ===== */
        .header {
            position: sticky; top: 0; width: 100%;
            padding: 0.75rem 2rem;
            display: flex; justify-content: space-between; align-items: center;
            z-index: 50;
            background: linear-gradient(90deg, #00b4d8 0%, #0077b6 100%);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .header-brand {
            display: flex; align-items: center; gap: 0.75rem;
            background: white; padding: 0.25rem 0.75rem; border-radius: 0.5rem;
        }
        .header-logo { height: 2.5rem; width: auto; }
        .header-logo-fallback {
            height: 2.25rem; width: 2.25rem;
            background: linear-gradient(135deg, var(--primary), color-mix(in srgb, var(--primary) 70%, #8b5cf6));
            border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 0.875rem; color: white;
        }
        .header-title { font-weight: 800; font-size: 1.125rem; color: #0f172a; }
        .admin-link {
            display: flex; align-items: center; gap: 0.375rem;
            padding: 0.5rem 1.25rem; border-radius: 0.5rem;
            font-size: 0.875rem; font-weight: 700; color: #000;
            background: #ffcc00; text-decoration: none;
            transition: all 0.2s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .admin-link:hover { background: #e6b800; transform: translateY(-1px); }
        .header-nav { display: none; gap: 1.5rem; align-items: center; }
        @media (min-width: 768px) { .header-nav { display: flex; } }
        .nav-link {
            font-size: 0.875rem; font-weight: 700;
            color: rgba(255,255,255,0.9); text-decoration: none;
            transition: color 0.2s ease;
        }
        .nav-link:hover { color: white; }

        /* ===== Page ===== */
        .page-container {
            max-width: 64rem;
            margin: 0 auto;
            padding: 2rem 1rem 4rem;
        }

        /* ===== Main Card ===== */
        .main-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem 2.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 4px 12px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.04);
            margin-bottom: 1.5rem;
        }
        .main-card-title {
            font-size: clamp(1.25rem, 3vw, 1.625rem);
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .main-card-line {
            height: 3px;
            background: linear-gradient(90deg, #00b4d8, #0077b6);
            border-radius: 999px;
            margin-bottom: 1.5rem;
        }

        /* ===== Stat Cards ===== */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(11rem, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            border-radius: 0.75rem;
            padding: 1.25rem 1rem;
            text-align: center;
            color: white;
        }
        .stat-card.dt { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .stat-card.pendaftar { background: linear-gradient(135deg, #0077b6, #00b4d8); }
        .stat-card.rasio { background: linear-gradient(135deg, #0077b6, #0096c7); }
        .stat-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            opacity: 0.9;
            margin-bottom: 0.375rem;
        }
        .stat-value {
            font-size: 2.25rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 0.25rem;
        }
        .stat-sub {
            font-size: 0.75rem;
            opacity: 0.85;
        }

        /* ===== Distribusi Section ===== */
        .section-card {
            background: white;
            border-radius: 1rem;
            padding: 1.75rem 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 4px 12px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.04);
            margin-bottom: 1.5rem;
        }
        .section-title {
            font-size: 1.125rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 0.375rem;
        }
        .section-desc {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 1.25rem;
        }

        /* Bar Chart */
        .bar-chart { display: flex; flex-direction: column; gap: 0.875rem; }
        .bar-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .bar-label {
            min-width: 8rem;
            text-align: right;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #334155;
            white-space: nowrap;
        }
        .bar-track {
            flex: 1;
            height: 2rem;
            background: #e2e8f0;
            border-radius: 0.375rem;
            overflow: hidden;
            position: relative;
        }
        .bar-fill {
            height: 100%;
            border-radius: 0.375rem;
            display: flex;
            align-items: center;
            padding-left: 0.75rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
            white-space: nowrap;
            min-width: fit-content;
            transition: width 0.6s ease;
        }
        .bar-fill.c1 { background: linear-gradient(90deg, #f59e0b, #eab308); }
        .bar-fill.c2 { background: linear-gradient(90deg, #0077b6, #00b4d8); }
        .bar-fill.c3 { background: linear-gradient(90deg, #22c55e, #16a34a); }
        .bar-fill.c4 { background: linear-gradient(90deg, #ef4444, #dc2626); }
        .bar-fill.c5 { background: linear-gradient(90deg, #8b5cf6, #7c3aed); }

        /* ===== Top 5 Table ===== */
        .top5-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8125rem;
        }
        .top5-table thead th {
            text-align: left;
            font-size: 0.75rem;
            font-weight: 700;
            color: #64748b;
            padding: 0.5rem 0.75rem;
            border-bottom: 2px solid #e2e8f0;
            white-space: nowrap;
        }
        .top5-table tbody td {
            padding: 0.625rem 0.75rem;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: middle;
        }
        .top5-table tbody tr:last-child td { border-bottom: none; }
        .top5-table tbody tr:hover td { background: #f8fafc; }

        /* Rasio colors */
        .rasio-ketat { color: #dc2626; font-weight: 700; }
        .rasio-sedang { color: #d97706; font-weight: 700; }
        .rasio-longgar { color: #16a34a; font-weight: 700; }

        .status-badge-sm {
            display: inline-block;
            padding: 0.2rem 0.5rem;
            border-radius: 999px;
            font-size: 0.6875rem;
            font-weight: 700;
        }
        .status-terlampaui { background: #fee2e2; color: #991b1b; }
        .status-belum { background: #dcfce7; color: #166534; }

        /* ===== CTA ===== */
        .cta-section {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px dashed #cbd5e1;
        }
        .cta-section p {
            font-size: 0.9375rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 0.75rem;
        }
        .cta-section a {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.75rem 1.75rem;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white; border-radius: 0.625rem; font-weight: 700;
            font-size: 0.9375rem; text-decoration: none;
            text-transform: uppercase; letter-spacing: 0.03em;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(245,158,11,0.3);
        }
        .cta-section a:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(245,158,11,0.4); }

        .footer { text-align: center; padding: 1.5rem; font-size: 0.75rem; color: #cbd5e1; }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-brand">
            @if(get_setting('site_logo'))
                <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" class="header-logo">
            @else
                <div class="header-logo-fallback">S</div>
            @endif
            <span class="header-title">{{ get_setting('site_name', 'SPMB') }}</span>
        </div>
        <nav class="header-nav">
            <a href="{{ public_url('/') }}" class="nav-link">Beranda</a>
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

    <!-- Content -->
    <div class="page-container">
        <!-- Main Title Card -->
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

        <!-- Top 5 Sekolah Terpopuler -->
        @if($top5->count() > 0)
        <div class="section-card">
            <h2 class="section-title">Tingkat Persaingan 5 Sekolah Terpopuler</h2>
            <p class="section-desc">Data persaingan real-time menunjukkan sekolah mana yang paling diminati calon siswa.</p>

            <div style="overflow-x: auto;">
                <table class="top5-table">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Sekolah Tujuan</th>
                            <th>Daya Tampung (Kuota)</th>
                            <th>Total Pendaftar</th>
                            <th>Rasio Persaingan</th>
                            <th>Status Kuota</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($top5 as $i => $s)
                        <tr>
                            <td><strong>{{ $i + 1 }}</strong></td>
                            <td><strong>{{ $s['nama'] }}</strong></td>
                            <td>{{ number_format($s['kuota']) }}</td>
                            <td>{{ number_format($s['pendaftar']) }}</td>
                            <td>
                                @php
                                    $rasioClass = 'rasio-longgar';
                                    $rasioLabel = 'Longgar';
                                    if ($s['rasio'] >= 2) { $rasioClass = 'rasio-ketat'; $rasioLabel = 'Ketat'; }
                                    elseif ($s['rasio'] >= 1.3) { $rasioClass = 'rasio-sedang'; $rasioLabel = 'Sedang'; }
                                @endphp
                                <span class="{{ $rasioClass }}">{{ $s['rasio'] }}:1 ({{ $rasioLabel }})</span>
                            </td>
                            <td>
                                <span class="status-badge-sm {{ $s['status'] === 'Terlampaui' ? 'status-terlampaui' : 'status-belum' }}">
                                    {{ $s['status'] }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- CTA -->
        <div class="cta-section">
            <p>Data ini menunjukkan persaingan yang tinggi. Segera cek posisi peringkat Anda!</p>
            <a href="{{ public_url('/peringkat') }}">🏆 CEK POSISI PERINGKAT SAYA</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
    </footer>
</body>
</html>
