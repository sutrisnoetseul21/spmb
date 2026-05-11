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
                <div style="width: 220px; text-align: left; margin-right: auto;">
                    Mengetahui<br>
                    Orang Tua/Wali
                </div>
            </td>
            <td style="width: 50%; border: none !important; padding: 0;">
                <div style="width: 220px; text-align: left; margin-left: auto;">
                    {{ $student->schoolInfo->kecamatan ?? '...................' }}, {{ $tanggalFormatted }}<br>
                    Petugas Panitia
                </div>
            </td>
        </tr>
        <tr style="border: none !important;">
            <td style="height: 50px; border: none !important;"></td>
            <td style="height: 50px; border: none !important;"></td>
        </tr>
        <tr style="border: none !important;">
            <td style="border: none !important; padding: 0;">
                <div style="width: 220px; text-align: left; margin-right: auto;">
                    <span style="font-weight: bold; text-decoration: underline;">
                        ( {{ $student->parent->nama_ayah ?: ($student->parent->nama_ibu ?: '..............................') }} )
                    </span>
                </div>
            </td>
            <td style="border: none !important; padding: 0;">
                <div style="width: 220px; text-align: left; margin-left: auto;">
                    <span style="font-weight: bold; text-decoration: underline;">
                        ( {{ auth()->user()->name ?? strtoupper($student->nama_lengkap) }} )
                    </span>
                    @if(auth()->check() && auth()->user()->nip)
                        <div style="font-size: 9pt; margin-top: 2px;">NIP. {{ auth()->user()->nip }}</div>
                    @endif
                </div>
            </td>
        </tr>
    </table>
</div>
