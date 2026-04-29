<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Pengumuman - Semua Jalur</title>
    <style>
        :root {
            --ink: #0f172a;
            --muted: #475569;
            --line: #cbd5e1;
            --soft: #f8fafc;
            --brand: #166534;
            --brand-soft: #dcfce7;
            --accent: #0f766e;
            --accent-soft: #ccfbf1;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: #e2e8f0;
        }

        .page {
            max-width: 1120px;
            margin: 24px auto;
            background: #fff;
            padding: 28px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.12);
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .toolbar a,
        .toolbar button {
            border: 0;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .toolbar .print-btn {
            background: var(--brand);
            color: #fff;
        }

        .toolbar .back-btn {
            background: #e2e8f0;
            color: var(--ink);
        }

        .hero {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            padding: 18px 20px;
            border: 2px solid var(--accent);
            background: linear-gradient(135deg, var(--accent-soft), #ffffff);
            border-radius: 20px;
            margin-bottom: 16px;
        }

        .hero h1 {
            margin: 0 0 8px;
            font-size: 24px;
        }

        .hero p {
            margin: 0;
            color: var(--muted);
        }

        .hero-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            border: 1px solid rgba(15, 118, 110, 0.24);
            background: #fff;
            font-size: 12px;
            font-weight: 700;
        }

        .summary-card {
            min-width: 200px;
            border: 2px solid var(--brand);
            border-radius: 18px;
            padding: 14px 16px;
            background: linear-gradient(180deg, var(--brand-soft), #fff);
        }

        .summary-card .label {
            margin-bottom: 8px;
        }

        .summary-card .value {
            font-size: 26px;
            font-weight: 800;
            color: var(--brand);
        }

        .section {
            margin-bottom: 14px;
            border: 1px solid var(--line);
            border-radius: 18px;
            overflow: hidden;
        }

        .section-title {
            margin: 0;
            padding: 12px 16px;
            font-size: 15px;
            font-weight: 700;
            background: var(--soft);
            border-bottom: 1px solid var(--line);
        }

        .section-body {
            padding: 12px;
        }

        .stats-grid {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .mini-card {
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 12px 14px;
            background: #fff;
        }

        .mini-card .label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .mini-card .value {
            font-size: 22px;
            font-weight: 800;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 8px 10px;
            border: 1px solid var(--line);
            text-align: left;
            vertical-align: top;
        }

        th {
            background: var(--soft);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
        }

        td.text-center, th.text-center { text-align: center; }
        td.text-right, th.text-right { text-align: right; }

        .footer-note {
            margin-top: 20px;
            font-size: 12px;
            color: #64748b;
            text-align: right;
        }

        @page {
            size: A4 portrait;
            margin: 7mm;
        }

        @media print {
            body { background: #fff; }
            .page {
                margin: 0;
                width: 196mm;
                max-width: 196mm;
                padding: 0;
                box-shadow: none;
            }
            .toolbar { display: none; }
            .hero {
                display: flex;
                flex-direction: row;
                align-items: stretch;
                gap: 10px;
                padding: 12px 14px;
                margin-bottom: 10px;
                border-radius: 14px;
            }
            .section,
            .hero,
            .summary-card,
            .mini-card {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .summary-card {
                min-width: 140px;
                padding: 10px 12px;
                border-radius: 12px;
            }
            .summary-card .value {
                font-size: 22px;
            }
            .hero h1 {
                font-size: 19px;
                margin-bottom: 4px;
            }
            .hero p {
                font-size: 12px;
            }
            .hero-badges {
                gap: 5px;
                margin-top: 8px;
            }
            .badge {
                padding: 4px 8px;
                font-size: 10px;
            }
            .section {
                margin-bottom: 10px;
                border-radius: 12px;
            }
            .section-title {
                padding: 8px 12px;
                font-size: 13px;
            }
            .section-body {
                padding: 8px;
            }
            .stats-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 8px;
            }
            .mini-card {
                border-radius: 10px;
                padding: 8px 10px;
            }
            .mini-card .label {
                font-size: 10px;
            }
            .mini-card .value {
                font-size: 18px;
            }
            table {
                font-size: 10px;
            }
            th, td {
                padding: 5px 6px;
            }
            th {
                font-size: 9px;
            }
            .footer-note {
                margin-top: 10px;
                font-size: 10px;
            }
        }

        @media screen and (max-width: 900px) {
            .page {
                margin: 0;
                padding: 18px;
            }
            .toolbar,
            .hero {
                flex-direction: column;
            }
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
</head>
<body>
<div class="page">
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="back-btn">Kembali</a>
        <button type="button" class="print-btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="hero">
        <div>
            <h1>Pengumuman Hasil Seleksi</h1>
            <p>{{ $selectedSchool?->nama_sekolah ?? 'Sekolah Tidak Diketahui' }} - Seluruh jalur pendaftaran</p>
            <div class="hero-badges">
                <span class="badge">Status Cetak: {{ $selectedStatus === 'reserve' ? 'Cadangan' : 'Diterima' }}</span>
                <span class="badge">Jumlah Jalur: {{ $paths->count() }}</span>
                <span class="badge">Sekolah: {{ $selectedSchool?->nama_sekolah ?? 'Semua Sekolah' }}</span>
                @if($activeYear)
                    <span class="badge">Tahun Ajaran: {{ $activeYear->nama }}</span>
                @endif
            </div>
        </div>
        <div class="summary-card">
            <div class="label">Total Data Dicetak</div>
            <div class="value">{{ $displayedCount }}</div>
        </div>
    </div>

    <section class="section">
        <h2 class="section-title">Ringkasan Seleksi Jalur</h2>
        <div class="section-body">
            <div class="stats-grid">
                <div class="mini-card">
                    <div class="label">Total Masuk Ranking</div>
                    <div class="value">{{ $totalRanked }}</div>
                </div>
                <div class="mini-card">
                    <div class="label">Jumlah Jalur</div>
                    <div class="value">{{ $paths->count() }}</div>
                </div>
                <div class="mini-card">
                    <div class="label">Total Diterima</div>
                    <div class="value">{{ $acceptedCount }}</div>
                </div>
                <div class="mini-card">
                    <div class="label">Total Cadangan</div>
                    <div class="value">{{ $reserveCount }}</div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">Rekap Hasil Seleksi</h2>
        <div class="section-body">
            <table>
                <thead>
                    <tr>
                        <th>Sekolah</th>
                        <th>Jalur</th>
                        <th>Dasar Seleksi</th>
                        <th class="text-center">Kuota</th>
                        <th class="text-center">Diterima</th>
                        <th class="text-center">Cadangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pathReports as $report)
                        <tr>
                            <td>{{ $selectedSchool?->nama_sekolah ?? '-' }}</td>
                            <td>{{ $report['path']->nama }}</td>
                            <td>{{ ucfirst($report['path']->dasar_seleksi) }}</td>
                            <td class="text-center">{{ $report['path']->kuota }}</td>
                            <td class="text-center">{{ $report['accepted_count'] }}</td>
                            <td class="text-center">{{ $report['reserve_count'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    @foreach ($pathReports as $report)
        <section class="section">
            <h2 class="section-title">
                Daftar Peserta {{ $selectedStatus === 'reserve' ? 'Cadangan' : 'Diterima' }} - Jalur {{ $report['path']->nama }}
            </h2>
            <div class="section-body">
                <table>
                    <thead>
                        <tr>
                            <th class="text-center">Ranking</th>
                            <th>No Pendaftaran</th>
                            <th>NISN</th>
                            <th>Nama Lengkap</th>
                            <th class="text-center">Status</th>
                            @if($report['path']->dasar_seleksi === 'nilai')
                                <th class="text-right">Nilai Akhir</th>
                            @else
                                <th class="text-right">Jarak</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($report['students'] as $item)
                            <tr>
                                <td class="text-center">{{ $item['ranking'] }}</td>
                                <td>{{ $item['student']->no_pendaftaran }}</td>
                                <td>{{ $item['student']->nisn }}</td>
                                <td>{{ $item['student']->nama_lengkap }}</td>
                                <td class="text-center">{{ $item['status'] }}</td>
                                @if($report['path']->dasar_seleksi === 'nilai')
                                    <td class="text-right">{{ $item['nilai_akhir'] ?? 'N/A' }}</td>
                                @else
                                    <td class="text-right">{{ $item['jarak_sekolah_meter'] ? $item['jarak_sekolah_meter'] . ' Meter' : 'N/A' }}</td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    Belum ada peserta pada kategori ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endforeach

    <p class="footer-note">Dicetak pada {{ now()->format('d M Y H:i') }}</p>
</div>
</body>
</html>
