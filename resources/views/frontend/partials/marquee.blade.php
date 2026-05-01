@php
    $marqueeText = get_setting('home_marquee_text', 'Pendaftaran Calon Peserta Didik Baru telah dibuka. Silakan lengkapi berkas Anda sesuai jadwal yang telah ditentukan.');
    
    // Pecah berdasarkan baris baru (Enter)
    $lines = explode("\n", str_replace("\r", "", $marqueeText));
    
    // Gabungkan kembali dengan separator
    $formattedText = implode(" &nbsp; • &nbsp; ", array_filter(array_map('trim', $lines)));
@endphp

<div class="marquee-section">
    <div class="marquee-label">📢 INFO TERKINI</div>
    <div class="marquee-content">
        <span class="marquee-text">
            {{ $formattedText }}
        </span>
    </div>
</div>
