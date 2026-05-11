{{-- 
    Kop Surat Partial
    Required variables: $school (SchoolInfo model)
    Optional: $logoUrl (pre-computed logo URL)
--}}
@php
    $value = fn ($item) => filled($item) ? $item : '';
    $logoUrl = $logoUrl ?? ($school && $school->logo ? asset('storage/' . $school->logo) : null);
    $logoKananUrl = $logoKananUrl ?? ($school && $school->logo_kanan ? asset('storage/' . $school->logo_kanan) : null);

    $alamatLine1Parts = $school ? array_filter([
        $value($school->alamat),
        $value($school->kelurahan) ? 'Desa ' . $value($school->kelurahan) : '',
        $value($school->kecamatan) ? 'Kec. ' . $value($school->kecamatan) : '',
        $value($school->kabupaten_kota) ? 'Kab. ' . $value($school->kabupaten_kota) : '',
        $value($school->provinsi),
    ]) : [];
    $alamatLine1 = implode(', ', $alamatLine1Parts);

    $kontakParts = $school ? array_filter([
        $value($school->telepon) ? 'Telp. ' . $value($school->telepon) : '',
        $value($school->website) ? 'Laman: ' . $value($school->website) : '',
        $value($school->email) ? 'Email: ' . $value($school->email) : '',
    ]) : [];
    $alamatLine2 = implode(' | ', $kontakParts);
@endphp

@if($school)
<div class="kop-surat">
    @if($logoUrl)
    <div class="kop-logo">
        <img src="{{ $logoUrl }}" alt="Logo Sekolah">
    </div>
    @endif
    <div class="kop-text">
        <div class="line1">PEMERINTAH KABUPATEN CILACAP</div>
        <div class="line2">DINAS PENDIDIKAN DAN KEBUDAYAAN</div>
        <div class="line3">{{ strtoupper($school->nama_sekolah ?? 'SEKOLAH') }}</div>
        <div class="line-alamat">{{ $alamatLine1 }}</div>
        @if($alamatLine2)
        <div class="line-alamat">{{ $alamatLine2 }}</div>
        @endif
    </div>
    @if($logoKananUrl)
    <div class="kop-logo">
        <img src="{{ $logoKananUrl }}" alt="Logo Sekolah Kanan">
    </div>
    @endif
</div>
@endif
