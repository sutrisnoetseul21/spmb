<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Pindah Jalur - {{ $student->nama_lengkap }}</title>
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
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12pt;
            line-height: 1.15;
            color: #000;
            background: #fff;
        }

        .page {
            width: 210mm;
            margin: 0 auto;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 10px;
            background: #f1f5f9;
            border-radius: 8px;
        }

        .toolbar a, .toolbar button {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .print-btn { background: #0f766e; color: white; }
        .back-btn  { background: #e2e8f0; color: #1e293b; }

        /* === KOP SURAT === */
        .kop-surat {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 5px;
            border-bottom: 3px double #000;
            margin-bottom: 10px;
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
            max-width: 100%;
            max-height: 100%;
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

        .section-header {
            font-weight: bold;
            margin-top: 12px;
            margin-bottom: 3px;
            border-bottom: 2px solid #000;
            padding-bottom: 2px;
            font-size: 12pt;
        }

        table.info-table td {
            padding: 4px 0;
            vertical-align: top;
            font-size: 12pt;
        }

        table.data-table th, table.data-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 12pt;
        }

        table.data-table th {
            background: #f2f2f2;
            text-align: center;
        }

        .label-cell  { width: 180px; }
        .colon-cell  { width: 15px; text-align: center; }

        .judul-container {
            text-align: center;
            margin: 14px 0 10px;
            line-height: 1.15;
        }

        .judul-utama {
            font-weight: bold;
            font-size: 12pt;
            text-transform: uppercase;
        }

        .judul-sub {
            font-size: 12pt;
            font-weight: bold;
        }

        @media print {
            html, body { margin: 0 !important; padding: 0 !important; }
            .toolbar    { display: none !important; }
            body        { background: white; }
            .page       { width: 100%; margin: 0; padding: 0; }
        }
    </style>
</head>
<body>

@php
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $tgl = $history->created_at;
    $tanggalFormatted = $tgl->day . ' ' . $bulanIndo[$tgl->month] . ' ' . $tgl->year;
@endphp

<div class="page">
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="back-btn">← Kembali</a>
        <button type="button" class="print-btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <!-- KOP SURAT -->
    @include('print.partials.kop-surat-2logo', ['school' => $school])

    <!-- JUDUL -->
    <div class="judul-container">
        <div class="judul-utama">SURAT KETERANGAN PINDAH JALUR PENDAFTARAN</div>
        <div class="judul-sub">{{ strtoupper($school->nama_sekolah ?? 'NAMA SEKOLAH') }}</div>
        <div style="font-size: 12pt; font-weight: bold; text-transform: uppercase;">Tahun Pelajaran {{ $student->academicYear->nama ?? '-' }}</div>
    </div>

    <!-- DATA SISWA -->
    <div class="section-header">A. DATA CALON PESERTA DIDIK</div>
    <table style="width: 100%; border-collapse: collapse;" class="info-table">
        <tr>
            <td class="label-cell">No. Pendaftaran</td>
            <td class="colon-cell">:</td>
            <td style="font-weight: bold;">{{ $student->no_pendaftaran }}</td>
        </tr>
        <tr>
            <td class="label-cell">Nama Lengkap</td>
            <td class="colon-cell">:</td>
            <td style="font-weight: bold; text-transform: uppercase;">{{ $student->nama_lengkap }}</td>
        </tr>
        <tr>
            <td class="label-cell">NISN</td>
            <td class="colon-cell">:</td>
            <td>{{ $student->nisn }}</td>
        </tr>
        <tr>
            <td class="label-cell">NIK</td>
            <td class="colon-cell">:</td>
            <td>{{ $student->nik }}</td>
        </tr>
        <tr>
            <td class="label-cell">Asal Sekolah</td>
            <td class="colon-cell">:</td>
            <td>{{ $student->schoolOfOrigin->nama ?? '-' }}</td>
        </tr>
    </table>

    <!-- DATA PERPINDAHAN JALUR -->
    <div class="section-header">B. DATA PERPINDAHAN JALUR</div>
    <table style="width: 100%; border-collapse: collapse;" class="data-table">
        <thead>
            <tr>
                <th style="width: 40%;">Keterangan</th>
                <th style="width: 30%;">Jalur Asal</th>
                <th style="width: 30%;">Jalur Tujuan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Nomor Pendaftaran</td>
                <td style="text-align: center;">{{ $history->old_no_pendaftaran ?? '-' }}</td>
                <td style="text-align: center; font-weight: bold; color: #0f5bd7;">{{ $history->new_no_pendaftaran ?? '-' }}</td>
            </tr>
            <tr>
                <td>Nama Jalur Pendaftaran</td>
                <td style="text-align: center;">{{ $history->oldPath->nama ?? '-' }}</td>
                <td style="text-align: center; font-weight: bold; color: #0f5bd7;">{{ $history->newPath->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td>Dasar Seleksi</td>
                <td style="text-align: center; text-transform: capitalize;">{{ $history->oldPath->dasar_seleksi ?? '-' }}</td>
                <td style="text-align: center; text-transform: capitalize; font-weight: bold;">{{ $history->newPath->dasar_seleksi ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <!-- ALASAN PINDAH JALUR -->
    <div class="section-header">C. ALASAN PERPINDAHAN JALUR</div>
    <div style="padding: 10px; border: 1px solid #000; min-height: 60px; font-size: 12pt; line-height: 1.15;">
        {{ $history->alasan }}
    </div>

    <!-- DATA NILAI (Jika relevan) -->
    @if($student->grade && $student->admissionPath?->dasar_seleksi == 'nilai')
    <div class="section-header">D. DATA NILAI (JALUR TUJUAN)</div>
    <table style="width: 100%; border-collapse: collapse;" class="data-table">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th style="text-align: left;">Komponen</th>
                <th style="width: 100px;">Nilai</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">1</td>
                <td>Rata-rata Rapor</td>
                <td style="text-align: center;">{{ $student->grade->rata_rata_rapor ?? '-' }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">2</td>
                <td>Nilai TKA (MTK + Bahasa Indonesia)</td>
                <td style="text-align: center;">{{ $student->grade->nilai_tka ?? '-' }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">3</td>
                <td>Skor Prestasi / Kejuaraan</td>
                <td style="text-align: center;">{{ $student->grade->skor_prestasi ?? '-' }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background: #f9f9f9;">
                <td colspan="2" style="text-align: center;">SKOR AKHIR SELEKSI</td>
                <td style="text-align: center; font-size: 13pt;">{{ $student->grade->skor_akhir ?? '-' }}</td>
            </tr>
        </tfoot>
    </table>
    @elseif($student->admissionPath?->dasar_seleksi == 'jarak')
    <div class="section-header">D. DATA JARAK (JALUR TUJUAN)</div>
    <table style="width: 100%; border-collapse: collapse;" class="data-table">
        <tr>
            <td style="width: 40%;">Jarak Rumah ke Sekolah</td>
            <td style="text-align: center; font-weight: bold; font-size: 13pt;">{{ $student->jarak_sekolah_meter ?? '-' }} Meter</td>
        </tr>
    </table>
    @endif

    <!-- INFO PROSES -->
    <div style="margin-top: 15px; font-size: 10pt; font-style: italic; color: #555;">
        Diproses oleh: <strong>{{ $history->user->name ?? 'Sistem' }}</strong>
        &nbsp;&nbsp;|&nbsp;&nbsp;
        Pada: <strong>{{ $tanggalFormatted }}</strong> pukul {{ $tgl->format('H:i') }} WIB
    </div>

    <!-- TTD -->
    <div style="margin-top: 30px;">
        @include('print.partials.ttd-ortu-anak', ['student' => $student])
    </div>
</div>

<script>
    window.addEventListener('load', function () {
        setTimeout(function () { window.print(); }, 500);
    });
</script>
</body>
</html>
