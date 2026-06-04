{{-- 
    Bukti Pendaftaran Page (Second Page)
    Required variables: $student (Student model), $school (SchoolInfo model)
--}}
<div class="bukti-pendaftaran-page" style="page-break-before: always; padding: 0.7cm 0.8cm; font-family: Arial, sans-serif;">
    <!-- KOP SURAT (Page 2) -->
    @include('print.partials.kop-surat-2logo', ['school' => $school])

    <!-- JUDUL BUKTI -->
    <div style="text-align: center; margin: 20px 0; line-height: 1.15;">
        <div style="font-size: 11pt; font-weight: bold;">BUKTI PENDAFTARAN</div>
        <div style="font-size: 11pt; font-weight: bold;">SELEKSI PENERIMAAN MURID BARU</div>
        <div style="font-size: 12pt; font-weight: bold; margin-top: 5px; text-transform: uppercase;">
            {{ $school->nama_sekolah ?? 'NAMA SEKOLAH' }}
        </div>
        <div style="font-size: 11pt; font-weight: bold; margin-top: 2px;">
            TAHUN PELAJARAN 2026/2027
        </div>
    </div>

    <!-- DATA UTAMA -->
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <tr>
            <td style="width: 180px; padding: 6px 0; font-size: 11pt;">No. Pendaftaran</td>
            <td style="width: 20px; padding: 6px 0; text-align: center; font-size: 11pt;">:</td>
            <td style="padding: 6px 0; font-size: 11pt; font-weight: bold;">{{ $student->no_pendaftaran }}</td>
        </tr>
        <tr>
            <td style="padding: 6px 0; font-size: 11pt;">Jalur Pendaftaran</td>
            <td style="padding: 6px 0; text-align: center; font-size: 11pt;">:</td>
            <td style="padding: 6px 0; font-size: 11pt;">{{ $student->admissionPath->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding: 6px 0; font-size: 11pt;">Nama Lengkap</td>
            <td style="padding: 6px 0; text-align: center; font-size: 11pt;">:</td>
            <td style="padding: 6px 0; font-size: 11pt; font-weight: bold; text-transform: uppercase;">{{ $student->nama_lengkap }}</td>
        </tr>
        <tr>
            <td style="padding: 6px 0; font-size: 11pt;">NISN</td>
            <td style="padding: 6px 0; text-align: center; font-size: 11pt;">:</td>
            <td style="padding: 6px 0; font-size: 11pt;">{{ $student->nisn }}</td>
        </tr>
        <tr>
            <td style="padding: 6px 0; font-size: 11pt;">NIK</td>
            <td style="padding: 6px 0; text-align: center; font-size: 11pt;">:</td>
            <td style="padding: 6px 0; font-size: 11pt;">{{ $student->nik }}</td>
        </tr>
    </table>

    <!-- DATA SELEKSI (DINAMIS) -->
    <div style="margin-top: 20px; border: 1px solid #000; padding: 10px; border-radius: 4px;">
        @if($student->admissionPath?->dasar_seleksi == 'jarak' || ($student->is_ukur_jarak && !$student->admissionPath))
            <div style="font-weight: bold; margin-bottom: 10px; border-bottom: 1px solid #000; padding-bottom: 5px;">JARAK RUMAH KE SEKOLAH</div>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="border: 1px solid #000; padding: 8px; width: 180px; font-size: 11pt;">Jarak ke Sekolah</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14pt; font-weight: bold;">{{ $student->jarak_sekolah_meter }} Meter</td>
                </tr>
            </table>
        @elseif($student->admissionPath?->dasar_seleksi == 'nilai')
            <div style="font-weight: bold; margin-bottom: 10px; border-bottom: 1px solid #000; padding-bottom: 5px;">DATA PERHITUNGAN NILAI</div>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f2f2f2;">
                        <th style="border: 1px solid #000; padding: 5px; width: 40px;">No</th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: left;">Komponen / Mata Pelajaran</th>
                        <th style="border: 1px solid #000; padding: 5px; width: 100px;">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="border: 1px solid #000; padding: 5px; text-align: center;">1</td>
                        <td style="border: 1px solid #000; padding: 5px;">Rata-rata Rapor</td>
                        <td style="border: 1px solid #000; padding: 5px; text-align: center;">{{ $student->grade->rata_rata_rapor ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #000; padding: 5px; text-align: center;">2</td>
                        <td style="border: 1px solid #000; padding: 5px;">Nilai TKA (MTK + Bahasa Indonesia)</td>
                        <td style="border: 1px solid #000; padding: 5px; text-align: center;">{{ $student->grade->nilai_tka ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #000; padding: 5px; text-align: center;">3</td>
                        <td style="border: 1px solid #000; padding: 5px;">Skor Prestasi / Kejuaraan</td>
                        <td style="border: 1px solid #000; padding: 5px; text-align: center;">{{ $student->grade->skor_prestasi ?? '-' }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr style="font-weight: bold; background: #f9f9f9;">
                        <td colspan="2" style="border: 1px solid #000; padding: 8px; text-align: center;">SKOR AKHIR SELEKSI</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14pt;">{{ $student->grade->skor_akhir ?? '-' }}</td>
                    </tr>
                </tfoot>
            </table>
            <p style="font-size: 9pt; font-style: italic; margin-top: 5px;">* Bobot Nilai Rapor 25% + SHTKA 75% + Nilai Kejuaraan</p>

            @if($student->achievements->count() > 0)
                <div style="margin-top: 15px; font-weight: bold; font-size: 10pt; text-decoration: underline;">DAFTAR PRESTASI:</div>
                <table style="width: 100%; border-collapse: collapse; margin-top: 5px; font-size: 10pt;">
                    <thead>
                        <tr style="background: #f2f2f2;">
                            <th style="border: 1px solid #000; padding: 5px; width: 30px;">No</th>
                            <th style="border: 1px solid #000; padding: 5px; text-align: left;">Nama Lomba</th>
                            <th style="border: 1px solid #000; padding: 5px;">Tingkat</th>
                            <th style="border: 1px solid #000; padding: 5px; width: 60px;">Skor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->achievements as $index => $ach)
                            <tr>
                                <td style="border: 1px solid #000; padding: 5px; text-align: center;">{{ $index + 1 }}</td>
                                <td style="border: 1px solid #000; padding: 5px;">{{ $ach->nama_lomba }}</td>
                                <td style="border: 1px solid #000; padding: 5px; text-align: center;">{{ $ach->tingkat }}</td>
                                <td style="border: 1px solid #000; padding: 5px; text-align: center;">{{ number_format($ach->skor, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="font-weight: bold; background: #f9f9f9;">
                            <td colspan="3" style="border: 1px solid #000; padding: 5px; text-align: center;">TOTAL SKOR PRESTASI</td>
                            <td style="border: 1px solid #000; padding: 5px; text-align: center;">{{ number_format($student->achievements->sum('skor'), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            @endif
        @endif
    </div>

    <div style="margin-top: 30px; font-size: 10pt; font-style: italic;">
        * Bukti Pendaftaran ini harap disimpan dan dibawa saat pengumuman SPMB
    </div>

    <!-- TTD (Page 2) -->
    <div style="margin-top: 40px;">
        @include('print.partials.ttd-ortu-anak', ['student' => $student, 'showFoto' => true, 'pasFotoUrl' => $pasFotoUrl ?? null])
    </div>
</div>
