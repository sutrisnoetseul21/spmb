<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peserta Didik Per Sekolah Asal</title>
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
            background: #e2e8f0;
        }

        .container {
            width: 210mm;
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

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11pt;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }

        .school-header {
            background-color: #f8fafc;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12pt;
            margin-top: 25px;
            margin-bottom: 10px;
            padding: 5px 0;
            border-bottom: 2px solid #000;
        }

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
            .container { width: 100%; margin: 0; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="btn btn-back">Kembali</a>
        <button onclick="window.print()" class="btn btn-print">Cetak Sekarang</button>
    </div>

    <div class="container">
        <!-- 1. Kop Surat -->
        @include('print.partials.kop-surat-2logo', ['school' => $selectedSchool])

        <!-- Judul -->
        <div class="judul-halaman">
            <h1>DAFTAR PESERTA DIDIK BARU PER SEKOLAH ASAL</h1>
            <h1>{{ strtoupper($selectedSchool?->nama_sekolah ?? 'SMP NEGERI 3 KEDUNGREJA') }} TAHUN PELAJARAN {{ $activeYear?->nama ?? date('Y').'/'.(date('Y')+1) }}</h1>
        </div>

        <!-- Ringkasan Statistik -->
        <div style="margin-bottom: 20px;">
            <table style="width: 100%; font-size: 11pt;">
                <tr>
                    <td style="background: #f2f2f2; font-weight: bold; width: 50%;">TOTAL PESERTA DIDIK</td>
                    <td style="text-align: center; font-weight: bold;">{{ $stats['total_siswa'] }} SISWA</td>
                </tr>
                <tr>
                    <td style="background: #f2f2f2; font-weight: bold;  ">TOTAL SEKOLAH ASAL (SD/MI)</td>
                    <td style="text-align: center; font-weight: bold;">{{ $stats['total_sekolah'] }} SEKOLAH</td>
                </tr>
            </table>
        </div>

        <!-- Daftar Per Sekolah -->
        @php $noSekolah = 1; @endphp
        @foreach($groupedReport as $namaSekolah => $students)
            <div style="page-break-inside: avoid;">
                <div class="school-header">
                    {{ $noSekolah++ }}. {{ $namaSekolah }} ({{ $students->count() }} SISWA)
                </div>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 5%;">NO</th>
                            <th style="width: 25%;">NO. DAFTAR</th>
                            <th style="width: 40%;">NAMA LENGKAP</th>
                            <th style="width: 20%;">JALUR</th>
                            <th style="width: 10%;">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $student)
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td style="text-align: center;">{{ $student->no_pendaftaran }}</td>
                            <td style="text-align: left;">{{ strtoupper($student->nama_lengkap) }}</td>
                            <td style="text-align: center;">{{ $student->admissionPath?->nama }}</td>
                            <td style="text-align: center; font-weight: bold; color: {{ $student->status_seleksi === 'accepted' ? '#166534' : ($student->status_seleksi === 'rejected' ? '#991b1b' : '#000') }};">
                                {{ $student->status_seleksi === 'accepted' ? 'Diterima' : ($student->status_seleksi === 'rejected' ? 'Tidak Diterima' : 'Verifikasi') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach

        <!-- Tanda Tangan Gabungan -->
        @include('print.partials.ttd-ks-panitia', ['school' => $selectedSchool, 'tanggalCetak' => $tanggalCetak])

        <div style="margin-top: 30px; font-size: 9pt; color: #666; font-style: italic;">
            * Dokumen ini adalah rekapitulasi persebaran sekolah asal pendaftar PPDB.
        </div>
    </div>
</body>
</html>
