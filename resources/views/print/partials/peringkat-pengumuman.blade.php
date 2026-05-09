{{-- 
    Student Ranking/List per Path
    Required variables: $pathReports (collection from Controller)
--}}
<div class="peringkat-container">
    @foreach($pathReports as $index => $report)
    <div class="path-group" style="margin-bottom: 30px; page-break-inside: avoid;">
        <div style="font-weight: bold; margin-bottom: 10px; text-transform: uppercase; font-size: 12pt;">
            {{ $index + 1 }}. JALUR {{ $report['path']->nama }}
        </div>
        <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 12pt; line-height: 1.15;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 40px;">NO</th>
                    <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 120px;">NO. DAFTAR</th>
                    <th style="border: 1px solid #000; padding: 6px; text-align: left;">NAMA LENGKAP</th>
                    <th style="border: 1px solid #000; padding: 6px; text-align: left; width: 150px;">ASAL SEKOLAH</th>
                    <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 100px;">STATUS</th>
                    @if($report['path']->dasar_seleksi === 'nilai')
                    <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 80px;">NILAI</th>
                    @else
                    <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 80px;">JARAK (M)</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($report['students'] as $idx => $item)
                <tr>
                    <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $idx + 1 }}</td>
                    <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $item['student']->no_pendaftaran }}</td>
                    <td style="border: 1px solid #000; padding: 6px;">{{ strtoupper($item['student']->nama_lengkap) }}</td>
                    <td style="border: 1px solid #000; padding: 6px;">{{ $item['student']->asal_sekolah }}</td>
                    <td style="border: 1px solid #000; padding: 6px; text-align: center; font-weight: bold; color: {{ $item['status'] === 'Lulus' ? '#166534' : '#991b1b' }};">
                        {{ $item['status'] }}
                    </td>
                    <td style="border: 1px solid #000; padding: 6px; text-align: center;">
                        @if($report['path']->dasar_seleksi === 'nilai')
                            {{ $item['nilai_akhir'] ?? '-' }}
                        @else
                            {{ number_format($item['jarak_sekolah_meter'] ?? 0, 0, ',', '.') }}
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $report['path']->dasar_seleksi === 'nilai' ? 6 : 6 }}" style="border: 1px solid #000; padding: 15px; text-align: center; color: #666; font-style: italic;">
                        Tidak ada data siswa yang diproses pada jalur ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endforeach
</div>
