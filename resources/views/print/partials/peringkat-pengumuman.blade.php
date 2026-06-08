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
        <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11px; line-height: 1.15;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 5%;">NO</th>
                    <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 20%;">NO. DAFTAR</th>
                    <th style="border: 1px solid #000; padding: 6px; text-align: left; width: 35%;">NAMA LENGKAP</th>
                    <th style="border: 1px solid #000; padding: 6px; text-align: left; width: 30%;">ASAL SEKOLAH</th>
                    <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 10%;">STATUS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['students'] as $idx => $item)
                <tr>
                    <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $idx + 1 }}</td>
                    <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $item['student']->no_pendaftaran }}</td>
                    <td style="border: 1px solid #000; padding: 6px;">{{ strtoupper($item['student']->nama_lengkap) }}</td>
                    <td style="border: 1px solid #000; padding: 6px;">{{ $item['student']->schoolOfOrigin?->nama ?? '-' }}</td>
                    <td style="border: 1px solid #000; padding: 6px; text-align: center; font-weight: bold; color: {{ $item['status'] === 'Diterima' ? '#166534' : '#991b1b' }};">
                        {{ $item['status'] }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="border: 1px solid #000; padding: 15px; text-align: center; color: #666; font-style: italic;">
                        Tidak ada data siswa yang diproses pada jalur ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endforeach
</div>
