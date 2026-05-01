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
        :root { 
            --primary: {{ get_setting('primary_color', '#0077b6') }}; 
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text-main);
            line-height: 1.5;
        }

        /* ===== Header (Consistent) ===== */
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
            background: linear-gradient(135deg, var(--primary), #00b4d8);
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

        /* ===== Page Container ===== */
        .page-container {
            max-width: 72rem;
            margin: 0 auto;
            padding: 3rem 1.5rem 5rem;
        }

        /* ===== Section Title ===== */
        .section-header {
            text-align: center;
            margin-bottom: 3.5rem;
        }
        .page-badge {
            display: inline-block;
            padding: 0.5rem 1.25rem;
            background: rgba(0, 119, 182, 0.1);
            color: var(--primary);
            border-radius: 2rem;
            font-size: 0.875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
        }
        .page-title {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        /* ===== Summary Grid ===== */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .summary-card {
            background: white;
            padding: 2rem;
            border-radius: 1.25rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 10px 15px -3px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.04);
            transition: transform 0.3s ease;
        }
        .summary-card:hover {
            transform: translateY(-5px);
        }
        .summary-icon {
            width: 4rem; height: 4rem;
            border-radius: 1rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            background: #f1f5f9;
        }
        .card-blue .summary-icon { background: #e0f2fe; color: #0369a1; }
        .card-purple .summary-icon { background: #f3e8ff; color: #7e22ce; }
        
        .summary-info h3 { font-size: 0.875rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.25rem; }
        .summary-info .value { font-size: 2rem; font-weight: 800; color: var(--text-main); }
        .summary-info .unit { font-size: 1rem; font-weight: 600; color: var(--text-muted); margin-left: 0.25rem; }

        /* ===== Path Grid ===== */
        .path-grid-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem;
        }
        .path-grid-header h2 { font-size: 1.25rem; font-weight: 800; color: #0f172a; }
        
        .path-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            margin-bottom: 3.5rem;
        }
        @media (min-width: 768px) {
            .path-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        .path-card {
            background: white;
            border-radius: 1.25rem;
            overflow: hidden;
            display: flex; flex-direction: column;
            border: 1px solid rgba(0,0,0,0.04);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .path-card:hover {
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.05);
            transform: scale(1.02);
        }
        .path-accent { height: 6px; width: 100%; }
        .path-content { padding: 1.75rem; flex-grow: 1; display: flex; flex-direction: column; }
        .path-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.25rem; }
        .path-icon { font-size: 1.75rem; }
        .path-percent { 
            padding: 0.25rem 0.75rem; border-radius: 1rem; 
            font-size: 0.75rem; font-weight: 700;
        }

        .path-title { font-size: 1.125rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.5rem; }
        .path-quota { margin-top: auto; display: flex; align-items: baseline; gap: 0.375rem; }
        .path-quota .num { font-size: 2.25rem; font-weight: 800; }
        .path-quota .label { font-size: 0.875rem; font-weight: 600; color: var(--text-muted); }

        /* Path Colors */
        .color-zonasi .path-accent { background: #3b82f6; }
        .color-zonasi .path-percent { background: #dbeafe; color: #1e40af; }
        .color-zonasi .num { color: #1e40af; }

        .color-afirmasi .path-accent { background: #ef4444; }
        .color-afirmasi .path-percent { background: #fee2e2; color: #991b1b; }
        .color-afirmasi .num { color: #991b1b; }

        .color-prestasi .path-accent { background: #10b981; }
        .color-prestasi .path-percent { background: #d1fae5; color: #065f46; }
        .color-prestasi .num { color: #065f46; }

        .color-perpindahan .path-accent { background: #f59e0b; }
        .color-perpindahan .path-percent { background: #fef3c7; color: #92400e; }
        .color-perpindahan .num { color: #92400e; }

        .color-other .path-accent { background: #6366f1; }
        .color-other .path-percent { background: #e0e7ff; color: #3730a3; }
        .color-other .num { color: #3730a3; }

        /* ===== Catatan Box ===== */
        .info-box {
            background: #f1f5f9;
            border-radius: 1.25rem;
            padding: 2rem;
            border: 1px solid #e2e8f0;
        }
        .info-box h3 {
            font-size: 1rem; font-weight: 800; color: #0f172a;
            margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;
        }
        .info-box ul { list-style: none; }
        .info-box li {
            font-size: 0.875rem; line-height: 1.7; color: #475569;
            padding-left: 1.5rem; position: relative; margin-bottom: 0.75rem;
        }
        .info-box li::before {
            content: '•'; position: absolute; left: 0.5rem; color: var(--primary); font-weight: 900;
        }

        /* ===== CTA ===== */
        .cta-box {
            text-align: center; margin-top: 4rem;
            background: linear-gradient(135deg, #1e293b, #0f172a);
            padding: 3rem 2rem; border-radius: 1.5rem; color: white;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }
        .cta-box h2 { font-size: 1.5rem; font-weight: 800; margin-bottom: 0.75rem; }
        .cta-box p { font-size: 1rem; opacity: 0.8; margin-bottom: 1.5rem; }
        .cta-btn {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.875rem 2rem; background: #ffcc00; color: #000;
            border-radius: 0.75rem; font-weight: 800; text-decoration: none;
            transition: all 0.2s ease;
        }
        .cta-btn:hover { background: #ffbb00; transform: translateY(-2px); }

        /* Empty State */
        .empty-state { text-align: center; padding: 5rem 2rem; }
        
        .footer { text-align: center; padding: 2rem; font-size: 0.875rem; color: #94a3b8; }
    </style>
</head>
<body>
    @include('frontend.partials.header')

    <div class="page-container">
        @php
            $school = $schools->first();
            $paths = $school ? $school->admissionPaths : collect();
        @endphp

        @if($school)
        <div class="section-header">
            <h1 class="page-title">Kuota dan Daya Tampung</h1>
            <p style="font-size: 1.25rem; font-weight: 700; color: var(--primary); margin-top: 0.5rem;">Seleksi Penerimaan Murid Baru (SPMB)</p>
            <p style="font-size: 1.125rem; font-weight: 800; color: #0f172a; margin-top: 0.25rem;">{{ $school->nama_sekolah }}</p>
            <p style="font-size: 1rem; font-weight: 600; color: var(--text-muted); margin-top: 0.25rem;">Tahun Pelajaran {{ $activeYear->nama }}</p>
        </div>

        <!-- Summary Section -->
        <div class="summary-grid">
            <div class="summary-card card-blue">
                <div class="summary-icon">👥</div>
                <div class="summary-info">
                    <h3>Total Daya Tampung</h3>
                    <div class="value">{{ $school->daya_tampung }}<span class="unit">Siswa</span></div>
                </div>
            </div>
            <div class="summary-card card-purple">
                <div class="summary-icon">🏫</div>
                <div class="summary-info">
                    <h3>Rombongan Belajar</h3>
                    <div class="value">{{ $school->daya_tampung > 0 ? ceil($school->daya_tampung / 32) : 0 }}<span class="unit">Kelas</span></div>
                </div>
            </div>
        </div>

        <!-- Detail Path Section -->
        <div class="path-grid-header">
            <h2>Rincian Kuota Per Jalur</h2>
        </div>

        <div class="path-grid">
            @foreach($paths as $path)
                @php
                    $colorClass = 'color-other';
                    $icon = '📌';
                    $nameLower = strtolower($path->nama);
                    
                    if (str_contains($nameLower, 'zonasi')) { $colorClass = 'color-zonasi'; $icon = '📍'; }
                    elseif (str_contains($nameLower, 'afirmasi')) { $colorClass = 'color-afirmasi'; $icon = '🤝'; }
                    elseif (str_contains($nameLower, 'prestasi')) { $colorClass = 'color-prestasi'; $icon = '🏆'; }
                    elseif (str_contains($nameLower, 'pindah') || str_contains($nameLower, 'perpindahan')) { $colorClass = 'color-perpindahan'; $icon = '🚚'; }
                @endphp
                <div class="path-card {{ $colorClass }}">
                    <div class="path-accent"></div>
                    <div class="path-content">
                        <div class="path-header">
                            <span class="path-icon">{{ $icon }}</span>
                            @php
                                $percent = $path->kuota_persen ?: ($school->daya_tampung > 0 ? round(($path->kuota / $school->daya_tampung) * 100) : 0);
                            @endphp
                            <span class="path-percent">{{ $percent }}%</span>
                        </div>
                        <h3 class="path-title">{{ $path->nama }}</h3>
                        <div class="path-quota">
                            <span class="num">{{ $path->kuota }}</span>
                            <span class="label">Siswa</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <h3><span>ℹ️</span> Catatan Penting Mengenai Kuota:</h3>
            <ul>
                <li>Jumlah kuota Prestasi, Afirmasi, dan Pindah Tugas dihitung berdasarkan pembulatan ke bawah.</li>
                <li>Sisa kuota dari Jalur Prestasi, Afirmasi, dan Pindah Tugas (jika tidak terpenuhi) akan dialihkan ke kuota <strong>"Jalur Zonasi"</strong>.</li>
                <li>Daya Tampung per kelas (Rombongan Belajar) ditetapkan maksimal <strong>32 siswa</strong> per kelas.</li>
                <li>Data di atas adalah kuota awal pendaftaran sebelum proses analisis dan perpindahan sisa kuota.</li>
            </ul>
        </div>

        @else
        <div class="empty-state">
            <div style="font-size: 4rem; margin-bottom: 1rem;">📭</div>
            <h2>Belum Ada Data Kuota</h2>
            <p style="color: var(--text-muted);">Data kuota sekolah untuk tahun pelajaran ini belum tersedia atau belum dikonfigurasi oleh admin.</p>
        </div>
        @endif

        <div class="cta-box">
            <h2>Siap Melakukan Pendaftaran?</h2>
            <p>Pastikan Anda telah memahami persyaratan dan alur pendaftaran sebelum memulai.</p>
            <a href="{{ public_url('/peringkat') }}" class="cta-btn">
                <span>🏆</span>
                <span>LIHAT PERINGKAT SAAT INI</span>
            </a>
        </div>
    </div>

    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
    </footer>
</body>
</html>
