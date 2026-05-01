<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kuota Pendaftaran - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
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
        .page-title {
            text-align: center;
            font-size: clamp(1.25rem, 3vw, 1.75rem);
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 2rem;
        }

        /* ===== Hero Banner ===== */
        .hero-banner {
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            border-radius: 1rem;
            padding: 2rem 2.5rem;
            text-align: center;
            margin-bottom: 2rem;
            color: white;
        }
        .hero-banner h2 {
            font-size: 1.375rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }
        .hero-banner p {
            font-size: 0.9375rem;
            opacity: 0.9;
            margin-bottom: 1.25rem;
        }
        .hero-banner .btn-outline {
            display: inline-block;
            padding: 0.625rem 1.5rem;
            background: rgba(0,0,0,0.2);
            color: white;
            border: 2px solid rgba(255,255,255,0.5);
            border-radius: 0.5rem;
            font-weight: 700;
            font-size: 0.875rem;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: all 0.2s ease;
        }
        .hero-banner .btn-outline:hover {
            background: rgba(255,255,255,0.15);
            border-color: white;
        }

        /* ===== Table Description ===== */
        .table-desc {
            font-size: 0.9375rem;
            color: #475569;
            text-align: center;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        /* ===== Kuota Table ===== */
        .table-wrapper {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 4px 12px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.04);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        .kuota-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8125rem;
        }
        .kuota-table thead th {
            background: linear-gradient(90deg, #00b4d8, #0077b6);
            color: white;
            font-weight: 700;
            text-align: center;
            padding: 0.625rem 0.5rem;
            white-space: nowrap;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .kuota-table thead th.th-group {
            background: linear-gradient(90deg, #0096c7, #0077b6);
            border-bottom: 2px solid rgba(255,255,255,0.2);
        }
        .kuota-table tbody td {
            padding: 0.625rem 0.75rem;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
            color: #334155;
            vertical-align: middle;
        }
        .kuota-table tbody td.td-nama {
            text-align: left;
            font-weight: 600;
            min-width: 10rem;
        }
        .kuota-table tbody tr:last-child td {
            border-bottom: none;
        }
        .kuota-table tbody tr:hover td {
            background: #f0f9ff;
        }
        .kuota-table .no-col { width: 2.5rem; }

        /* ===== Catatan Box ===== */
        .catatan-box {
            background: white;
            border: 1px solid rgba(0,0,0,0.06);
            border-left: 4px solid #0077b6;
            border-radius: 0.75rem;
            padding: 1.25rem 1.5rem;
            margin-bottom: 2rem;
        }
        .catatan-box h3 {
            font-size: 0.9375rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.625rem;
        }
        .catatan-box ol {
            padding-left: 1.25rem;
            margin: 0;
        }
        .catatan-box li {
            font-size: 0.8125rem;
            line-height: 1.7;
            color: #475569;
            margin-bottom: 0.25rem;
        }

        /* ===== CTA ===== */
        .cta-section {
            text-align: center;
            margin-top: 2rem;
        }
        .cta-section p {
            font-size: 0.9375rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.75rem;
        }
        .cta-section a {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.75rem;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            border-radius: 0.625rem;
            font-weight: 700;
            font-size: 0.9375rem;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(245,158,11,0.3);
        }
        .cta-section a:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(245,158,11,0.4);
        }

        /* ===== Empty ===== */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #94a3b8;
            background: white;
            border-radius: 1rem;
        }
        .empty-state p:first-child {
            font-size: 1.125rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 1.5rem;
            font-size: 0.75rem;
            color: #cbd5e1;
        }

        /* Responsive */
        .table-scroll {
            overflow-x: auto;
        }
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
        <h1 class="page-title">📊 Kuota & Daya Tampung Sekolah {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }} {{ date('Y') }}</h1>

        <!-- Hero Banner -->
        <div class="hero-banner">
            <h2>🔍 Cek Total Kuota yang Tersedia Saat Ini!</h2>
            <p>Lihat statistik daya tampung keseluruhan per jalur sebelum Anda membuat pilihan pendaftaran.</p>
            <a href="#tabel-kuota" class="btn-outline">LIHAT DETAIL KUOTA PER SEKOLAH</a>
        </div>

        @if($schools->count() > 0)
        <!-- Table Description -->
        <p class="table-desc">
            Berikut adalah rincian Daya Tampung (DT) per sekolah berdasarkan Jalur Pendaftaran
            yang disahkan oleh {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Dinas Pendidikan') }}.
        </p>

        <!-- Kuota Table -->
        <div class="table-wrapper" id="tabel-kuota">
            <div class="table-scroll">
                @php
                    // Collect all unique path names across all schools
                    $allPaths = collect();
                    foreach ($schools as $school) {
                        foreach ($school->admissionPaths as $path) {
                            if (!$allPaths->contains('nama', $path->nama)) {
                                $allPaths->push(['nama' => $path->nama, 'kuota_persen' => $path->kuota_persen]);
                            }
                        }
                    }
                @endphp

                <table class="kuota-table">
                    <thead>
                        <tr>
                            <th rowspan="2" class="no-col">No</th>
                            <th rowspan="2">Nama Sekolah</th>
                            <th rowspan="2">Total<br>Kelas</th>
                            <th rowspan="2">Total Daya<br>Tampung (DT)</th>
                            <th colspan="{{ $allPaths->count() }}" class="th-group">Kuota Per Jalur (Berdasarkan Persentase)</th>
                        </tr>
                        <tr>
                            @foreach($allPaths as $path)
                            <th>{{ $path['nama'] }}<br><small>({{ $path['kuota_persen'] ?? '?' }}%)</small></th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($schools as $i => $school)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="td-nama">{{ $school->nama_sekolah }}</td>
                            <td>{{ $school->daya_tampung > 0 ? ceil($school->daya_tampung / 32) : '-' }}</td>
                            <td><strong>{{ $school->daya_tampung ?: '-' }}</strong></td>
                            @foreach($allPaths as $pathInfo)
                                @php
                                    $matchedPath = $school->admissionPaths->firstWhere('nama', $pathInfo['nama']);
                                    $kuota = $matchedPath ? $matchedPath->kuota : '-';
                                @endphp
                                <td>{{ $kuota }}</td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Catatan Box -->
        <div class="catatan-box">
            <h3>ℹ️ Catatan Penting Mengenai Kuota:</h3>
            <ol>
                <li>Jumlah kuota Prestasi, Afirmasi, dan Pindah Tugas dihitung berdasarkan pembulatan ke bawah.</li>
                <li>Sisa kuota dari Jalur Prestasi, Afirmasi, dan Pindah Tugas (jika tidak terpenuhi) akan dialihkan ke kuota <strong>"Jalur Zonasi"</strong>.</li>
                <li>Daya Tampung per kelas (Rombongan Belajar) ditetapkan maksimal <strong>*32 siswa*</strong> per kelas.</li>
                <li>Pastikan Anda memilih jalur sesuai dengan kriteria yang ditetapkan untuk menghindari diskualifikasi.</li>
            </ol>
        </div>

        @else
        <!-- Empty State -->
        <div class="empty-state">
            <p>Belum ada data kuota</p>
            <p style="font-size: 0.875rem;">Data sekolah dan jalur pendaftaran belum dikonfigurasi. Silakan hubungi administrator.</p>
        </div>
        @endif

        <!-- CTA -->
        <div class="cta-section">
            <p>Ingin tahu posisi pendaftar Anda saat ini?</p>
            <a href="#">🏆 CEK PERINGKAT SAAT INI</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
    </footer>
</body>
</html>
