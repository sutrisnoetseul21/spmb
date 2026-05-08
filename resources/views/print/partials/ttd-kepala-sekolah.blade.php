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
    <div class="ttd-right">
        <div class="ttd-tempat-tanggal">{{ $kecamatan }}{{ $kecamatan && $tanggalCetak ? ', ' : '' }}{{ $tanggalCetak }}</div>
        <div class="ttd-jabatan">Kepala Sekolah</div>
        <div class="ttd-space"></div>
        <div class="ttd-nama">{{ $namaKepalaSekolah ?: '..............................' }}</div>
        @if($nipKs)
        <div class="ttd-nip">NIP. {{ $nipKs }}</div>
        @endif
    </div>
</div>
