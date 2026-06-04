<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran - {{ $student->nama_lengkap }}</title>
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
            font-size: 11pt;
            line-height: 1.0;
            color: #000;
            background: #fff;
        }

        .page {
            width: 210mm;
            padding: 0;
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
        .back-btn { background: #e2e8f0; color: #1e293b; }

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

        /* === JUDUL === */
        .judul-container {
            text-align: center;
            margin: 5px 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        .judul-utama {
            font-weight: bold;
            font-size: 13pt;
            text-transform: uppercase;
        }

        .judul-sub {
            font-size: 11pt;
            font-weight: bold;
            line-height: 1.15;
        }

        .section-header {
            font-weight: bold;
            margin-top: 3px;
            margin-bottom: 1px;
            border-bottom: 2px solid #000;
            padding-bottom: 1px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3px;
        }

        table.info-table td {
            padding: 2px 0;
            vertical-align: top;
            font-size: 11pt;
        }

        table.data-table th, table.data-table td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
            font-size: 11pt;
        }
        table.data-table th {
            background: #f2f2f2;
        }

        .label-cell { width: 180px; }
        .colon-cell { width: 15px; text-align: center; }

        @media print {
            html, body {
                margin: 0 !important;
                padding: 0 !important;
                overflow: hidden;
            }
            .toolbar { display: none !important; }
            body { background: white; }
            .page {
                width: 100%;
                margin: 0;
                padding: 0;
                border: none;
                box-sizing: border-box;
                overflow: hidden;
                height: auto;
                min-height: auto;
            }
            .section-header, 
            table, 
            .judul-container, 
            .kop-surat,
            .data-table,
            .info-table {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>

@php
    $value = fn ($item) => filled($item) ? $item : '..............................';
    $school = $student->schoolInfo;
    
    // Ambil pas foto siswa jika ada
    $pasFotoDoc = $student->documents->firstWhere('jenis_dokumen', 'Pas Foto');
    $pasFotoUrl = $pasFotoDoc ? asset('storage/' . $pasFotoDoc->file_path) : null;
    
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $tglMendaftar = $student->tanggal_mendaftar ?: now();
    $hariIndo = [
        'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
    ];
    $hari = $hariIndo[$tglMendaftar->format('l')];
    $tanggalFormatted = $tglMendaftar->day . ' ' . $bulanIndo[$tglMendaftar->month] . ' ' . $tglMendaftar->year;

    $cleanText = function($text) {
        if (!$text || $text === '-') return '-';
        // 1. Remove prefix like "05) "
        $text = preg_replace('/^\d+\)\s*/', '', $text);
        
        // 2. Handle income format
        if (str_contains($text, 'Rp.')) {
            $text = str_replace('Rp.', '', $text);
            $text = str_replace(['999.999', '999.999'], '1 jt', $text);
            $text = str_replace('.000.000', ' jt', $text);
            $text = str_replace('.000', ' rb', $text);
            $text = str_replace('000.000', ' jt', $text); // fallback for non-dot
            $text = str_replace('000', ' rb', $text);
            
            // "5 jt-20 jt" -> "5-20 jt"
            if (substr_count($text, ' jt') > 1) {
                $text = preg_replace('/ jt(?=.* jt)/', '', $text);
            }
        }
        
        return $text;
    };
@endphp

<div class="page">
    <div class="toolbar">
        <a href="{{ route('dashboard-panitia') }}" class="back-btn">Beranda</a>
        <button type="button" class="print-btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <!-- KOP SURAT -->
    @include('print.partials.kop-surat-2logo', ['school' => $school])

    <!-- JUDUL -->
    <div class="judul-container">
        <div class="judul-utama">FORMULIR PENDAFTARAN SPMB (SISTEM PENERIMAAN MURID BARU)</div>
        <div class="judul-sub">{{ strtoupper($school->nama_sekolah ?? 'SEKOLAH') }} TAHUN PELAJARAN {{ $student->academicYear->nama ?? '2026/2027' }}</div>
    </div>

    <!-- A. INFORMASI PENDAFTARAN -->
    <div class="section-header">A. INFORMASI PENDAFTARAN</div>
    <table class="info-table">
        <tr>
            <td class="label-cell">1. Jalur Pendaftaran</td>
            <td class="colon-cell">:</td>
            <td colspan="4">{{ $student->admissionPath->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-cell">2. No. Pendaftaran</td>
            <td class="colon-cell">:</td>
            <td style="width: 250px;">{{ $student->no_pendaftaran }}</td>
            <td style="width: 50px;">
                @if($student->admissionPath?->dasar_seleksi == 'jarak' || ($student->is_ukur_jarak && !$student->admissionPath))
                    Jarak
                @elseif($student->admissionPath?->dasar_seleksi == 'nilai')
                    Nilai
                @else
                    -
                @endif
            </td>
            <td class="colon-cell">:</td>
            <td>
                @if($student->admissionPath?->dasar_seleksi == 'jarak' || ($student->is_ukur_jarak && !$student->admissionPath))
                    {{ $student->jarak_sekolah_meter }} Meter
                @elseif($student->admissionPath?->dasar_seleksi == 'nilai')
                    {{ $student->grade->skor_akhir ?? '-' }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <td class="label-cell">3. Asal Sekolah</td>
            <td class="colon-cell">:</td>
            <td colspan="4">{{ $student->schoolOfOrigin->nama ?? '-' }}</td>
        </tr>
    </table>

    <!-- B. DATA CALON MURID BARU -->
    <div class="section-header">B. DATA CALON MURID BARU</div>
    {{-- Wrapper flex: tabel data kiri + kotak foto kanan --}}
    <div style="display: flex; align-items: flex-start; gap: 10px; width: 100%;">
        {{-- Kiri: tabel data siswa --}}
        <div style="flex: 1; min-width: 0;">
        <table class="info-table" style="width: 100%;">
        <tr>
            <td class="label-cell">1. Nama Lengkap</td>
            <td class="colon-cell">:</td>
            <td style="font-weight: bold;">{{ strtoupper($student->nama_lengkap) }}</td>
        </tr>
        <tr>
            <td class="label-cell">2. NISN</td>
            <td class="colon-cell">:</td>
            <td>{{ $student->nisn }}</td>
        </tr>
        <tr>
            <td class="label-cell">3. NIK</td>
            <td class="colon-cell">:</td>
            <td>{{ $student->nik }}</td>
        </tr>
        <tr>
            <td class="label-cell">4. Tempat, Tgl Lahir</td>
            <td class="colon-cell">:</td>
            <td>{{ $student->tempat_lahir }}, {{ $student->tanggal_lahir ? $student->tanggal_lahir->format('d-m-Y') : '-' }}</td>
        </tr>
        <tr>
            <td class="label-cell">5. Jenis Kelamin</td>
            <td class="colon-cell">:</td>
            <td>{{ $student->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
        </tr>
        <tr>
            <td class="label-cell">6. Agama</td>
            <td class="colon-cell">:</td>
            <td>{{ $student->agama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-cell">7. Jumlah Saudara</td>
            <td class="colon-cell">:</td>
            <td>Anak ke {{ $student->anak_ke ?? '...' }} dari {{ $student->jumlah_saudara_kandung ?? '...' }} Saudara</td>
        </tr>
        <tr>
            <td class="label-cell">8. Alamat Rumah</td>
            <td class="colon-cell">:</td>
            <td>
                {{ $student->alamat_jalan }}, RT {{ $student->rt }}/RW {{ $student->rw }}, 
                Desa {{ $student->desa_kelurahan }}, Kec. {{ $student->kecamatan }}, 
                {{ $student->kabupaten_kota }}, {{ $student->kodepos }}
            </td>
        </tr>
        <tr>
            <td class="label-cell">9. Tinggi Badan</td>
            <td class="colon-cell">:</td>
            <td>
                {{ $student->tinggi_badan ?? '...' }} cm &nbsp;&nbsp;&nbsp;
                Berat: {{ $student->berat_badan ?? '...' }} kg &nbsp;&nbsp;&nbsp;
                Lingkar Kepala: {{ $student->lingkar_kepala ?? '...' }} cm
            </td>
        </tr>
        <tr>
            <td class="label-cell">10. KONTAK PERSON</td>
            <td class="colon-cell">:</td>
            <td>
                @if(filled($student->no_hp))
                    {{ $student->no_hp }} (Siswa)
                @endif
                @if(filled($student->no_hp_ortu))
                    {{ filled($student->no_hp) ? ' / ' : '' }} {{ $student->no_hp_ortu }} (Orang Tua)
                @endif
                &nbsp;&nbsp;&nbsp; {{ $student->email }}
            </td>
        </tr>
    </table>
        </div>
        {{-- Kanan: kotak pas foto 3x4 cm (fixed, tidak berubah meski file besar) --}}
        <div style="flex-shrink: 0; width: 3cm; display: flex; flex-direction: column; align-items: center; padding-top: 4px;">
            <div style="width: 3cm; height: 4cm; border: 1px solid #000; overflow: hidden; display: flex; align-items: center; justify-content: center; box-sizing: border-box; background: #fff;">
                @if($pasFotoUrl)
                    <img src="{{ $pasFotoUrl }}" style="width: 3cm; height: 4cm; object-fit: cover; display: block;" alt="Pas Foto">
                @else
                    <div style="text-align: center; font-size: 7pt; color: #555; line-height: 1.3; padding: 4px;">
                        <div style="font-weight: bold; margin-bottom: 2px;">PAS FOTO</div>
                        <div>3 x 4</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- NILAI -->
    <div class="section-header">DATA NILAI DAN PRESTASI</div>
    <div style="display: flex; justify-content: space-between; align-items: flex-start; width: 100%;">
        <div style="width: 54%;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Nama Mata Pelajaran / Komponen</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td style="text-align: left;">TKA Matematika</td><td>{{ $student->grade->nilai_tka_mtk ?? '-' }}</td></tr>
                    <tr><td>2</td><td style="text-align: left;">TKA Bahasa Indonesia</td><td>{{ $student->grade->nilai_tka_bindo ?? '-' }}</td></tr>
                    <tr><td>3</td><td style="text-align: left;">Rata-rata Rapor</td><td>{{ $student->grade->rata_rata_rapor ?? '-' }}</td></tr>
                    <tr><td>4</td><td style="text-align: left;">Prestasi</td><td>{{ $student->grade->skor_prestasi ?? '-' }}</td></tr>
                </tbody>
                <tfoot>
                    <tr style="font-weight: bold;">
                        <td colspan="2">NILAI PERHITUNGAN AKHIR</td>
                        <td>{{ $student->grade->skor_akhir ?? '-' }}</td>
                    </tr>
                </tfoot>
            </table>
            <p style="font-size: 9pt; font-style: italic;">* Bobot Nilai Rapor 25% + SHTKA 75% + Nilai Kejuaraan</p>
        </div>
        
        @if($student->achievements->count() > 0)
        <div style="width: 44%;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Prestasi / Juara</th>
                        <th>Tingkat</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($student->achievements as $index => $ach)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="text-align: left;">{{ $ach->nama_lomba }}</td>
                        <td>{{ $ach->tingkat }}</td>
                        <td>{{ number_format($ach->skor, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="font-weight: bold;">
                        <td colspan="3">TOTAL PRESTASI</td>
                        <td>{{ number_format($student->achievements->sum('skor'), 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @endif
    </div>

    <!-- DATA ORANG TUA -->
    <div class="section-header">DATA ORANG TUA</div>
    <div style="display: flex; gap: 30px;">
        <div style="flex: 1;">
            <table class="info-table">
                <tr><td colspan="3" style="font-weight: bold;">DATA AYAH</td></tr>
                <tr><td class="label-cell">1. Nama Ayah</td><td class="colon-cell">:</td><td>{{ $student->parent->nama_ayah ?? '-' }}</td></tr>
                <tr><td>2. Tahun Lahir</td><td>:</td><td>{{ $student->parent->tahun_lahir_ayah ?? '-' }}</td></tr>
                <tr><td>3. NIK Ayah</td><td>:</td><td>{{ $student->parent->nik_ayah ?? '-' }}</td></tr>
                <tr><td>4. Pendidikan</td><td>:</td><td>{{ $cleanText($student->parent->pendidikan_ayah) }}</td></tr>
                <tr><td>5. Pekerjaan</td><td>:</td><td>{{ $cleanText($student->parent->pekerjaan_ayah) }}</td></tr>
                <tr><td>6. Penghasilan</td><td>:</td><td>{{ $cleanText($student->parent->penghasilan_ayah) }}</td></tr>
            </table>
        </div>
        <div style="flex: 1;">
            <table class="info-table">
                <tr><td colspan="3" style="font-weight: bold;">DATA IBU</td></tr>
                <tr><td class="label-cell">1. Nama Ibu</td><td class="colon-cell">:</td><td>{{ $student->parent->nama_ibu ?? '-' }}</td></tr>
                <tr><td>2. Tahun Lahir</td><td>:</td><td>{{ $student->parent->tahun_lahir_ibu ?? '-' }}</td></tr>
                <tr><td>3. NIK Ibu</td><td>:</td><td>{{ $student->parent->nik_ibu ?? '-' }}</td></tr>
                <tr><td>4. Pendidikan</td><td>:</td><td>{{ $cleanText($student->parent->pendidikan_ibu) }}</td></tr>
                <tr><td>5. Pekerjaan</td><td>:</td><td>{{ $cleanText($student->parent->pekerjaan_ibu) }}</td></tr>
                <tr><td>6. Penghasilan</td><td>:</td><td>{{ $cleanText($student->parent->penghasilan_ibu) }}</td></tr>
            </table>
        </div>
    </div>

    <!-- TTD AREA -->
    @include('print.partials.ttd-ortu-anak', ['student' => $student])

    <!-- PAGE 2: BUKTI PENDAFTARAN -->
    @include('print.partials.bukti-pendaftaran', ['student' => $student, 'school' => $school, 'pasFotoUrl' => $pasFotoUrl])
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
