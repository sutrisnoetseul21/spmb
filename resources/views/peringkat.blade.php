<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peringkat - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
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

        /* ===== Search Banner ===== */
        .search-banner {
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            border-radius: 1rem;
            padding: 2rem 2.5rem;
            text-align: center;
            margin-bottom: 2rem;
            color: white;
        }
        .search-banner h2 { font-size: 1.375rem; font-weight: 800; margin-bottom: 0.375rem; }
        .search-banner p { font-size: 0.875rem; opacity: 0.9; margin-bottom: 1.25rem; }
        .search-form { display: flex; justify-content: center; gap: 0.75rem; flex-wrap: wrap; }
        .search-input {
            padding: 0.75rem 1.25rem; border-radius: 0.5rem;
            border: 2px solid rgba(255,255,255,0.3); background: white;
            font-family: inherit; font-size: 0.9375rem; color: #0f172a;
            width: 100%; max-width: 22rem; outline: none; transition: border-color 0.2s;
        }
        .search-input:focus { border-color: #fbbf24; }
        .search-input::placeholder { color: #94a3b8; }
        .btn-search {
            padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: none;
            background: #fbbf24; color: #0f172a; font-family: inherit;
            font-size: 0.875rem; font-weight: 700; cursor: pointer;
            text-transform: uppercase; letter-spacing: 0.05em; transition: all 0.2s ease;
        }
        .btn-search:hover { background: #f59e0b; transform: translateY(-1px); }

        /* ===== Filter Bar ===== */
        .filter-bar {
            display: flex; align-items: center; gap: 1rem;
            justify-content: center; flex-wrap: wrap; margin-bottom: 2rem;
        }
        .filter-select {
            padding: 0.5rem 0.75rem; border-radius: 0.5rem;
            border: 1px solid #cbd5e1; background: white;
            font-family: inherit; font-size: 0.875rem; color: #334155;
            cursor: pointer; min-width: 14rem; outline: none; transition: border-color 0.2s;
        }
        .filter-select:focus { border-color: #0077b6; }

        /* ===== Search Result Highlight ===== */
        .search-result-card {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border: 2px solid #f59e0b; border-radius: 0.75rem;
            padding: 1rem 1.5rem; margin-bottom: 1.5rem;
            display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap;
        }
        .sr-rank { font-size: 2rem; font-weight: 800; color: #d97706; min-width: 3.5rem; text-align: center; }
        .sr-info { flex: 1; min-width: 10rem; }
        .sr-name { font-size: 1rem; font-weight: 700; color: #0f172a; }
        .sr-detail { font-size: 0.8125rem; color: #78350f; margin-top: 0.125rem; }
        .sr-status { padding: 0.375rem 1rem; border-radius: 999px; font-size: 0.8125rem; font-weight: 700; }
        .sr-status.diterima { background: #dcfce7; color: #166534; }
        .sr-status.tidak { background: #fee2e2; color: #991b1b; }

        /* ===== Jalur Section ===== */
        .jalur-section { margin-bottom: 2rem; }
        .jalur-header {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.75rem;
        }
        .jalur-title {
            font-size: 1.125rem; font-weight: 800; color: #0077b6;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .jalur-badge {
            display: inline-flex; align-items: center; gap: 0.375rem;
            padding: 0.25rem 0.75rem; border-radius: 999px;
            font-size: 0.75rem; font-weight: 700;
            background: #e0f2fe; color: #0369a1;
        }
        .jalur-stats {
            display: flex; gap: 1rem; font-size: 0.8125rem; color: #64748b;
        }
        .jalur-stats strong { color: #0f172a; }

        /* ===== Ranking Table ===== */
        .table-wrapper {
            background: white; border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 4px 12px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.04); overflow: hidden;
        }
        .table-scroll { overflow-x: auto; }
        .ranking-table { width: 100%; border-collapse: collapse; font-size: 0.8125rem; }
        .ranking-table thead th {
            background: linear-gradient(90deg, #00b4d8, #0077b6);
            color: white; font-weight: 700; text-align: center;
            padding: 0.75rem 0.75rem; white-space: nowrap;
            font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.03em;
        }
        .ranking-table tbody td {
            padding: 0.625rem 0.75rem; border-bottom: 1px solid #e2e8f0;
            text-align: center; color: #334155; vertical-align: middle;
        }
        .ranking-table tbody td.td-nama { text-align: left; font-weight: 500; }
        .ranking-table tbody tr:last-child td { border-bottom: none; }
        .ranking-table tbody tr:hover td { background: #f0f9ff; }
        .ranking-table tbody tr.highlight-row td { background: #fef3c7; font-weight: 700; color: #92400e; }
        .ranking-table tbody tr.batas-row td {
            background: #fef3c7; text-align: center; font-weight: 800;
            color: #92400e; font-size: 0.75rem; padding: 0.5rem;
            border-top: 2px solid #f59e0b; border-bottom: 2px solid #f59e0b;
        }
        .status-badge {
            display: inline-block; padding: 0.2rem 0.625rem; border-radius: 999px;
            font-size: 0.6875rem; font-weight: 700; white-space: nowrap;
        }
        .status-diterima { background: #dcfce7; color: #166534; }
        .status-tidak { background: #fee2e2; color: #991b1b; }

        /* ===== Update Info ===== */
        .update-info {
            background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 0.75rem;
            padding: 1rem 1.5rem; text-align: center; margin: 2rem 0;
        }
        .update-info p { font-size: 0.875rem; color: #065f46; }
        .update-info strong { color: #064e3b; }

        /* ===== CTA ===== */
        .cta-section {
            text-align: center; margin-top: 2rem;
            padding-top: 1.5rem; border-top: 1px dashed #cbd5e1;
        }
        .cta-section p { font-size: 0.9375rem; font-weight: 700; color: #334155; margin-bottom: 0.75rem; }
        .cta-section a {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.75rem 1.75rem;
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            color: white; border-radius: 0.625rem; font-weight: 700;
            font-size: 0.9375rem; text-decoration: none; transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(0,119,182,0.3);
        }
        .cta-section a:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,119,182,0.4); }

        /* ===== Empty ===== */
        .empty-state {
            text-align: center; padding: 3rem 2rem; color: #94a3b8;
            background: white; border-radius: 1rem; border: 1px solid rgba(0,0,0,0.04);
        }
        .empty-state .emoji { font-size: 2.5rem; margin-bottom: 0.75rem; }
        .empty-state p:nth-child(2) { font-size: 1rem; font-weight: 600; color: #64748b; }
        .empty-state p:nth-child(3) { font-size: 0.875rem; margin-top: 0.25rem; }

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
        <h1 class="page-title">🏆 Pantau Posisi Anda: Peringkat Pendaftaran Real-Time</h1>

        <!-- Search Banner -->
        <div class="search-banner">
            <h2>🔍 Cek Peringkat Pribadi Anda di Sekolah Pilihan!</h2>
            <p>Masukkan Nomor Pendaftaran (atau NIK) Anda untuk melihat posisi persaingan saat ini.</p>
            <form class="search-form" method="GET" action="{{ public_url('/peringkat') }}">
                @if(request('sekolah'))<input type="hidden" name="sekolah" value="{{ request('sekolah') }}">@endif
                <input type="text" name="cari" class="search-input" placeholder="Masukkan Nomor Pendaftaran Anda" value="{{ request('cari') }}">
                <button type="submit" class="btn-search">CEK SEKARANG</button>
            </form>
        </div>

        {{-- Search Result --}}
        @if(isset($searchResult) && $searchResult)
        <div class="search-result-card">
            <div class="sr-rank">#{{ $searchResult['student']->ranking }}</div>
            <div class="sr-info">
                <div class="sr-name">{{ $searchResult['student']->nama_lengkap }}</div>
                <div class="sr-detail">
                    {{ $searchResult['student']->no_pendaftaran }} · {{ $searchResult['path']->nama }} ·
                    @if($searchResult['path']->dasar_seleksi === 'jarak')
                        {{ $searchResult['student']->jarak_sekolah_meter ? number_format($searchResult['student']->jarak_sekolah_meter) . ' m' : 'N/A' }}
                    @else
                        Skor: {{ $searchResult['student']->skor_akhir ?? 'N/A' }}
                    @endif
                </div>
            </div>
            <span class="sr-status {{ $searchResult['student']->status_kuota === 'Diterima' ? 'diterima' : 'tidak' }}">
                {{ $searchResult['student']->status_kuota }}
            </span>
        </div>
        @elseif(request('cari') && request('sekolah'))
        <div class="search-result-card" style="border-color: #ef4444; background: linear-gradient(135deg, #fee2e2, #fecaca);">
            <div class="sr-rank" style="color: #dc2626;">✕</div>
            <div class="sr-info">
                <div class="sr-name" style="color: #991b1b;">Nomor Pendaftaran "{{ request('cari') }}" tidak ditemukan</div>
                <div class="sr-detail">Pastikan nomor pendaftaran sudah benar dan sekolah yang dipilih sudah sesuai.</div>
            </div>
        </div>
        @endif

        <!-- Filter: Pilih Sekolah & Jalur -->
        <div class="filter-bar">
            <form method="GET" action="{{ public_url('/peringkat') }}" style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;">
                @if(request('cari'))<input type="hidden" name="cari" value="{{ request('cari') }}">@endif
                @if(isset($currentSchool) && $currentSchool)
                    {{-- Mode per-sekolah: dropdown disabled, tampilkan nama sekolah --}}
                    <select class="filter-select" disabled style="opacity: 0.7; cursor: not-allowed;">
                        <option selected>{{ $currentSchool->nama_sekolah }}</option>
                    </select>
                @else
                    {{-- Mode global: dropdown aktif --}}
                    <select name="sekolah" class="filter-select" onchange="var j=this.form.querySelector('[name=jalur]'); if(j) j.value=''; this.form.submit();">
                        <option value="">-- Pilih Sekolah --</option>
                        @foreach($schools as $school)
                        <option value="{{ $school->id }}" {{ request('sekolah') == $school->id ? 'selected' : '' }}>{{ $school->nama_sekolah }}</option>
                        @endforeach
                    </select>
                @endif
                @if($paths->count() > 0)
                <select name="jalur" class="filter-select" onchange="this.form.submit();">
                    <option value="">Semua Jalur</option>
                    @foreach($paths as $p)
                    <option value="{{ $p->id }}" {{ request('jalur') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
                @endif
            </form>
        </div>

        @if($selectedSchool && $rankingPerJalur->count() > 0)

            {{-- Loop setiap jalur --}}
            @foreach($rankingPerJalur as $item)
                @php
                    $path = $item['path'];
                    $students = $item['students'];
                @endphp

                <div class="jalur-section">
                    <div class="jalur-header">
                        <div class="jalur-title">
                            📊 Daftar Peringkat — {{ $path->nama }}
                            <span class="jalur-badge">{{ $path->dasar_seleksi === 'jarak' ? '📍 Jarak' : '📝 Nilai' }}</span>
                        </div>
                        <div class="jalur-stats">
                            <span>Kuota: <strong>{{ $path->kuota }}</strong></span>
                            <span>Pendaftar: <strong>{{ $students->count() }}</strong></span>
                        </div>
                    </div>

                    @if($students->count() > 0)
                    <div class="table-wrapper">
                        <div class="table-scroll">
                            <table class="ranking-table">
                                <thead>
                                    <tr>
                                        <th style="width:4rem;">Peringkat</th>
                                        <th>Nama Peserta</th>
                                        <th>No. Pendaftaran</th>
                                        <th>{{ $path->dasar_seleksi === 'jarak' ? 'Skor Jarak' : 'Skor Nilai' }}</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $batasInserted = false; @endphp
                                    @foreach($students as $student)
                                        @if(!$batasInserted && $student->ranking > $path->kuota)
                                            <tr class="batas-row">
                                                <td colspan="5">--- BATAS AMAN KUOTA DITERIMA (PERINGKAT {{ $path->kuota }}) ---</td>
                                            </tr>
                                            @php $batasInserted = true; @endphp
                                        @endif
                                        <tr class="{{ (isset($searchResult) && $searchResult && $searchResult['student']->id === $student->id) ? 'highlight-row' : '' }}">
                                            <td><strong>{{ $student->ranking }}</strong></td>
                                            <td class="td-nama">{{ $student->nama_lengkap }}</td>
                                            <td>{{ $student->no_pendaftaran }}</td>
                                            <td>
                                                @if($path->dasar_seleksi === 'jarak')
                                                    {{ $student->jarak_sekolah_meter ? number_format($student->jarak_sekolah_meter) . ' m' : 'N/A' }}
                                                @else
                                                    {{ $student->skor_akhir ?? 'N/A' }}
                                                @endif
                                            </td>
                                            <td>
                                                @if($student->ranking <= $path->kuota)
                                                    <span class="status-badge status-diterima">Diterima</span>
                                                @else
                                                    <span class="status-badge status-tidak">Tidak Diterima</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @else
                    <div class="empty-state" style="padding: 1.5rem;">
                        <p style="font-size: 0.875rem; font-weight: 600; color: #94a3b8;">Belum ada pendaftar terverifikasi untuk jalur ini.</p>
                    </div>
                    @endif
                </div>
            @endforeach

            <!-- Update Info -->
            <div class="update-info">
                <p><strong>UPDATE TERAKHIR:</strong> {{ now()->translatedFormat('d F Y') }}, Pukul {{ now()->format('H:i') }} WIB. Data diperbarui setiap 10 menit.</p>
                <p>Menampilkan data peringkat <strong>{{ $selectedSchool->nama_sekolah }}</strong> untuk {{ $rankingPerJalur->count() }} jalur pendaftaran.</p>
            </div>

        @elseif($selectedSchool && $rankingPerJalur->count() === 0)
            <div class="empty-state">
                <div class="emoji">📭</div>
                <p>Belum ada jalur pendaftaran aktif</p>
                <p>Sekolah ini belum memiliki jalur pendaftaran yang dikonfigurasi.</p>
            </div>

        @elseif(!request('sekolah'))
            <div class="empty-state">
                <div class="emoji">👆</div>
                <p>Pilih Sekolah di atas</p>
                <p>Gunakan dropdown di atas untuk memilih sekolah. Semua jalur pendaftaran akan langsung ditampilkan.</p>
            </div>
        @endif

        <!-- CTA -->
        <div class="cta-section">
            <p>Proses seleksi masih berjalan. Tetap pantau peringkat Anda dan jangan lupa siapkan berkas Daftar Ulang!</p>
            <a href="{{ public_url('/informasi') }}">📄 Lihat Jadwal Penting Lagi</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
    </footer>
</body>
</html>
