<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Cabut Berkas - {{ $student->nama_lengkap }}</title>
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
    $tgl = $student->updated_at;
    $tanggalFormatted = $tgl->day . ' ' . $bulanIndo[$tgl->month] . ' ' . $tgl->year;
    $hariIndo = [
        'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu',
    ];
    $hari = $hariIndo[$tgl->format('l')];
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
        <div class="judul-utama">SURAT KETERANGAN PENCABUTAN BERKAS PENDAFTARAN</div>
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
        <tr>
            <td class="label-cell">Jalur Pendaftaran</td>
            <td class="colon-cell">:</td>
            <td>{{ $student->admissionPath->nama ?? '-' }}</td>
        </tr>
    </table>

    <!-- DATA ORANG TUA -->
    <div class="section-header">B. DATA ORANG TUA / WALI</div>
    <table style="width: 100%; border-collapse: collapse;" class="info-table">
        <tr>
            <td class="label-cell">Nama Ayah</td>
            <td class="colon-cell">:</td>
            <td>{{ $student->parent->nama_ayah ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-cell">Nama Ibu</td>
            <td class="colon-cell">:</td>
            <td>{{ $student->parent->nama_ibu ?? '-' }}</td>
        </tr>
    </table>

    <!-- KETERANGAN PENCABUTAN -->
    <div class="section-header">C. KETERANGAN PENCABUTAN BERKAS</div>
    <table style="width: 100%; border-collapse: collapse;" class="data-table">
        <tr>
            <td style="width: 200px; font-weight: bold;">Tanggal Pencabutan</td>
            <td>{{ $hari }}, {{ $tanggalFormatted }} pukul {{ $tgl->format('H:i') }} WIB</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Status Sebelumnya</td>
            <td style="text-transform: capitalize;">{{ $student->status_seleksi === 'withdrawn' ? 'Aktif Terdaftar' : $student->status_seleksi }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Status Setelah Pencabutan</td>
            <td style="font-weight: bold; color: #dc2626;">Berkas Dicabut</td>
        </tr>
    </table>

    <!-- ALASAN PENCABUTAN -->
    <div class="section-header">D. ALASAN PENCABUTAN BERKAS</div>
    <div style="padding: 12px; border: 1px solid #000; min-height: 70px; font-size: 12pt; line-height: 1.15;">
        {{ $student->alasan_cabut_berkas ?? '-' }}
    </div>

    <!-- PERNYATAAN -->
    <div style="margin-top: 20px; padding: 12px; border: 1px solid #000; background: #fafafa; font-size: 12pt; line-height: 1.15;">
        <p>Yang bertanda tangan di bawah ini menyatakan bahwa pencabutan berkas pendaftaran atas nama siswa tersebut di atas adalah <strong>atas permintaan sendiri / orang tua / wali</strong> dan dilakukan secara sukarela tanpa paksaan dari pihak manapun.</p>
    </div>

    <!-- TTD -->
    <div style="margin-top: 25px;">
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
