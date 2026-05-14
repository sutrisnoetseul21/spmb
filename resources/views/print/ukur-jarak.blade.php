<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pengukuran Jarak - {{ $measurement->nama_lengkap }}</title>
    <style>
        @page {
            size: A4;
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
            font-size: 11pt;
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
            gap: 8px;
            padding-bottom: 8px;
            border-bottom: 3px double #000;
            margin-bottom: 20px;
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

        /* === JUDUL === */
        .judul {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            margin: 15px 0 10px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* === BIODATA === */
        .biodata {
            margin-bottom: 16px;
            break-inside: avoid;
        }

        .biodata table {
            border-collapse: collapse;
            width: auto;
        }

        .biodata table td {
            padding: 3px 0;
            vertical-align: top;
            font-size: 12pt;
        }

        .biodata table td.label-col {
            width: 160px;
            font-weight: normal;
        }

        .biodata table td.sep-col {
            width: 16px;
            text-align: center;
        }

        .biodata table td.val-col {
            font-weight: normal;
        }

        /* === TTD AREA === */
        .ttd-area {
            margin-top: 15px;
            break-inside: avoid;
        }

        .ttd-row {
            display: flex;
            justify-content: space-between;
        }

        .ttd-col {
            width: 45%;
            text-align: center;
            font-size: 12pt;
        }

        .ttd-col-right {
            width: 45%;
            display: flex;
            justify-content: center;
        }

        .ttd-content-right {
            text-align: left;
            display: inline-block;
        }

        .ttd-col .title, .ttd-content-right .title {
            font-weight: normal;
            margin-bottom: 60px; /* space for signature */
        }

        .ttd-col .name, .ttd-content-right .name {
            font-weight: bold;
            text-decoration: underline;
        }

        .ttd-content-right .nip {
            font-size: 11pt;
            font-weight: normal;
            margin-top: 0px;
        }

        .ttd-content-right .date {
            margin-bottom: 4px;
        }

        /* === LAMPIRAN FOTO === */
        .lampiran {
            margin-top: 20px;
            text-align: center;
            break-inside: avoid;
        }

        .lampiran .lampiran-title {
            font-size: 11pt;
            font-weight: bold;
            text-align: left;
            margin-bottom: 8px;
            text-decoration: underline;
        }

        .lampiran .foto-container {
            width: 100%;
            height: 320px;
            overflow: hidden;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
        }

        .lampiran .foto-container img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        .lampiran .no-foto {
            padding: 40px;
            font-style: italic;
            color: #666;
            font-size: 10pt;
        }

        /* === PRINT === */
        @media print {
            @page {
                size: A4;
                margin: 0; /* Margin fisik kertas diatur oleh CSS @page */
            }

            body {
                background: #fff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .page {
                margin: 0;
                width: 100%;
                min-height: 100%;
                box-shadow: none;
                /* Padding dibiarkan agar tetap mengikuti padding 1.5cm 2cm dari layar */
            }

            .toolbar {
                display: none !important;
            }

            .lampiran .foto-container {
                border: 1px solid #000;
            }
        }
    </style>
</head>
<body>
@php
    $value = fn ($item) => filled($item) ? $item : '';
    
    // Indonesian date
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $today = now();
    $tanggalIndo = $today->day . ' ' . $bulanIndo[$today->month] . ' ' . $today->year;
@endphp

<div class="page">
    <!-- Toolbar -->
    <div class="toolbar">
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('ukur-jarak') }}" class="back-btn">Kembali</a>
        </div>
        <button type="button" class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
    </div>

    <!-- KOP SURAT (dari partial) -->
    @include('print.partials.kop-surat-2logo', ['school' => $school])

    <!-- JUDUL -->
    <div class="judul">BUKTI PENGUKURAN JARAK</div>

    <!-- BIODATA -->
    <div class="biodata">
        <table>
            @if($measurement->registration_code)
            <tr>
                <td class="label-col">ID Jarak</td>
                <td class="sep-col">:</td>
                <td class="val-col"><strong>{{ $measurement->registration_code }}</strong></td>
            </tr>
            @endif
            <tr>
                <td class="label-col">Nama</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $measurement->nama_lengkap }}</td>
            </tr>
            <tr>
                <td class="label-col">NIK</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $measurement->nik ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label-col">NISN</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $measurement->nisn ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label-col">Asal Sekolah</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $measurement->schoolOfOrigin?->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label-col">Hasil Ukur Jarak</td>
                <td class="sep-col">:</td>
                <td class="val-col"><strong>{{ number_format($measurement->jarak_meter, 0, ',', '.') }} Meter</strong></td>
            </tr>
        </table>
    </div>

    <div style="margin: 20px 0; line-height: 1.6; text-align: justify; font-size: 11pt;">
        Menyatakan bahwa ukur jarak yang dilakukan dengan panitia SPMB <strong>{{ $school->nama_sekolah }}</strong>, adalah <strong>BENAR dan TEPAT</strong>, apabila di kemudian hari ternyata data tersebut tidak sesuai / salah maka Saya bersedia menerima sanksi.
    </div>

    <!-- AREA TANDA TANGAN -->
    <div class="ttd-area">
        <div class="ttd-row">
            <div class="ttd-col">
                <br> <!-- Penyeimbang baris tanggal di kanan -->
                <div class="title">Orang Tua / Wali</div>
                <div class="name">..............................</div>
            </div>
            <div class="ttd-col-right">
                <div class="ttd-content-right">
                    <div class="date">{{ $school->kecamatan }}, {{ $tanggalIndo }}</div>
                    <div class="title">Panitia Ukur Jarak</div>
                    <div class="name">{{ $measurement->creator->name ?? '..............................' }}</div>
                    @if($measurement->creator?->nip)
                        <div class="nip">NIP. {{ $measurement->creator->nip }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- LAMPIRAN FOTO BUKTI JARAK -->
    <div class="lampiran">
        <div class="lampiran-title">Lampiran Bukti Pengukuran Jarak :</div>
        <div class="foto-container">
            @if($measurement->bukti_jarak)
                <img src="{{ asset('storage/' . $measurement->bukti_jarak) }}" alt="Bukti Pengukuran Jarak">
            @else
                <div class="no-foto">Belum ada bukti pengukuran jarak yang diunggah.</div>
            @endif
        </div>
    </div>
</div>

<script>
    window.addEventListener('load', function () {
        setTimeout(function () {
            window.print();
        }, 500);
    });
</script>
</body>
</html>
