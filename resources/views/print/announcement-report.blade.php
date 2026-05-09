<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Hasil Seleksi - {{ $selectedSchool?->nama_sekolah }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.5cm;
        }

        body {
            margin: 0;
            font-family: "Times New Roman", Times, serif;
            color: #000;
            background: #fff;
            line-height: 1.4;
        }

        /* Kop Surat */
        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 4px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-logo {
            width: 80px;
            height: auto;
            margin-right: 20px;
        }

        .kop-text {
            flex: 1;
            text-align: center;
        }

        .kop-text h4 {
            margin: 0;
            font-size: 14px;
            text-transform: uppercase;
            font-weight: normal;
        }

        .kop-text h2 {
            margin: 2px 0;
            font-size: 18px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .kop-text p {
            margin: 2px 0;
            font-size: 11px;
            font-style: italic;
        }

        /* Title */
        .judul-halaman {
            text-align: center;
            margin-bottom: 30px;
        }

        .judul-halaman h1 {
            font-size: 16px;
            text-decoration: underline;
            margin: 0;
            text-transform: uppercase;
        }

        .judul-halaman p {
            margin: 5px 0;
            font-size: 14px;
            font-weight: bold;
        }

        /* Section */
        .section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
            text-transform: uppercase;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        /* Signature Section */
        .ttd-container {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }

        .ttd-box {
            text-align: left;
            width: 250px;
        }

        .ttd-box p {
            margin: 0;
            font-size: 13px;
        }

        .ttd-space {
            height: 80px;
        }

        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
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
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="btn btn-back">Kembali</a>
        <button onclick="window.print()" class="btn btn-print">Cetak Sekarang</button>
    </div>

    <div class="page-content">
        <!-- Kop Surat -->
        <div class="kop-surat">
            @php $logo = get_setting('logo_sekolah'); @endphp
            @if($logo)
                <img src="{{ asset('storage/' . $logo) }}" class="kop-logo" alt="Logo">
            @else
                <div class="kop-logo" style="border: 1px solid #000; display: flex; align-items:center; justify-content:center; font-size: 10px;">LOGO</div>
            @endif
            
            <div class="kop-text">
                <h4>PEMERINTAH KABUPATEN {{ strtoupper(get_setting('kabupaten', '---')) }}</h4>
                <h4>DINAS PENDIDIKAN</h4>
                <h2>{{ strtoupper($selectedSchool?->nama_sekolah ?? get_setting('site_name')) }}</h2>
                <p>{{ get_setting('alamat_sekolah') }}</p>
                <p>Telp: {{ get_setting('telepon_sekolah') }} | Website: {{ get_setting('website_sekolah') }} | Email: {{ get_setting('email_sekolah') }}</p>
            </div>
        </div>

        <!-- Judul -->
        <div class="judul-halaman">
            <h1>PENGUMUMAN HASIL SELEKSI RESMI PPDB</h1>
            <p>Tahun Ajaran {{ $activeYear?->nama ?? date('Y').'/'.(date('Y')+1) }}</p>
            <p>SELURUH JALUR PENDAFTARAN</p>
        </div>

        <!-- Content by Path -->
        @foreach ($pathReports as $report)
            @if($report['students']->count() > 0)
                <div class="section">
                    <div class="section-title">JALUR: {{ $report['path']->nama }}</div>
                    <table>
                        <thead>
                            <tr>
                                <th width="40">NO</th>
                                <th width="120">NO. DAFTAR</th>
                                <th width="100">NISN</th>
                                <th>NAMA LENGKAP</th>
                                <th width="100">ASAL SEKOLAH</th>
                                <th width="100">STATUS</th>
                                @if($report['path']->dasar_seleksi === 'nilai')
                                    <th width="80">SKOR</th>
                                @else
                                    <th width="80">JARAK (M)</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($report['students'] as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center">{{ $item['student']->no_pendaftaran }}</td>
                                    <td class="text-center">{{ $item['student']->nisn }}</td>
                                    <td>{{ strtoupper($item['student']->nama_lengkap) }}</td>
                                    <td>{{ $item['student']->asal_sekolah }}</td>
                                    <td class="text-center" style="font-weight: bold; color: {{ $item['status'] === 'Lulus' ? '#166534' : '#991b1b' }};">
                                        {{ $item['status'] }}
                                    </td>
                                    <td class="text-right">
                                        @if($report['path']->dasar_seleksi === 'nilai')
                                            {{ $item['nilai_akhir'] ?? '-' }}
                                        @else
                                            {{ number_format($item['jarak_sekolah_meter'] ?? 0, 0, ',', '.') }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endforeach

        @if($displayedCount === 0)
            <div style="text-align: center; padding: 40px; border: 1px dashed #ccc;">
                Tidak ada data siswa dengan status {{ $selectedStatus === 'accepted' ? 'Diterima' : 'Ditolak' }}.
            </div>
        @endif

        <!-- Signature Section -->
        <div class="ttd-container">
            <div class="ttd-box">
                <p>{{ get_setting('kabupaten', '---') }}, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
                <p>Kepala Sekolah,</p>
                <div class="ttd-space"></div>
                <p class="ttd-name">{{ get_setting('nama_kepala_sekolah', '..........................................') }}</p>
                <p>NIP. {{ get_setting('nip_kepala_sekolah', '..........................................') }}</p>
            </div>
        </div>

        <div style="margin-top: 50px; font-size: 10px; color: #666; border-top: 1px solid #eee; padding-top: 10px;">
            * Dokumen ini dicetak secara otomatis melalui Sistem Informasi PPDB Digital pada {{ date('d/m/Y H:i') }}.
        </div>
    </div>
</body>
</html>
