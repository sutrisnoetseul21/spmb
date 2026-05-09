{{-- 
    TTD Orang Tua dan Calon Murid Baru Partial
    Required variables: $student (Student model), $tanggalPendaftaran (string tanggal Indonesia)
--}}
@php
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $tgl = $student->tanggal_mendaftar ?: now();
    $tanggalFormatted = $tgl->day . ' ' . $bulanIndo[$tgl->month] . ' ' . $tgl->year;
@endphp

<div style="margin-top: 10px; font-family: Arial, sans-serif; font-size: 11pt;">
    <table style="width: 100%; border: none !important;">
        <tr style="border: none !important;">
            <td style="width: 50%; border: none !important; padding: 0;">
                Mengetahui<br>
                Orang Tua/Wali
            </td>
            <td style="width: 50%; border: none !important; padding: 0; text-align: right;">
                {{ $student->kecamatan ?? '...................' }}, {{ $tanggalFormatted }}<br>
                Calon Murid Baru
            </td>
        </tr>
        <tr style="border: none !important;">
            <td style="height: 50px; border: none !important;"></td>
            <td style="height: 50px; border: none !important;"></td>
        </tr>
        <tr style="border: none !important;">
            <td style="border: none !important; padding: 0;">
                <span style="font-weight: bold; text-decoration: underline;">
                    ( {{ $student->parent->nama_ayah ?: ($student->parent->nama_ibu ?: '..............................') }} )
                </span>
            </td>
            <td style="border: none !important; padding: 0; text-align: right;">
                <span style="font-weight: bold; text-decoration: underline;">
                    ( {{ strtoupper($student->nama_lengkap) }} )
                </span>
            </td>
        </tr>
    </table>
</div>
