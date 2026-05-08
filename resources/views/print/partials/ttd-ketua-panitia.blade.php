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
    <div class="ttd-right" style="font-family: Arial, sans-serif; font-size: 12pt;">
        <div class="ttd-tempat-tanggal">{{ $kecamatan }}{{ $kecamatan && $tanggalCetak ? ', ' : '' }}{{ $tanggalCetak }}</div>
        <div class="ttd-jabatan" style="margin-bottom: 60px;">Ketua Panitia</div>
        
        <div class="ttd-nama" style="font-weight: bold; text-decoration: underline; text-transform: uppercase;">
            {{ $namaKetuaPanitia ?: '..............................' }}
        </div>
        
        @if($nipKetuaPanitia)
        <div class="ttd-nip" style="font-weight: normal; margin-top: 4px;">
            NIP. {{ $nipKetuaPanitia }}
        </div>
        @endif
    </div>
</div>
