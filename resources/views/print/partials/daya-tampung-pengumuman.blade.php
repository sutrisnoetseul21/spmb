{{-- 
    Daya Tampung Section (Summary Table)
    Required variables: $stats (array from Controller)
--}}
<div class="daya-tampung-container" style="margin-bottom: 20px;">
    <div style="font-weight: bold; margin-bottom: 8px; text-transform: uppercase; font-size: 12pt;">A. RINGKASAN PENDAFTAR</div>
    <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 12pt; line-height: 1.15;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="border: 1px solid #000; padding: 6px; text-align: center;">DAYA TAMPUNG</th>
                <th style="border: 1px solid #000; padding: 6px; text-align: center;">PENDAFTAR</th>
                <th style="border: 1px solid #000; padding: 6px; text-align: center;">DITERIMA</th>
                <th style="border: 1px solid #000; padding: 6px; text-align: center;">DITOLAK</th>
                <th style="border: 1px solid #000; padding: 6px; text-align: center;">CABUT BERKAS</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #000; padding: 10px; text-align: center; font-weight: bold;">{{ $stats['total_kuota'] }}</td>
                <td style="border: 1px solid #000; padding: 10px; text-align: center; font-weight: bold;">{{ $stats['total_pendaftar'] }}</td>
                <td style="border: 1px solid #000; padding: 10px; text-align: center; font-weight: bold;">{{ $stats['total_accepted'] }}</td>
                <td style="border: 1px solid #000; padding: 10px; text-align: center; font-weight: bold;">{{ $stats['total_rejected'] }}</td>
                <td style="border: 1px solid #000; padding: 10px; text-align: center; font-weight: bold;">{{ $stats['total_withdrawn'] }}</td>
            </tr>
        </tbody>
    </table>
</div>
