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
    <div class="ttd-right" style="font-family: Arial, sans-serif; font-size: 12pt;">
        <div class="ttd-tempat-tanggal">{{ $kecamatan }}{{ $kecamatan && $tanggalCetak ? ', ' : '' }}{{ $tanggalCetak }}</div>
        <div class="ttd-jabatan" style="margin-bottom: 60px;">Kepala Sekolah</div>
        
        <div class="ttd-nama" style="font-weight: bold; text-decoration: underline; text-transform: uppercase;">
            {{ $namaKepalaSekolah ?: '..............................' }}
        </div>
        
        @if($nipKs)
        <div class="ttd-nip" style="font-weight: normal; margin-top: 4px;">
            NIP. {{ $nipKs }}
        </div>
        @endif
    </div>
</div>
