<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rekapitulasi Total - {{ $selectedSchool?->nama_sekolah ?? 'Semua Sekolah' }}</title>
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

        /* ... existing toolbar and hero styles ... */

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
            .hero {
                display: flex;
                flex-direction: row;
                align-items: stretch;
                gap: 10px;
                padding: 12px 14px;
                margin-bottom: 10px;
                border-radius: 14px;
            }
            .grid.cards {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px;
            }
            .hero,
            .summary-card,
            .path-card {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .summary-card {
                min-width: 140px;
                padding: 10px 12px;
                border-radius: 12px;
            }
            .summary-card .value {
                font-size: 22px;
            }
            .hero h1 {
                font-size: 19px;
                margin-bottom: 4px;
            }
            .hero p {
                font-size: 12px;
            }
            .hero-badges {
                gap: 5px;
                margin-top: 8px;
            }
            .badge {
                padding: 4px 8px;
                font-size: 10px;
            }
            .section {
                margin-bottom: 10px;
                border-radius: 12px;
            }
            .section-title {
                padding: 8px 12px;
                font-size: 13px;
            }
            .section-body {
                padding: 8px;
            }
            .path-card {
                margin-bottom: 0;
                border-radius: 10px;
            }
            .path-card h3 {
                padding: 8px 10px;
                font-size: 12px;
            }
            table {
                font-size: 10px;
            }
            th, td {
                padding: 5px 6px;
            }
            th {
                font-size: 9px;
            }
            .footer-note {
                margin-top: 10px;
                font-size: 10px;
            }
        }

        @media screen and (max-width: 900px) {
            .page {
                margin: 0;
                padding: 18px;
            }
            .toolbar,
            .hero {
                flex-direction: column;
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

    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="back-btn">Kembali</a>
        <button type="button" class="print-btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <!-- KOP SURAT -->
    @include('print.partials.kop-surat-2logo', ['school' => $selectedSchool])

    <!-- JUDUL LAPORAN -->
    <div class="judul-laporan" style="text-align: center; margin-bottom: 20px;">
        <div class="judul-line" style="font-family: Arial, sans-serif; font-size: 14pt; font-weight: bold; line-height: 1.5;">REKAPITULASI TOTAL PENDAFTARAN SPMB</div>
        <div class="judul-line" style="font-family: Arial, sans-serif; font-size: 14pt; font-weight: bold; line-height: 1.5;">{{ strtoupper($selectedSchool?->nama_sekolah ?? 'SEKOLAH') }}</div>
    </div>

    <!-- SUMMARY SECTION -->
    <section class="section" style="margin-bottom: 20px; border: none; overflow: hidden;">
        <h2 class="section-title" style="margin: 0; padding: 6px 0; font-size: 12pt; font-weight: 700; background: transparent; border-bottom: 2px solid #000;">Statistik Pendaftaran Harian Per Jalur</h2>
        <div class="section-body" style="padding: 10px 0;">
            <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 11pt; font-family: Arial, sans-serif;">
                <thead>
                    <tr>
                        <th style="padding: 6px 10px; border: 1px solid #000; text-align: left; width: 10%;">Urutan</th>
                        <th style="padding: 6px 10px; border: 1px solid #000; text-align: left; width: 25%;">Tanggal</th>
                        @foreach ($paths as $path)
                            <th class="text-center" style="padding: 6px 10px; border: 1px solid #000; text-align: center;">{{ $path->nama }}</th>
                        @endforeach
                        <th class="text-right" style="padding: 6px 10px; border: 1px solid #000; text-align: right; width: 15%;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dailyStats as $stat)
                        <tr>
                            <td style="padding: 6px 10px; border: 1px solid #000; font-size: 11pt;">{{ $stat['hari'] }}</td>
                            <td style="padding: 6px 10px; border: 1px solid #000; font-size: 11pt;">{{ $stat['tanggal'] }}</td>
                            @foreach ($paths as $path)
                                <td class="text-center" style="padding: 6px 10px; border: 1px solid #000; font-size: 11pt; text-align: center;">{{ $stat['paths'][$path->id] ?? 0 }}</td>
                            @endforeach
                            <td class="text-right" style="padding: 6px 10px; border: 1px solid #000; font-size: 11pt; text-align: right;"><strong>{{ $stat['total_hari_ini'] }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $paths->count() + 3 }}" style="padding: 6px 10px; border: 1px solid #000; font-size: 11pt;">Belum ada data pendaftaran.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr style="font-weight: bold;">
                        <td colspan="2" style="padding: 8px 10px; border: 1px solid #000; font-size: 11pt; text-align: center;">TOTAL KESELURUHAN</td>
                        @foreach ($paths as $path)
                            <td class="text-center" style="padding: 8px 10px; border: 1px solid #000; font-size: 11pt; text-align: center;">{{ $pathGrandTotals[$path->id] ?? 0 }}</td>
                        @endforeach
                        <td class="text-right" style="padding: 8px 10px; border: 1px solid #000; font-size: 11pt; text-align: right;">{{ $totalPendaftar }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <section class="section" style="margin-bottom: 20px; border: none; overflow: hidden;">
        <h2 class="section-title" style="margin: 0; padding: 6px 0; font-size: 12pt; font-weight: 700; background: transparent; border-bottom: 2px solid #000;">Rincian Per Jalur (Akumulasi)</h2>
        <div class="section-body" style="padding: 10px 0;">
            <div class="grid cards" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                @foreach ($pathStats as $pathData)
                    <div class="path-card" style="border: none; overflow: hidden; background: transparent;">
                        <h3 style="margin: 0; padding: 6px 0; font-size: 11pt; font-weight: bold; background: transparent; border-bottom: 2px solid #000;">{{ $pathData['path']->nama }}</h3>
                        <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 11pt;">
                            <thead>
                                <tr>
                                    <th style="padding: 5px 8px; border: 1px solid #000; text-align: left; font-size: 11pt;">
                                        @if ($pathData['type'] === 'jarak')
                                            Range Jarak
                                        @elseif ($pathData['type'] === 'nilai')
                                            Range Nilai
                                        @else
                                            Keterangan
                                        @endif
                                    </th>
                                    <th class="text-right" style="padding: 5px 8px; border: 1px solid #000; text-align: right; font-size: 11pt;">L</th>
                                    <th class="text-right" style="padding: 5px 8px; border: 1px solid #000; text-align: right; font-size: 11pt;">P</th>
                                    <th class="text-right" style="padding: 5px 8px; border: 1px solid #000; text-align: right; font-size: 11pt;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pathData['stats'] as $stat)
                                    <tr>
                                        <td style="padding: 5px 8px; border: 1px solid #000; font-size: 11pt;">{{ $stat['name'] }}</td>
                                        <td class="text-right" style="padding: 5px 8px; border: 1px solid #000; font-size: 11pt; text-align: right;">{{ $stat['male_count'] }}</td>
                                        <td class="text-right" style="padding: 5px 8px; border: 1px solid #000; font-size: 11pt; text-align: right;">{{ $stat['female_count'] }}</td>
                                        <td class="text-right" style="padding: 5px 8px; border: 1px solid #000; font-size: 11pt; text-align: right;">{{ $stat['count'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="padding: 5px 8px; border: 1px solid #000; font-size: 11pt;">Belum ada data pendaftaran.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if(count($pathData['stats']) > 0)
                            <tfoot>
                                <tr style="background: #f1f5f9; font-weight: bold;">
                                    <td style="padding: 5px 8px; border: 1px solid #000; font-size: 11pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.05em;">JUMLAH</td>
                                    <td class="text-right" style="padding: 5px 8px; border: 1px solid #000; font-size: 11pt; font-weight: bold; text-align: right;">{{ array_sum(array_column($pathData['stats'], 'male_count')) }}</td>
                                    <td class="text-right" style="padding: 5px 8px; border: 1px solid #000; font-size: 11pt; font-weight: bold; text-align: right;">{{ array_sum(array_column($pathData['stats'], 'female_count')) }}</td>
                                    <td class="text-right" style="padding: 5px 8px; border: 1px solid #000; font-size: 11pt; font-weight: bold; text-align: right;">{{ array_sum(array_column($pathData['stats'], 'count')) }}</td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @php
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $today = now();
        $tanggalCetak = $today->day . ' ' . $bulanIndo[$today->month] . ' ' . $today->year;
        $waktuCetak = $today->format('H:i');
    @endphp

    <!-- TTD KETUA PANITIA -->
    @include('print.partials.ttd-ketua-panitia', ['school' => $selectedSchool, 'tanggalCetak' => $tanggalCetak])
</div>

<!-- HALAMAN LAMPIRAN -->
<div class="page" style="page-break-before: always;">
    <div style="margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px;">
        <h3 style="text-align: center; font-size: 14pt; font-family: Arial, sans-serif; font-weight: bold; text-transform: uppercase; margin: 0;">LAMPIRAN PENDAFTARAN SPMB (REKAPITULASI TOTAL)</h3>
        <p style="text-align: center; font-size: 11pt; font-family: Arial, sans-serif; margin-top: 5px;">
            Total Keseluruhan Pendaftar: {{ $totalPendaftar }} Siswa
        </p>
    </div>

    @foreach($paths as $index => $path)
        @php
            $students = $studentsPerPath[$path->id] ?? collect();
        @endphp
        <div style="margin-bottom: 30px;">
            <h4 style="margin-bottom: 10px; font-size: 12pt; font-family: Arial, sans-serif;">{{ $index + 1 }}. {{ $path->nama }}</h4>
            <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 11pt; font-family: Arial, sans-serif;">
                <thead>
                    <tr>
                        <th style="width: 5%; padding: 6px 8px; border: 1px solid #000; text-align: left;">No</th>
                        <th style="width: 15%; padding: 6px 8px; border: 1px solid #000; text-align: left;">No. Pendaftaran</th>
                        <th style="width: 35%; padding: 6px 8px; border: 1px solid #000; text-align: left;">Nama Peserta</th>
                        <th style="width: 20%; padding: 6px 8px; border: 1px solid #000; text-align: left;">Asal Sekolah</th>
                        @if($path->dasar_seleksi === 'jarak')
                            <th style="width: 15%; padding: 6px 8px; border: 1px solid #000; text-align: center;">Jarak</th>
                        @elseif($path->dasar_seleksi === 'nilai')
                            <th style="width: 15%; padding: 6px 8px; border: 1px solid #000; text-align: center;">Nilai Total</th>
                        @else
                            <th style="width: 15%; padding: 6px 8px; border: 1px solid #000; text-align: center;">Nilai/Jarak</th>
                        @endif
                        <th style="width: 10%; padding: 6px 8px; border: 1px solid #000; text-align: center;">Status</th>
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
                            <td style="padding: 6px 8px; border: 1px solid #000; text-align: center; font-size: 11pt;">{{ $idx + 1 }}</td>
                            <td style="padding: 6px 8px; border: 1px solid #000; font-size: 11pt;">{{ $student->no_pendaftaran }}</td>
                            <td style="padding: 6px 8px; border: 1px solid #000; font-size: 11pt;">{{ $student->nama_lengkap }}</td>
                            <td style="padding: 6px 8px; border: 1px solid #000; font-size: 11pt;">{{ $student->schoolOfOrigin->nama ?? '-' }}</td>
                            @if($path->dasar_seleksi === 'jarak')
                                <td style="padding: 6px 8px; border: 1px solid #000; text-align: center; font-size: 11pt;">{{ $jarak }}</td>
                            @elseif($path->dasar_seleksi === 'nilai')
                                <td style="padding: 6px 8px; border: 1px solid #000; text-align: center; font-size: 11pt;">{{ $student->grade->skor_akhir ?? '-' }}</td>
                            @else
                                <td style="padding: 6px 8px; border: 1px solid #000; text-align: center; font-size: 11pt;">-</td>
                            @endif
                            <td style="padding: 6px 8px; border: 1px solid #000; text-align: center; font-size: 11pt;">{{ $statusLabel }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 6px 8px; border: 1px solid #000; text-align: center; font-size: 11pt;">Belum ada data pendaftaran untuk jalur {{ $path->nama }}.</td>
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
