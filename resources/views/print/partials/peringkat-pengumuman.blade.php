{{-- 
    Student Ranking/List per Path
    Required variables: $pathReports (collection from Controller)
--}}
<div class="peringkat-container">
    @foreach($pathReports as $index => $report)
    <div class="path-group" style="margin-bottom: 30px; page-break-inside: avoid;">
        <div style="font-weight: bold; margin-bottom: 10px; text-transform: uppercase; font-size: 11px;">
            {{ $index + 1 }}. JALUR {{ $report['path']->nama }}
        </div>
        @php
            $pathNameLower = strtolower($report['path']->nama);
            $isAfirmasi = str_contains($pathNameLower, 'afirmasi');
            $isPrestasi = str_contains($pathNameLower, 'prestasi');
            // Domisili and Mutasi use the default distance layout
        @endphp
        <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: {{ $isPrestasi ? '9px' : '11px' }}; line-height: 1.15;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 5%;">NO</th>
                    <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 12%;">NO. DAFTAR</th>
                    <th style="border: 1px solid #000; padding: 6px; text-align: left; width: {{ $isPrestasi ? '20%' : '25%' }};">NAMA LENGKAP</th>
                    <th style="border: 1px solid #000; padding: 6px; text-align: left; width: {{ $isPrestasi ? '20%' : '25%' }};">ASAL SEKOLAH</th>
                    @if($isPrestasi)
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 10%;">SHTKA</th>
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 8%;">SKHNR</th>
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 10%;">PRESTASI</th>
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 9%;">NPA</th>
                    @else
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 10%;">JARAK</th>
                        @if($isAfirmasi)
                            <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 10%;">KIP/PKH</th>
                        @endif
                    @endif
                    <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 8%;">STATUS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['students'] as $idx => $item)
                <tr>
                    <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $idx + 1 }}</td>
                    <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $item['student']->no_pendaftaran }}</td>
                    <td style="border: 1px solid #000; padding: 6px;">{{ strtoupper($item['student']->nama_lengkap) }}</td>
                    <td style="border: 1px solid #000; padding: 6px;">{{ $item['student']->schoolOfOrigin?->nama ?? '-' }}</td>
                    
                    @if($isPrestasi)
                        <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ number_format((float)($item['student']->grade?->nilai_tka_mtk + $item['student']->grade?->nilai_tka_bindo) / 2, 2) }}</td>
                        <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $item['student']->grade?->rata_rata_rapor ?? '-' }}</td>
                        <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $item['student']->grade?->skor_prestasi ?? '-' }}</td>
                        <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $item['nilai_akhir'] ?? '-' }}</td>
                    @else
                        <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $item['jarak_sekolah_meter'] ? number_format($item['jarak_sekolah_meter'], 0, ',', '.') . ' m' : '-' }}</td>
                        @if($isAfirmasi)
                            <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $item['student']->punya_kip ? 'Ada' : 'Tidak' }}</td>
                        @endif
                    @endif

                    <td style="border: 1px solid #000; padding: 6px; text-align: center; font-weight: bold; color: {{ $item['status'] === 'Diterima' ? '#166534' : '#991b1b' }};">
                        {{ $item['status'] }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $isPrestasi ? 9 : ($isAfirmasi ? 7 : 6) }}" style="border: 1px solid #000; padding: 15px; text-align: center; color: #666; font-style: italic;">
                        Tidak ada data siswa yang diproses pada jalur ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endforeach
</div>
