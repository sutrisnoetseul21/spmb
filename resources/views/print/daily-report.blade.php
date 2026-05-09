<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Harian - {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.5cm 2cm;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            color: #000;
            background: #e2e8f0;
            font-size: 12pt;
            line-height: 1.15;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            background: #fff;
            padding: 1.5cm 2cm;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            position: relative;
        }

        /* Toolbar - only visible on screen */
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
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-family: Arial, sans-serif;
        }

        .toolbar .print-btn {
            background: #0f766e;
            color: #fff;
        }

        .toolbar .back-btn {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* === KOP SURAT === */
        .kop-surat {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 8px;
            border-bottom: 3px double #000;
            margin-bottom: 20px;
        }

        .kop-logo {
            width: 90px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
        }

        .kop-logo img {
            width: 100%;
            height: auto;
            object-fit: contain;
        }

        .kop-text {
            flex: 1;
            text-align: center;
            line-height: 1.15;
        }

        .kop-text .line1 {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
            padding: 0;
        }

        .kop-text .line2 {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
            padding: 0;
        }

        .kop-text .line3 {
            font-size: 24pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
            padding: 0;
        }

        .kop-text .line-alamat {
            font-size: 9pt;
            margin: 0;
            padding: 0;
        }

        /* === JUDUL LAPORAN === */
        .judul-laporan {
            text-align: center;
            margin: 20px 0 4px 0;
        }

        .judul-laporan .judul-line {
            font-family: Arial, sans-serif;
            font-size: 14pt;
            font-weight: bold;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }

        /* === INFO SECTION (tanpa border) === */
        .info-section {
            margin: 16px 0 20px 0;
        }

        .info-section table {
            border-collapse: collapse;
            width: auto;
        }

        .info-section table td {
            padding: 2px 0;
            vertical-align: top;
            font-family: Arial, sans-serif;
            font-size: 12pt;
            border: none;
        }

        .info-section table td.label-col {
            width: 200px;
            font-weight: normal;
        }

        .info-section table td.sep-col {
            width: 16px;
            text-align: center;
        }

        .info-section table td.val-col {
            font-weight: normal;
        }

        /* === DATA SECTIONS === */
        .section {
            margin-bottom: 16px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            overflow: hidden;
        }

        .section-title {
            margin: 0;
            padding: 10px 14px;
            font-size: 12pt;
            font-weight: 700;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            border-bottom: 1px solid #cbd5e1;
        }

        .section-body {
            padding: 12px;
        }

        .grid {
            display: grid;
            gap: 14px;
        }

        .grid.cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .path-card {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            overflow: hidden;
            background: #fff;
        }

        .path-card h3 {
            margin: 0;
            padding: 8px 12px;
            font-size: 11pt;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            border-bottom: 1px solid #cbd5e1;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
            font-family: Arial, sans-serif;
        }

        table.data-table th,
        table.data-table td {
            padding: 6px 10px;
            border: 1px solid #cbd5e1;
            text-align: left;
            vertical-align: top;
        }

        table.data-table th {
            background: #f8fafc;
            font-size: 9pt;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #475569;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        /* === TTD AREA === */
        .ttd-area {
            margin-top: 30px;
        }

        .ttd-right {
            float: right;
            text-align: left;
            width: 250px;
            font-family: Arial, sans-serif;
            font-size: 12pt;
        }

        .ttd-tempat-tanggal {
            margin-bottom: 4px;
        }

        .ttd-jabatan {
            margin-bottom: 0;
        }

        .ttd-space {
            height: 60px;
        }

        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
        }

        .ttd-nip {
            font-size: 10pt;
            margin-top: 2px;
        }

        .footer-note {
            clear: both;
            padding-top: 80px;
            font-size: 9pt;
            font-family: Arial, sans-serif;
            color: #64748b;
            text-align: right;
        }

        /* === PRINT === */
        @media print {
            body {
                background: #fff;
            }

            .page {
                margin: 0;
                padding: 0;
                width: auto;
                min-height: auto;
                box-shadow: none;
            }

            .toolbar {
                display: none !important;
            }

            .section,
            .path-card {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }

        @media screen and (max-width: 900px) {
            .page {
                margin: 0;
                padding: 18px;
                width: auto;
                min-height: auto;
            }
            .grid.cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
@php
    $school = $selectedSchool;

    $parsedDate = \Carbon\Carbon::parse($selectedDate);
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $tanggalIndo = $parsedDate->day . ' ' . $bulanIndo[$parsedDate->month] . ' ' . $parsedDate->year;

    $today = now();
    $tanggalCetak = $today->day . ' ' . $bulanIndo[$today->month] . ' ' . $today->year;

    // Tahun Pelajaran
    $tahunPelajaran = isset($activeYear) && $activeYear ? $activeYear->nama : '-';
@endphp

<div class="page">
    <!-- Toolbar -->
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="back-btn">← Kembali</a>
        <button type="button" class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
    </div>

    <!-- KOP SURAT (dari partial) -->
    @include('print.partials.kop-surat', ['school' => $school])

    <!-- JUDUL LAPORAN -->
    <div class="judul-laporan">
        <div class="judul-line">LAPORAN HARIAN PENDAFTARAN SPMB</div>
        <div class="judul-line">{{ strtoupper($school->nama_sekolah ?? 'SEKOLAH') }} TP {{ $tahunPelajaran }}</div>
    </div>

    <!-- INFO SECTION (tanpa border) -->
    <div class="info-section">
        <table>
            <tr>
                <td class="label-col">Tanggal</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $tanggalIndo }}</td>
            </tr>
            <tr>
                <td class="label-col">Total Pendaftar Hari Ini</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $totalPendaftar }} Siswa</td>
            </tr>
            <tr>
                <td class="label-col">Total Jalur</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $paths->count() }} Jalur</td>
            </tr>
        </table>
    </div>

    <!-- STATISTIK PENDAFTARAN HARIAN -->
    <section class="section">
        <h2 class="section-title">Statistik Pendaftaran Harian</h2>
        <div class="section-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        @foreach ($paths as $path)
                            <th class="text-center">{{ $path->nama }}</th>
                        @endforeach
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dailyStats as $stat)
                        <tr>
                            <td>{{ $stat['tanggal'] }}</td>
                            @foreach ($paths as $path)
                                <td class="text-center">{{ $stat['paths'][$path->id] ?? 0 }}</td>
                            @endforeach
                            <td class="text-right"><strong>{{ $stat['total_hari_ini'] }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- RINCIAN PER JALUR -->
    <section class="section">
        <h2 class="section-title">Rincian Per Jalur</h2>
        <div class="section-body">
            <div class="grid cards">
                @foreach ($pathStats as $pathData)
                    <div class="path-card">
                        <h3>{{ $pathData['path']->nama }}</h3>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>
                                        @if ($pathData['type'] === 'jarak')
                                            Range Jarak
                                        @elseif ($pathData['type'] === 'nilai')
                                            Range Nilai
                                        @else
                                            Keterangan
                                        @endif
                                    </th>
                                    <th class="text-right">L</th>
                                    <th class="text-right">P</th>
                                    <th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pathData['stats'] as $stat)
                                    <tr>
                                        <td>{{ $stat['name'] }}</td>
                                        <td class="text-right">{{ $stat['male_count'] }}</td>
                                        <td class="text-right">{{ $stat['female_count'] }}</td>
                                        <td class="text-right">{{ $stat['count'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">Belum ada data pendaftaran di tanggal ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- TTD KETUA PANITIA (dari partial) -->
    @include('print.partials.ttd-ketua-panitia', ['school' => $school, 'tanggalCetak' => $tanggalCetak])
</div>

<script>
    window.addEventListener('load', function () {
        setTimeout(function () {
            window.print();
        }, 400);
    });
</script>
</body>
</html>
