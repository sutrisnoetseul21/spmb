<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pindah Jalur SPMB</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.5cm 2cm;
        }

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
            width: 210mm;
            min-height: 297mm;
            margin: 24px auto;
            background: #fff;
            padding: 1.5cm 2cm;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.12);
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .toolbar button, .toolbar a {
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-print {
            background: #0f766e;
            color: #fff;
            border: none;
        }

        .btn-back {
            background: #e2e8f0;
            color: #475569;
        }

        /* === KOP SURAT === */
        .kop-surat {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 8px;
            border-bottom: 3px double #000;
            margin-bottom: 20px;
            font-family: "Times New Roman", Times, serif;
        }

        .kop-logo {
            width: 65px;
            height: 90px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .kop-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .kop-text {
            flex: 1;
            text-align: center;
            line-height: 1.15;
        }

        .kop-text .line1, .kop-text .line2 {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop-text .line3 {
            font-size: 24pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0;
            white-space: nowrap;
        }

        .kop-text .line-alamat {
            font-size: 9pt;
            font-family: Arial, sans-serif;
        }

        /* === TTD STYLE === */
        .ttd-area { margin-top: 30px; clear: both; }
        .ttd-right { float: right; text-align: left; width: 250px; font-family: Arial, sans-serif; font-size: 11pt; }
        .ttd-space { height: 60px; }
        .ttd-nama { font-weight: bold; text-decoration: underline; }
        .ttd-nip { font-size: 10pt; margin-top: 2px; }

        @media print {
            body { background: #fff; }
            .page {
                margin: 0;
                width: auto;
                padding: 0;
                box-shadow: none;
            }
            .toolbar { display: none; }
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11pt;
            font-family: Arial, sans-serif;
            margin-bottom: 20px;
            color: #000;
        }

        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 8px;
            color: #000;
        }

        .data-table th {
            background-color: #f1f5f9;
            font-weight: bold;
            text-align: center;
            color: #000;
        }

        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .nowrap { white-space: nowrap; }
    </style>
</head>
<body>
<div class="page">
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="btn-back">Kembali</a>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <!-- KOP SURAT -->
    @include('print.partials.kop-surat-2logo', ['school' => $school])

    @php
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $tahunPelajaran = $activeYear ? $activeYear->nama : date('Y') . '/' . (date('Y') + 1);
        $namaSekolah = $school->nama_sekolah ?? get_setting('site_name', 'SEKOLAH');
    @endphp

    <!-- JUDUL LAPORAN -->
    <div class="judul-laporan" style="text-align: center; margin-bottom: 25px; color: #000;">
        <div style="font-family: Arial, sans-serif; font-size: 14pt; font-weight: bold; line-height: 1.5; text-transform: uppercase;">LAPORAN PINDAH JALUR SPMB</div>
        <div style="font-family: Arial, sans-serif; font-size: 14pt; font-weight: bold; line-height: 1.5; text-transform: uppercase;">{{ $namaSekolah }} TP {{ $tahunPelajaran }}</div>
    </div>

    <h3 style="font-family: Arial, sans-serif; font-size: 12pt; margin-bottom: 10px; border-bottom: 2px solid #000; padding-bottom: 5px; color: #000;">Data Pindah Jalur</h3>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Tanggal</th>
                <th style="width: 25%;">Nama Siswa</th>
                <th style="width: 25%;">No Pendaftaran</th>
                <th style="width: 25%;">Pindah Jalur</th>
            </tr>
        </thead>
        <tbody>
            @forelse($histories as $idx => $history)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="text-center">{{ $history->created_at->locale('id')->isoFormat('D MMMM YYYY') }}</td>
                    <td class="font-bold">{{ $history->student->nama_lengkap ?? '-' }}</td>
                    <td class="nowrap">
                        {{ $history->old_no_pendaftaran }} &#8594; <span class="font-bold">{{ $history->new_no_pendaftaran }}</span>
                    </td>
                    <td class="nowrap">
                        {{ $history->oldPath->nama ?? '-' }} &#8594; <span class="font-bold">{{ $history->newPath->nama ?? '-' }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data riwayat pindah jalur.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @php
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $today = now();
        $tanggalCetak = $today->day . ' ' . $bulanIndo[$today->month] . ' ' . $today->year;
    @endphp

    <!-- TTD KETUA PANITIA -->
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
