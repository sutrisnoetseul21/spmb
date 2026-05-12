<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pengukuran Jarak - {{ $student->nama_lengkap }}</title>
    <style>
        @page {
            size: A4;
            margin: 1.5cm 2cm 2cm 2cm;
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
            line-height: 1.5;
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
            width: 85px;
            height: 85px;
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

        /* === JUDUL === */
        .judul {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            margin: 24px 0 20px 0;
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
            margin-top: 24px;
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
            height: 400px;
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

            .lampiran .foto-container {
                border: 1px solid #000;
            }
        }
    </style>
</head>
<body>
@php
    $value = fn ($item) => filled($item) ? $item : '';
    $logoUrl = $school->logo ? asset('storage/' . $school->logo) : null;
    $doc = $student->documents->where('jenis_dokumen', 'bukti_jarak')->first();
    $docUrl = $doc ? \Illuminate\Support\Facades\Storage::url($doc->file_path) : null;
    $docExt = $doc ? strtolower(pathinfo($doc->file_path, PATHINFO_EXTENSION)) : null;
    $isImage = in_array($docExt, ['jpg', 'jpeg', 'png', 'webp', 'gif']);

    $parentName = $student->parent?->nama_ayah ?? $student->parent?->nama_ibu ?? '';
    $ketuaPanitia = get_setting('ketua_panitia', '');

    $alamatLine1Parts = array_filter([
        $value($school->alamat),
        $value($school->kelurahan) ? 'Desa ' . $value($school->kelurahan) : '',
        $value($school->kecamatan) ? 'Kec. ' . $value($school->kecamatan) : '',
        $value($school->kabupaten_kota) ? 'Kab. ' . $value($school->kabupaten_kota) : '',
        $value($school->provinsi),
    ]);
    $alamatLine1 = implode(', ', $alamatLine1Parts);

    $kontakParts = array_filter([
        $value($school->telepon) ? 'Telp. ' . $value($school->telepon) : '',
        $value($school->website) ? 'Laman: ' . $value($school->website) : '',
        $value($school->email) ? 'Email: ' . $value($school->email) : '',
    ]);
    $alamatLine2 = implode(' | ', $kontakParts);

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
            <a href="{{ route('dashboard-panitia') }}" class="back-btn">Beranda</a>
            <a href="{{ route('ukur-jarak') }}" class="back-btn">Menu Ukur Jarak</a>
        </div>
        <button type="button" class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
    </div>

    <!-- KOP SURAT (dari partial) -->
    @include('print.partials.kop-surat-2logo', ['school' => $school])

    <!-- JUDUL -->
    <div class="judul">BUKTI PENGUKURAN JARAK</div>

    <!-- BIODATA SISWA -->
    <div class="biodata">
        <table>
            <tr>
                <td class="label-col">Nama</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $student->nama_lengkap }}</td>
            </tr>
            @if(filled($student->nik))
            <tr>
                <td class="label-col">NIK</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $student->nik }}</td>
            </tr>
            @endif
            <tr>
                <td class="label-col">NISN</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $value($student->nisn) }}</td>
            </tr>
            <tr>
                <td class="label-col">Asal Sekolah</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $student->schoolOfOrigin?->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label-col">Hasil Ukur Jarak</td>
                <td class="sep-col">:</td>
                <td class="val-col"><strong>{{ number_format($student->jarak_sekolah_meter, 0, ',', '.') }} Meter</strong></td>
            </tr>
        </table>
    </div>

    <!-- AREA TANDA TANGAN -->
    <div class="ttd-area">
        <div class="ttd-row">
            <div class="ttd-col">
                <br>
                <div class="title">Orang Tua / Wali</div>
                <div class="name">{{ filled($parentName) ? $parentName : '..............................' }}</div>
            </div>
            <div class="ttd-col-right">
                <div class="ttd-content-right">
                    <div class="date">Majenang, {{ $tanggalIndo }}</div>
                    <div class="title">Panitia Ukur Jarak</div>
                    <div class="name">{{ $student->createdBy->name ?? '..............................' }}</div>
                    @if($student->createdBy?->nip)
                        <div class="nip">NIP. {{ $student->createdBy->nip }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- LAMPIRAN FOTO BUKTI JARAK -->
    <div class="lampiran">
        <div class="lampiran-title">Lampiran Bukti Pengukuran Jarak :</div>
        <div class="foto-container">
            @if($docUrl && $isImage)
                <img src="{{ $docUrl }}" alt="Bukti Pengukuran Jarak">
            @elseif($docUrl && $docExt === 'pdf')
                <div class="no-foto">
                    Dokumen berupa file PDF — <a href="{{ $docUrl }}" target="_blank">Klik untuk melihat</a>
                </div>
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
        }, 400);
    });
</script>
</body>
</html>
