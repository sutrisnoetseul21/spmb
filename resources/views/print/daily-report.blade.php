<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Harian - {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1cm 1.5cm;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            line-height: 1.15;
            color: #000;
            background: #e2e8f0;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            background: #fff;
            padding: 1.5cm 1.5cm;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            position: relative;
        }

        /* ... existing toolbar styles ... */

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

        .kop-text .line1 {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
            padding: 0;
        }

        .kop-text .line2 {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
            padding: 0;
        }

        .kop-text .line3 {
            font-size: 24pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0;
            margin: 0;
            padding: 0;
            white-space: nowrap;
        }

        .kop-text .line-alamat {
            font-size: 9pt;
            margin: 0;
            padding: 0;
        }

        /* === JUDUL LAPORAN === */
        .judul-laporan {
            text-align: center;
            margin: 10px 0 4px 0;
        }

        .judul-laporan .judul-line {
            font-family: Arial, sans-serif;
            font-size: 12pt;
            font-weight: bold;
            margin: 0;
            padding: 0;
            line-height: 1.15;
        }

        /* === INFO SECTION (tanpa border) === */
        .info-section {
            margin: 8px 0 12px 0;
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
            margin-bottom: 15px;
            border: none;
            overflow: hidden;
        }

        .section-title {
            margin: 0;
            padding: 6px 0;
            font-size: 12pt;
            font-weight: 700;
            font-family: Arial, sans-serif;
            background: transparent;
            border-bottom: 2px solid #000;
        }

        .section-body {
            padding: 10px 0;
        }

        .grid {
            display: grid;
            gap: 10px;
        }

        .grid.cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .path-card {
            border: none;
            overflow: hidden;
            background: transparent;
        }

        .path-card h3 {
            margin: 0;
            padding: 6px 0;
            font-size: 11pt;
            font-weight: bold;
            font-family: Arial, sans-serif;
            background: transparent;
            border-bottom: 2px solid #000;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11pt;
            font-family: Arial, sans-serif;
        }

        table.data-table th,
        table.data-table td {
            padding: 4px 8px;
            border: 1px solid #000;
            text-align: left;
            vertical-align: top;
            font-size: 11pt;
        }

        table.data-table th {
            background: #f8fafc;
            font-size: 11pt;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #475569;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        /* === TTD AREA === */
        .ttd-area {
            margin-top: 20px;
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
            height: 40px;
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

            .path-card {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .grid.cards {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px;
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

        /* === MODAL === */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        .modal {
            background: #fff;
            border-radius: 8px;
            width: 700px;
            max-width: 95%;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14pt;
            font-weight: bold;
            color: #b91c1c;
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .modal-body {
            padding: 20px;
            overflow-y: auto;
            font-family: Arial, sans-serif;
        }
        .modal-body p {
            margin-bottom: 12px;
            font-size: 11pt;
            line-height: 1.5;
        }
        .modal-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .modal-table th, .modal-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
            font-size: 10pt;
        }
        .modal-table th {
            background: #f1f5f9;
        }
        .modal-footer {
            padding: 16px 20px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }
        .btn-modal {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 11pt;
            font-family: Arial, sans-serif;
            text-decoration: none;
        }
        .btn-cancel {
            background: #e2e8f0;
            color: #0f172a;
        }
        .btn-print {
            background: #0f766e;
            color: #fff;
        }
        @media print {
            .modal-overlay { display: none !important; }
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
    @if(isset($outOfRangeStudents) && $outOfRangeStudents->count() > 0)
    <!-- WARNING MODAL -->
    <div id="warningModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Peringatan: Data Diluar Range
            </div>
            <div class="modal-body">
                <p>Ditemukan <strong>{{ $outOfRangeStudents->count() }} siswa</strong> yang belum lengkap datanya atau berada di luar batas range nilai/jarak. Mereka akan masuk kategori "Data Belum Lengkap / Diluar Range".</p>
                <p>Silakan panitia mengecek data siswa berikut:</p>
                <table class="modal-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="30%">Nama Siswa</th>
                            <th width="20%">No. Daftar</th>
                            <th width="20%">Jalur</th>
                            <th width="25%">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($outOfRangeStudents as $idx => $student)
                        <tr>
                            <td style="text-align: center;">{{ $idx + 1 }}</td>
                            <td><strong>{{ $student['nama'] }}</strong></td>
                            <td>{{ $student['no_pendaftaran'] }}</td>
                            <td>{{ $student['jalur'] }}</td>
                            <td><span style="color: #b91c1c; font-weight: bold;">{{ $student['alasan'] }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <p style="margin-top: 15px; font-weight: bold;">Apakah Anda tetap ingin mencetak laporan ini sekarang?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal btn-cancel" onclick="window.history.back()">Batal & Cek Data</button>
                <button type="button" class="btn-modal btn-print" onclick="proceedPrint()">Tetap Cetak</button>
            </div>
        </div>
    </div>
    @endif

    <!-- Toolbar -->
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="back-btn">← Kembali</a>
        <button type="button" class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
    </div>

    <!-- KOP SURAT (dari partial) -->
    @include('print.partials.kop-surat-2logo', ['school' => $school])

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

        </table>
    </div>

    <!-- STATISTIK PENDAFTARAN HARIAN -->
    <section class="section">
        <h2 class="section-title">Statistik Pendaftaran Harian</h2>
        <div class="section-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 25%;">Tanggal</th>
                        @foreach ($paths as $path)
                            <th class="text-center">{{ $path->nama }}</th>
                        @endforeach
                        <th class="text-right" style="width: 15%;">Total</th>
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
                            @if(count($pathData['stats']) > 0)
                            <tfoot>
                                <tr style="background: #f1f5f9; font-weight: bold;">
                                    <td style="font-weight: bold; text-transform: uppercase; letter-spacing: 0.05em;">JUMLAH</td>
                                    <td class="text-right" style="font-weight: bold;">{{ array_sum(array_column($pathData['stats'], 'male_count')) }}</td>
                                    <td class="text-right" style="font-weight: bold;">{{ array_sum(array_column($pathData['stats'], 'female_count')) }}</td>
                                    <td class="text-right" style="font-weight: bold;">{{ array_sum(array_column($pathData['stats'], 'count')) }}</td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- TTD KETUA PANITIA (dari partial) -->
    @include('print.partials.ttd-ketua-panitia', ['school' => $school, 'tanggalCetak' => $tanggalCetak])
</div>

<!-- HALAMAN LAMPIRAN -->
<div class="page" style="page-break-before: always;">
    <div style="margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px;">
        <h3 style="text-align: center; font-size: 14pt; text-transform: uppercase;">LAMPIRAN PENDAFTARAN SPMB</h3>
        <p style="text-align: center; font-size: 11pt; margin-top: 5px;">
            Tanggal: {{ $tanggalIndo }} <br>
            Total Pendaftar: {{ $totalPendaftar }} Siswa
        </p>
    </div>

    @foreach($paths as $index => $path)
        @php
            $students = $studentsPerPath[$path->id] ?? collect();
        @endphp
        <div style="margin-bottom: 30px;">
            <h4 style="margin-bottom: 10px; font-size: 12pt;">{{ $index + 1 }}. {{ $path->nama }}</h4>
            <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 11pt;">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 15%;">No. Pendaftaran</th>
                        <th style="width: 35%;">Nama Peserta</th>
                        <th style="width: 20%;">Asal Sekolah</th>
                        @if($path->dasar_seleksi === 'jarak')
                            <th style="width: 15%; text-align: center;">Jarak</th>
                        @elseif($path->dasar_seleksi === 'nilai')
                            <th style="width: 15%; text-align: center;">Nilai Total</th>
                        @else
                            <th style="width: 15%; text-align: center;">Nilai/Jarak</th>
                        @endif
                        <th style="width: 10%; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $idx => $student)
                        @php
                            $statusLabel = match($student->status_seleksi) {
                                'draft' => 'Draft',
                                'verified' => 'Terverifikasi',
                                'accepted' => 'Diterima',
                                'rejected' => 'Ditolak',
                                'reserve' => 'Cadangan',
                                'withdrawn' => 'Mundur',
                                default => ucfirst($student->status_seleksi),
                            };
                            $jarak = $student->jarak_sekolah_meter ? $student->jarak_sekolah_meter . ' m' : '-';
                        @endphp
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>{{ $student->no_pendaftaran }}</td>
                            <td>{{ $student->nama_lengkap }}</td>
                            <td>{{ $student->schoolOfOrigin->nama ?? '-' }}</td>
                            @if($path->dasar_seleksi === 'jarak')
                                <td class="text-center">{{ $jarak }}</td>
                            @elseif($path->dasar_seleksi === 'nilai')
                                <td class="text-center">{{ $student->grade->skor_akhir ?? '-' }}</td>
                            @else
                                <td class="text-center">-</td>
                            @endif
                            <td class="text-center">{{ $statusLabel }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data pendaftaran di tanggal ini untuk jalur {{ $path->nama }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endforeach
</div>

<script>
    function proceedPrint() {
        var modal = document.getElementById('warningModal');
        if (modal) modal.style.display = 'none';
        window.print();
    }

    window.addEventListener('load', function () {
        @if(isset($outOfRangeStudents) && $outOfRangeStudents->count() > 0)
            // Jangan cetak otomatis, tunggu aksi user di modal
        @else
            setTimeout(function () {
                window.print();
            }, 400);
        @endif
    });
</script>
</body>
</html>
