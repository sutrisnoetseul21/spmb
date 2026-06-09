{{-- 
    Kuota Jalur Statistics Table
    Required variables: $pathReports (collection from Controller), $stats (array from Controller)
--}}
<div class="kuota-jalur-container" style="margin-bottom: 25px;">
    <div style="font-weight: bold; margin-bottom: 8px; text-transform: uppercase; font-size: 12pt;">B. STATISTIK PENDAFTARAN PER JALUR</div>
    <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11pt; line-height: 1.15;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 40px;">NO</th>
                <th style="border: 1px solid #000; padding: 6px; text-align: left;">JALUR PENDAFTARAN</th>
                <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 100px;">PENDAFTAR</th>
                <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 100px;">DITERIMA</th>
                <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 100px;">DITOLAK</th>
                <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 100px;">CABUT BERKAS</th>
                <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 100px;">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pathReports as $index => $report)
            <tr>
                <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $index + 1 }}</td>
                <td style="border: 1px solid #000; padding: 6px;">{{ $report['path']->nama }}</td>
                <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $report['pendaftar_count'] }}</td>
                <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $report['accepted_count'] }}</td>
                <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $report['rejected_count'] }}</td>
                <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $report['withdrawn_count'] }}</td>
                <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $report['total_path'] }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f9f9f9;">
                <td colspan="2" style="border: 1px solid #000; padding: 6px; text-align: center;">TOTAL KESELURUHAN</td>
                <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $stats['total_pendaftar'] }}</td>
                <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $stats['total_accepted'] }}</td>
                <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $stats['total_rejected'] }}</td>
                <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $stats['total_withdrawn'] }}</td>
                <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $stats['total_accepted'] + $stats['total_rejected'] + $stats['total_withdrawn'] }}</td>
            </tr>
        </tfoot>
    </table>
</div>
