<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informasi - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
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

        /* ===== Header (sama dengan welcome) ===== */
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

        /* ===== Page Container ===== */
        .page-container {
            max-width: 56rem;
            margin: 0 auto;
            padding: 2rem 1rem 4rem;
        }

        /* Page Title */
        .page-title {
            text-align: center;
            font-size: clamp(1.25rem, 3vw, 1.75rem);
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 2rem;
        }

        /* ===== Section Card ===== */
        .info-section {
            background: white;
            border-radius: 1rem;
            padding: 1.75rem 2rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 4px 12px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.04);
        }
        .section-title {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            font-size: 1.125rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 0.75rem;
        }
        .section-icon {
            display: inline-flex;
            font-size: 1.25rem;
        }
        .section-desc {
            font-size: 0.9375rem;
            line-height: 1.7;
            color: #475569;
            margin-bottom: 1rem;
        }

        /* ===== Jadwal Table ===== */
        .jadwal-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
            border-radius: 0.75rem;
            overflow: hidden;
        }
        .jadwal-table thead th {
            background: linear-gradient(90deg, #00b4d8, #0077b6);
            color: white;
            font-weight: 700;
            text-align: left;
            padding: 0.75rem 1rem;
        }
        .jadwal-table thead th:first-child {
            width: 3.5rem;
            text-align: center;
        }
        .jadwal-table thead th:nth-child(2) {
            width: 65%;
        }
        .jadwal-table thead th:nth-child(3) {
            width: 35%;
        }
        .jadwal-table tbody td {
            padding: 0.625rem 1rem;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        .jadwal-table tbody td:first-child {
            text-align: center;
            font-weight: 700;
            color: #0077b6;
        }
        .jadwal-table tbody tr:last-child td {
            border-bottom: none;
        }
        .jadwal-table tbody tr:hover td {
            background: #f0f9ff;
        }

        /* ===== Prose (Rich Editor Content) ===== */
        .prose h2 {
            font-size: 1.125rem; font-weight: 700; color: #0f172a;
            margin: 1.5rem 0 0.5rem;
        }
        .prose h3 {
            font-size: 1rem; font-weight: 700; color: #1e293b;
            margin: 1.25rem 0 0.375rem;
        }
        .prose p {
            font-size: 0.9375rem; line-height: 1.75; color: #475569;
            margin-bottom: 0.625rem;
        }
        .prose ul {
            list-style: none;
            margin: 0.5rem 0; padding-left: 0;
        }
        .prose ul li {
            font-size: 0.9375rem; line-height: 1.75; color: #475569;
            padding-left: 1.75rem; position: relative; margin-bottom: 0.375rem;
        }
        .prose ul li::before {
            content: '👉';
            position: absolute; left: 0; top: 0;
            font-size: 1.1rem;
        }
        .prose ol {
            margin: 0.5rem 0; padding-left: 0;
            list-style: none; counter-reset: step;
        }
        .prose ol li {
            font-size: 0.9375rem; line-height: 1.75; color: #475569;
            padding-left: 2.25rem; position: relative; margin-bottom: 0.5rem;
            counter-increment: step;
        }
        .prose ol li::before {
            content: counter(step) '.';
            position: absolute; left: 0; top: 0;
            display: inline-flex; align-items: center; justify-content: center;
            width: 1.5rem; height: 1.5rem;
            background: #0077b6; color: white;
            border-radius: 50%; font-size: 0.75rem; font-weight: 700;
            margin-top: 0.15rem;
        }
        .prose strong { font-weight: 700; color: #0f172a; }
        .prose a { color: #0077b6; text-decoration: underline; }
        .prose blockquote {
            border-left: 4px solid #fbbf24; background: #fffbeb;
            padding: 0.875rem 1.25rem; margin: 1rem 0;
            border-radius: 0 0.5rem 0.5rem 0;
            font-size: 0.9375rem; color: #92400e;
        }

        /* ===== Alert/Catatan ===== */
        .info-alert {
            display: flex; gap: 0.75rem; align-items: flex-start;
            background: #fffbeb; border: 1px solid #fde68a;
            border-left: 4px solid #f59e0b;
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            margin-bottom: 1.25rem;
        }
        .info-alert-icon { font-size: 1.25rem; flex-shrink: 0; margin-top: 0.125rem; }
        .info-alert-text { font-size: 0.9375rem; line-height: 1.6; color: #92400e; }
        .info-alert-text strong { color: #78350f; }

        /* ===== CTA ===== */
        .info-cta {
            text-align: center;
            margin-top: 2rem;
        }
        .info-cta p {
            font-size: 0.9375rem; font-weight: 600; color: #0077b6;
            margin-bottom: 0.75rem;
        }
        .info-cta a {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: #22c55e; color: white;
            border-radius: 0.625rem; font-weight: 700;
            font-size: 0.9375rem; text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(34,197,94,0.3);
        }
        .info-cta a:hover { background: #16a34a; transform: translateY(-2px); }

        /* ===== Empty State ===== */
        .empty-state {
            text-align: center; padding: 3rem 2rem; color: #94a3b8;
        }

        /* Footer */
        .footer {
            text-align: center; padding: 1.5rem; font-size: 0.75rem; color: #cbd5e1;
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
        <h1 class="page-title">⭐ {{ get_setting('informasi_judul', 'Informasi Penting SPMB') }} ⭐</h1>

        {{-- ===== 1. Alur dan Jadwal Pendaftaran ===== --}}
        @php 
            $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
            $ppdbSchedule = null;
            if ($activeYear) {
                $ppdbSchedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear->id)
                    ->whereNull('school_info_id')
                    ->first();
            }

            // Gabungkan jadwal dari master dan manual settings
            $finalJadwal = [];
            
            if ($ppdbSchedule) {
                // Tambahkan dari Master Schedule
                if ($ppdbSchedule->tgl_pendaftaran_1) {
                    $tglMulai = $ppdbSchedule->tgl_pendaftaran_1->translatedFormat('d F Y');
                    $tglSelesai = $ppdbSchedule->tgl_pendaftaran_3 ? $ppdbSchedule->tgl_pendaftaran_3->translatedFormat('d F Y') : '';
                    $finalJadwal[] = [
                        'kegiatan' => 'Pendaftaran dan Unggah Berkas Online',
                        'tanggal' => $tglSelesai ? "$tglMulai s.d. $tglSelesai" : $tglMulai
                    ];
                }
                if ($ppdbSchedule->tgl_analisis_mulai) {
                    $tglMulai = $ppdbSchedule->tgl_analisis_mulai->translatedFormat('d F Y');
                    $tglSelesai = $ppdbSchedule->tgl_analisis_selesai ? $ppdbSchedule->tgl_analisis_selesai->translatedFormat('d F Y') : '';
                    $finalJadwal[] = [
                        'kegiatan' => 'Verifikasi dan Analisis Data Pendaftar',
                        'tanggal' => $tglSelesai ? "$tglMulai s.d. $tglSelesai" : $tglMulai
                    ];
                }
                if ($ppdbSchedule->tgl_pengumuman) {
                    $finalJadwal[] = [
                        'kegiatan' => 'Pengumuman Hasil Seleksi',
                        'tanggal' => $ppdbSchedule->tgl_pengumuman->translatedFormat('d F Y')
                    ];
                }
                if ($ppdbSchedule->tgl_daftar_ulang_1) {
                    $tglMulai = $ppdbSchedule->tgl_daftar_ulang_1->translatedFormat('d F Y');
                    $tglSelesai = $ppdbSchedule->tgl_daftar_ulang_2 ? $ppdbSchedule->tgl_daftar_ulang_2->translatedFormat('d F Y') : '';
                    $finalJadwal[] = [
                        'kegiatan' => 'Pendaftaran Ulang Siswa yang Diterima',
                        'tanggal' => $tglSelesai ? "$tglMulai s.d. $tglSelesai" : $tglMulai
                    ];
                }
                if ($ppdbSchedule->tgl_awal_tahun) {
                    $finalJadwal[] = [
                        'kegiatan' => 'Awal Tahun Pelajaran Baru',
                        'tanggal' => $ppdbSchedule->tgl_awal_tahun->translatedFormat('d F Y')
                    ];
                }
            }

            // Jika masih kosong atau ingin ditambah dari manual settings
            $manualJadwal = get_setting_array('info_jadwal');
            if (count($manualJadwal) > 0) {
                foreach($manualJadwal as $row) {
                    $finalJadwal[] = $row;
                }
            }
        @endphp

        @if(count($finalJadwal) > 0)
        <div class="info-section">
            <h2 class="section-title">
                <span class="section-icon">📅</span>
                Alur dan Jadwal Pendaftaran
            </h2>
            <p class="section-desc">Catat tanggal penting berikut agar tidak ketinggalan kesempatan emas untuk mendaftar!</p>
            <table class="jadwal-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kegiatan</th>
                        <th>Tanggal Pelaksanaan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($finalJadwal as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row['kegiatan'] ?? '-' }}</td>
                        <td>{{ $row['tanggal'] ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- ===== 2. Persyaratan Umum ===== --}}
        @if(get_setting('info_persyaratan'))
        <div class="info-section">
            <h2 class="section-title">
                <span class="section-icon">📋</span>
                Persyaratan Umum Calon Peserta Didik Baru
            </h2>
            <div class="prose">
                {!! get_setting('info_persyaratan') !!}
            </div>
        </div>
        @endif

        {{-- ===== 3. Jalur Pendaftaran ===== --}}
        @if(get_setting('info_jalur'))
        <div class="info-section">
            <h2 class="section-title">
                <span class="section-icon">🚏</span>
                Jalur Pendaftaran yang Dibuka
            </h2>
            <div class="prose">
                {!! get_setting('info_jalur') !!}
            </div>
        </div>
        @endif

        {{-- ===== 4. Prosedur Pendaftaran ===== --}}
        @if(get_setting('info_prosedur'))
        <div class="info-section">
            <h2 class="section-title">
                <span class="section-icon">🖥️</span>
                Prosedur Pendaftaran Online
            </h2>
            <div class="prose">
                {!! get_setting('info_prosedur') !!}
            </div>
        </div>
        @endif

        {{-- ===== Catatan Penting ===== --}}
        @if(get_setting('info_catatan'))
        <div class="info-alert">
            <span class="info-alert-icon">⚠️</span>
            <div class="info-alert-text">
                <strong>PENTING:</strong> {{ get_setting('info_catatan') }}
            </div>
        </div>
        @endif

        {{-- ===== CTA ===== --}}
        <div class="info-cta">
            <p>Butuh bantuan atau informasi lebih lanjut? Hubungi layanan pengaduan kami!</p>
            <a href="#">📞 Hubungi Layanan Pengaduan SPMB</a>
        </div>

        {{-- ===== Empty State (jika semua kosong) ===== --}}
        @if(count($finalJadwal) == 0 && !get_setting('info_persyaratan') && !get_setting('info_jalur') && !get_setting('info_prosedur'))
        <div class="info-section">
            <div class="empty-state">
                <p style="font-size: 1rem; font-weight: 600;">Belum ada informasi</p>
                <p style="font-size: 0.875rem; margin-top: 0.25rem;">Konten informasi dapat diatur melalui menu Admin → Pengaturan Aplikasi → Halaman Informasi</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
    </footer>
</body>
</html>
