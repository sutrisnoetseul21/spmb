{{-- 
    TTD Gabungan (KS & Panitia) Partial
    Required variables: $school (SchoolInfo model), $tanggalCetak (string)
--}}
@php
    $value = fn ($item) => filled($item) ? $item : '';
    $kecamatan = $value($school->kecamatan ?? '');
    
    // KS Data
    $namaKS = $value($school->kepala_sekolah ?? get_setting('nama_kepala_sekolah'));
    $nipKS = $value($school->nip_ks ?? get_setting('nip_kepala_sekolah'));
    
    // Panitia Data (Mengambil dari Profil Sekolah)
    $namaPanitia = $value($school->nama_ketua_panitia ?? '');
    $nipPanitia = $value($school->nip_ketua_panitia ?? '');
@endphp

<div class="ttd-gabungan" style="width: 100%; margin-top: 40px; font-family: Arial, sans-serif; font-size: 12pt; line-height: 1.15;">
    <table style="width: 100%; border: none;">
        <tr>
            <!-- Sisi Kiri: Kepala Sekolah -->
            <td style="width: 50%; border: none; vertical-align: top; padding: 0;">
                <p style="margin: 0;">Mengetahui,</p>
                <p style="margin: 0;">Kepala {{ $school->nama_sekolah ?? 'Sekolah' }}</p>
                
                <div style="height: 80px;"></div>
                
                <p style="margin: 0; font-weight: bold; text-decoration: underline;">{{ $namaKS ?: '..........................................' }}</p>
                <p style="margin: 0;">NIP : {{ $nipKS ?: '..........................................' }}</p>
            </td>

            <!-- Sisi Kanan: Ketua Panitia -->
            <td style="width: 50%; border: none; vertical-align: top; padding: 0; text-align: left;">
                <div style="padding-left: 50px;">
                    <p style="margin: 0;">{{ $kecamatan }}{{ $kecamatan ? ', ' : '' }}{{ $tanggalCetak }}</p>
                    <p style="margin: 0;">Ketua Panitia,</p>
                    
                    <div style="height: 80px;"></div>
                    
                    <p style="margin: 0; font-weight: bold; text-decoration: underline;">{{ $namaPanitia ?: '..........................................' }}</p>
                    <p style="margin: 0;">NIP : {{ $nipPanitia ?: '..........................................' }}</p>
                </div>
            </td>
        </tr>
    </table>
</div>
