{{-- 
    TTD Ketua Panitia Partial
    Required variables: $school (SchoolInfo model), $tanggalCetak (string tanggal Indonesia)
--}}
@php
    $value = fn ($item) => filled($item) ? $item : '';
    $kecamatan = $value($school->kecamatan ?? '');
    $namaKetuaPanitia = $value($school->nama_ketua_panitia ?? '');
    $nipKetuaPanitia = $value($school->nip_ketua_panitia ?? '');
    $tanggalCetak = $tanggalCetak ?? '';
@endphp

<div class="ttd-area">
    <div class="ttd-right" style="font-family: Arial, sans-serif; font-size: 11pt; text-align: left;">
        <div class="ttd-tempat-tanggal">{{ $kecamatan }}{{ $kecamatan && $tanggalCetak ? ', ' : '' }}{{ $tanggalCetak }}</div>
        <div class="ttd-jabatan">Ketua Panitia</div>
        
        <div class="ttd-space" style="height: 60px;"></div>
        
        <div class="ttd-nama" style="font-weight: bold; text-decoration: underline;">
            {{ $namaKetuaPanitia ?: '..............................' }}
        </div>
        
        @if($nipKetuaPanitia)
        <div class="ttd-nip" style="margin-top: 2px;">
            NIP. {{ $nipKetuaPanitia }}
        </div>
        @endif
    </div>
    <div style="clear: both;"></div>
</div>
