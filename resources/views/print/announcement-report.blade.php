<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Hasil Seleksi Resmi PPDB</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.5cm 2cm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.15;
            color: #000;
            background: #e2e8f0; /* Latar belakang abu-abu di web */
        }

        .container {
            width: 210mm; /* Standar Lebar A4 */
            min-height: 297mm;
            margin: 30px auto;
            padding: 1.5cm 2cm;
            background: #fff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            box-sizing: border-box;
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

        .judul-halaman {
            text-align: center;
            margin-bottom: 25px;
        }
        .judul-halaman h1 {
            font-size: 14pt;
            text-decoration: none;
            margin: 0;
            text-transform: uppercase;
            font-weight: bold;
            line-height: 1.2;
        }
        .judul-halaman p {
            margin: 5px 0;
            font-weight: bold;
        }

        /* Toolbar for Browser View */
        .toolbar {
            background: #f8fafc;
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            gap: 10px;
            justify-content: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }
        .btn-print { background: #0f172a; color: #fff; }
        .btn-back { background: #e2e8f0; color: #475569; }

        @media print {
            .toolbar { display: none; }
            body { background: #fff; padding: 0; }
            .container { 
                width: 100%; 
                margin: 0; 
                padding: 0; 
                box-shadow: none; 
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('dashboard-panitia') }}" class="btn btn-back">Beranda</a>
        <button onclick="window.print()" class="btn btn-print">Cetak Sekarang</button>
    </div>

    <div class="container">
        <!-- 1. Kop Surat -->
        @include('print.partials.kop-surat-2logo', ['school' => $selectedSchool])

        <!-- Judul -->
        <div class="judul-halaman">
            <h1>PENGUMUMAN</h1>
            <h1>SELEKSI PENERIMAAN MURID BARU (SPMB)</h1>
            <h1>{{ strtoupper($selectedSchool?->nama_sekolah ?? 'SMP NEGERI 3 KEDUNGREJA') }} TAHUN PELAJARAN {{ $activeYear?->nama ?? date('Y').'/'.(date('Y')+1) }}</h1>
        </div>

        <!-- 2. Daya Tampung (Boxes) -->
        @include('print.partials.daya-tampung-pengumuman', ['stats' => $stats])

        <!-- 3. Statistik Per Jalur -->
        @include('print.partials.kuota-jalur-pengumuman', ['pathReports' => $pathReports, 'stats' => $stats])

        <div style="font-weight: bold; margin-bottom: 8px; text-transform: uppercase; font-size: 12pt;">C. RINCIAN HASIL SELEKSI PER JALUR</div>

        <!-- 4. Daftar Peringkat/Siswa Per Jalur -->
        @include('print.partials.peringkat-pengumuman', ['pathReports' => $pathReports])

        <!-- 5. Tanda Tangan Gabungan (KS & Panitia) -->
        @include('print.partials.ttd-ks-panitia', ['school' => $selectedSchool, 'tanggalCetak' => $tanggalCetak])

        <div style="margin-top: 30px; font-size: 9pt; color: #666; font-style: italic;">
            * Dokumen ini merupakan pengumuman resmi hasil seleksi PPDB Digital yang telah diverifikasi oleh Panitia.
        </div>
    </div>
</body>
</html>
