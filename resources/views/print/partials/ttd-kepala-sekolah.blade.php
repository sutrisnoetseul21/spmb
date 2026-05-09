{{-- 
    TTD Kepala Sekolah Partial
    Required variables: $school (SchoolInfo model), $tanggalCetak (string tanggal Indonesia)
--}}
@php
    $value = fn ($item) => filled($item) ? $item : '';
    $kecamatan = $value($school->kecamatan ?? '');
    $namaKepalaSekolah = $value($school->kepala_sekolah ?? '');
    $nipKs = $value($school->nip_ks ?? '');
    $tanggalCetak = $tanggalCetak ?? '';
@endphp

<div class="ttd-area">
    <div class="ttd-right" style="font-family: Arial, sans-serif; font-size: 11pt; text-align: left;">
        <div class="ttd-tempat-tanggal">{{ $kecamatan }}{{ $kecamatan && $tanggalCetak ? ', ' : '' }}{{ $tanggalCetak }}</div>
        <div class="ttd-jabatan">Kepala Sekolah</div>
        
        <div class="ttd-space" style="height: 60px;"></div>
        
        <div class="ttd-nama" style="font-weight: bold; text-decoration: underline;">
            {{ $namaKepalaSekolah ?: '..............................' }}
        </div>
        
        @if($nipKs)
        <div class="ttd-nip" style="margin-top: 2px;">
            NIP. {{ $nipKs }}
        </div>
        @endif
    </div>
    <div style="clear: both;"></div>
</div>
