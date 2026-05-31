<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pendaftar - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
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
        :root { --primary: {{ get_setting('primary_color', '#6366f1') }}; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f1f5f9;
            color: #1e293b;
        }

        /* ===== Page ===== */
        .page-container {
            max-width: 64rem;
            margin: 0 auto;
            padding: 5rem 1rem 4rem;
        }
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
        .page-title {
            text-align: center;
            font-size: clamp(1.25rem, 3vw, 1.75rem);
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 2rem;
        }

        /* ===== Rekapitulasi Cards (Stat Grid) ===== */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(13rem, 1fr));
            gap: 1.25rem;
            margin-bottom: 2.5rem;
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
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            opacity: 0.9;
            margin-bottom: 0.5rem;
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

        /* ===== Filter Bar ===== */
        .filter-bar {
            display: flex; align-items: center; gap: 1rem;
            justify-content: center; flex-wrap: wrap; margin-bottom: 2rem;
        }
        .filter-select {
            padding: 0.625rem 1rem; border-radius: 0.5rem;
            border: 1px solid #cbd5e1; background: white;
            font-family: inherit; font-size: 0.875rem; color: #334155;
            cursor: pointer; min-width: 14rem; outline: none; transition: border-color 0.2s;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .filter-select:focus { border-color: #0077b6; }

        /* ===== Jalur Section ===== */
        .jalur-section { margin-bottom: 2.5rem; }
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

        /* ===== Pendaftar Table ===== */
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
        
        /* Stylings for Withdrawn / Cabut Berkas Students */
        .ranking-table tbody tr.withdrawn-row td {
            background: #fff5f5;
            color: #991b1b;
        }
        .ranking-table tbody tr.withdrawn-row td.td-nama {
            text-decoration: none;
        }

        .status-badge {
            display: inline-block; padding: 0.2rem 0.625rem; border-radius: 999px;
            font-size: 0.6875rem; font-weight: 700; white-space: nowrap;
        }
        .status-aktif { background: #dcfce7; color: #166534; }
        .status-cabut { background: #fee2e2; color: #991b1b; }

        /* ===== Empty ===== */
        .empty-state {
            text-align: center; padding: 3rem 2rem; color: #94a3b8;
            background: white; border-radius: 1rem; border: 1px solid rgba(0,0,0,0.04);
        }
        .empty-state .emoji { font-size: 2.5rem; margin-bottom: 0.75rem; }
        .empty-state p:nth-child(2) { font-size: 1rem; font-weight: 600; color: #64748b; }
        .empty-state p:nth-child(3) { font-size: 0.875rem; margin-top: 0.25rem; }

        .footer { text-align: center; padding: 1.5rem; font-size: 0.75rem; color: #cbd5e1; }

        /* ===== Pagination Styling ===== */
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1.25rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            font-size: 0.8125rem;
            color: #64748b;
        }
        .pagination-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            border: 1px solid #cbd5e1;
            background: white;
            color: #334155;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            outline: none;
            user-select: none;
        }
        .pagination-btn:hover:not(:disabled) {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
        }
        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background: #f1f5f9;
            color: #94a3b8;
        }
        .pagination-info {
            font-weight: 500;
        }
    </style>
</head>
<body class="theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    <!-- Header -->
    @include('frontend.partials.header')

    <!-- Content -->
    <div class="page-container">
        <div class="search-banner">
            <h1>REKAP PENDAFTARAN SPMB</h1>
            <h2>{{ $selectedSchool->nama_sekolah ?? 'SMP NEGERI 3 KEDUNGREJA' }}</h2>
            <p>TAHUN AJARAN {{ $activeYear->nama ?? '2026/2027' }}</p>
        </div>

        @if($selectedSchool)
            <!-- Rekapitulasi Grid Cards (Premium Style) -->
            <div class="stat-grid">
                <div class="stat-card kuota">
                    <div class="stat-label">Total Daya Tampung</div>
                    <div class="stat-value">{{ number_format($totalKuota) }}</div>
                    <div class="stat-sub">Kursi Tersedia</div>
                </div>
                <div class="stat-card total">
                    <div class="stat-label">Total Pendaftar Masuk</div>
                    <div class="stat-value">{{ number_format($totalPendaftar) }}</div>
                    <div class="stat-sub">Semua Berkas Terdata</div>
                </div>
                <div class="stat-card aktif">
                    <div class="stat-label">Pendaftar Aktif</div>
                    <div class="stat-value">{{ number_format($totalAktif) }}</div>
                    <div class="stat-sub">Mengikuti Seleksi</div>
                </div>
                <div class="stat-card cabut">
                    <div class="stat-label">Cabut Berkas</div>
                    <div class="stat-value">{{ number_format($totalCabut) }}</div>
                    <div class="stat-sub">Mengundurkan Diri</div>
                </div>
            </div>

            <!-- Pilihan Jalur (Filter) -->
            <div class="filter-bar">
                <form method="GET" action="{{ public_url('/data-pendaftar') }}" style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;">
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

            @if($rankingPerJalur->count() > 0)
                {{-- Loop setiap jalur --}}
                @foreach($rankingPerJalur as $item)
                    @php
                        $path = $item['path'];
                        $students = $item['students'];
                    @endphp

                    <div class="jalur-section">
                        <div class="jalur-header">
                            <div class="jalur-title">
                                📊 Daftar Pendaftar — {{ $path->nama }}
                                <span class="jalur-badge">{{ $path->dasar_seleksi === 'jarak' ? '📍 Jarak' : '📝 Nilai' }}</span>
                            </div>
                            <div class="jalur-stats">
                                <span>Daya Tampung: <strong>{{ $path->kuota }}</strong></span>
                                <span>Total Pendaftar: <strong>{{ $students->count() }}</strong></span>
                            </div>
                        </div>

                        @if($students->count() > 0)
                        <div class="table-wrapper">
                            <div class="table-scroll">
                                <table class="ranking-table" id="table-{{ $path->id }}">
                                    <thead>
                                        <tr>
                                            <th style="width:4rem;">No</th>
                                            <th>No. Pendaftaran</th>
                                            <th>Nama Peserta</th>
                                            <th>Asal Sekolah</th>
                                            <th>Jalur</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($students as $idx => $student)
                                            <tr class="{{ $student->status_seleksi === 'withdrawn' ? 'withdrawn-row' : '' }}">
                                                <td><strong>{{ $idx + 1 }}</strong></td>
                                                <td>{{ $student->no_pendaftaran }}</td>
                                                <td class="td-nama">{{ $student->nama_lengkap }}</td>
                                                <td>{{ $student->schoolOfOrigin?->nama ?? '-' }}</td>
                                                <td>{{ $path->nama }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($students->count() > 10)
                            <div class="pagination-container" data-table-id="table-{{ $path->id }}" data-per-page="10">
                                <button type="button" class="pagination-btn prev-btn" disabled>Sebelumnya</button>
                                <span class="pagination-info">Menampilkan 1-10 dari {{ $students->count() }} data (Halaman 1/{{ ceil($students->count() / 10) }})</span>
                                <button type="button" class="pagination-btn next-btn">Selanjutnya</button>
                            </div>
                            @endif
                        </div>
                        @else
                        <div class="empty-state" style="padding: 1.5rem;">
                            <p style="font-size: 0.875rem; font-weight: 600; color: #94a3b8;">Belum ada pendaftar terdaftar untuk jalur ini.</p>
                        </div>
                        @endif
                    </div>
                @endforeach

                {{-- Tabel Cabut Berkas --}}
                @if($withdrawnStudents && $withdrawnStudents->count() > 0)
                    <div class="jalur-section" style="margin-top: 4rem;">
                        <div class="jalur-header" style="border-bottom: 2px solid #ef4444; padding-bottom: 0.5rem; margin-bottom: 1.25rem;">
                            <div class="jalur-title" style="color: #dc2626;">
                                🚫 Daftar Peserta Cabut Berkas (Mengundurkan Diri)
                                <span class="jalur-badge" style="background: #fee2e2; color: #991b1b;">Cabut Berkas</span>
                            </div>
                            <div class="jalur-stats">
                                <span>Total Cabut Berkas: <strong style="color: #dc2626;">{{ $withdrawnStudents->count() }}</strong></span>
                            </div>
                        </div>

                        <div class="table-wrapper" style="border: 1px solid #fca5a5;">
                            <div class="table-scroll">
                                <table class="ranking-table" id="table-withdrawn">
                                    <thead>
                                        <tr style="background: linear-gradient(90deg, #ef4444, #dc2626) !important;">
                                            <th style="width:4rem; background: #dc2626;">No</th>
                                            <th style="background: #dc2626;">No. Pendaftaran</th>
                                            <th style="background: #dc2626;">Nama Peserta</th>
                                            <th style="background: #dc2626;">Asal Sekolah</th>
                                            <th style="background: #dc2626;">Jalur Sebelumnya</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($withdrawnStudents as $idx => $student)
                                            <tr class="withdrawn-row">
                                                <td><strong>{{ $idx + 1 }}</strong></td>
                                                <td>{{ $student->no_pendaftaran }}</td>
                                                <td class="td-nama">{{ $student->nama_lengkap }}</td>
                                                <td>{{ $student->schoolOfOrigin?->nama ?? '-' }}</td>
                                                <td>{{ $student->admissionPath?->nama ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($withdrawnStudents->count() > 10)
                            <div class="pagination-container" data-table-id="table-withdrawn" data-per-page="10" style="background: #fff5f5;">
                                <button type="button" class="pagination-btn prev-btn" disabled>Sebelumnya</button>
                                <span class="pagination-info">Menampilkan 1-10 dari {{ $withdrawnStudents->count() }} data (Halaman 1/{{ ceil($withdrawnStudents->count() / 10) }})</span>
                                <button type="button" class="pagination-btn next-btn">Selanjutnya</button>
                            </div>
                            @endif
                        </div>
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="emoji">📭</div>
                    <p>Belum ada jalur pendaftaran aktif</p>
                    <p>Sekolah ini belum memiliki jalur pendaftaran yang dikonfigurasi.</p>
                </div>
            @endif

        @else
            <div class="empty-state">
                <div class="emoji">👆</div>
                <p>Pilih Sekolah di atas</p>
                <p>Gunakan dropdown di atas untuk memilih sekolah. Data pendaftar lengkap dan kuota akan langsung ditampilkan.</p>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
    </footer>

    <!-- Client-side Pagination Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const paginationContainers = document.querySelectorAll('.pagination-container');
            
            paginationContainers.forEach(container => {
                const tableId = container.getAttribute('data-table-id');
                const perPage = parseInt(container.getAttribute('data-per-page')) || 10;
                const table = document.getElementById(tableId);
                if (!table) return;
                
                const tbody = table.querySelector('tbody');
                if (!tbody) return;
                
                const rows = Array.from(tbody.querySelectorAll('tr'));
                const totalRows = rows.length;
                const totalPages = Math.ceil(totalRows / perPage);
                
                let currentPage = 1;
                
                const prevBtn = container.querySelector('.prev-btn');
                const nextBtn = container.querySelector('.next-btn');
                const infoText = container.querySelector('.pagination-info');
                
                function updateTable() {
                    const start = (currentPage - 1) * perPage;
                    const end = start + perPage;
                    
                    rows.forEach((row, index) => {
                        if (index >= start && index < end) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                    
                    // Update buttons status
                    prevBtn.disabled = currentPage === 1;
                    nextBtn.disabled = currentPage === totalPages;
                    
                    // Update text info
                    const showingStart = totalRows > 0 ? start + 1 : 0;
                    const showingEnd = Math.min(end, totalRows);
                    infoText.textContent = `Menampilkan ${showingStart}-${showingEnd} dari ${totalRows} data (Halaman ${currentPage}/${totalPages})`;
                }
                
                prevBtn.addEventListener('click', function () {
                    if (currentPage > 1) {
                        currentPage--;
                        updateTable();
                    }
                });
                
                nextBtn.addEventListener('click', function () {
                    if (currentPage < totalPages) {
                        currentPage++;
                        updateTable();
                    }
                });
                
                // Initialize
                updateTable();
            });
        });
    </script>
</body>
</html>
