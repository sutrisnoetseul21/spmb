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
    $tgl = $override_tanggal ?? ($student->tanggal_mendaftar ?: now());
    $tanggalFormatted = $tgl->day . ' ' . $bulanIndo[$tgl->month] . ' ' . $tgl->year;
    $showFoto = $showFoto ?? false;
    $pasFotoUrl = $pasFotoUrl ?? null;
@endphp

<div style="margin-top: 10px; font-family: Arial, sans-serif; font-size: 11pt;">
    @if($showFoto)
    <table style="width: 100%; border: none !important;">
        <tr style="border: none !important;">
            <!-- Column 1: Orang Tua/Wali -->
            <td style="width: 38%; border: none !important; padding: 0; vertical-align: top;">
                <div style="width: 220px; text-align: center; margin: 0 auto; height: 4.2cm; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        Mengetahui<br>
                        Orang Tua/Wali
                    </div>
                    <div style="font-weight: bold; text-decoration: underline;">
                        ( {{ $student->parent->nama_ayah ?: ($student->parent->nama_ibu ?: '..............................') }} )
                    </div>
                </div>
            </td>
            
            <!-- Column 2: Centered 3x4 Photo Box -->
            <td style="width: 24%; border: none !important; padding: 0; text-align: center; vertical-align: middle;">
                <div style="width: 3cm; height: 4cm; border: 1px solid #000; overflow: hidden; margin: 0 auto; display: flex; align-items: center; justify-content: center; box-sizing: border-box; background: #fff;">
                    @if($pasFotoUrl)
                        <img src="{{ $pasFotoUrl }}" style="width: 3cm; height: 4cm; object-fit: cover; display: block;" alt="Pas Foto">
                    @else
                        <div style="text-align: center; font-size: 7pt; color: #555; line-height: 1.3; padding: 4px;">
                            <div style="font-weight: bold; margin-bottom: 2px;">PAS FOTO</div>
                            <div>3 x 4</div>
                        </div>
                    @endif
                </div>
            </td>

            <!-- Column 3: Petugas Panitia -->
            <td style="width: 38%; border: none !important; padding: 0; vertical-align: top;">
                <div style="width: 220px; text-align: center; margin: 0 auto; height: 4.2cm; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        {{ $student->schoolInfo->kecamatan ?? '...................' }}, {{ $tanggalFormatted }}<br>
                        Petugas Panitia
                    </div>
                    <div>
                        <span style="font-weight: bold; text-decoration: underline;">
                            ( {{ auth()->user()->name ?? strtoupper($student->nama_lengkap) }} )
                        </span>
                        @if(auth()->check() && auth()->user()->nip)
                            <div style="font-size: 9pt; margin-top: 2px; line-height: 1;">NIP. {{ auth()->user()->nip }}</div>
                        @else
                            <div style="font-size: 9pt; margin-top: 2px; visibility: hidden; line-height: 1;">NIP. -</div>
                        @endif
                    </div>
                </div>
            </td>
        </tr>
    </table>
    @else
    <table style="width: 100%; border: none !important;">
        <tr style="border: none !important;">
            <td style="width: 50%; border: none !important; padding: 0; vertical-align: top;">
                <div style="width: 220px; text-align: left; margin-right: auto;">
                    Mengetahui<br>
                    Orang Tua/Wali
                </div>
            </td>
            <td style="width: 50%; border: none !important; padding: 0; vertical-align: top;">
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
            <td style="border: none !important; padding: 0; vertical-align: bottom;">
                <div style="width: 220px; text-align: left; margin-right: auto;">
                    <span style="font-weight: bold; text-decoration: underline;">
                        ( {{ $student->parent->nama_ayah ?: ($student->parent->nama_ibu ?: '..............................') }} )
                    </span>
                </div>
            </td>
            <td style="border: none !important; padding: 0; vertical-align: bottom;">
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
    @endif
</div>
