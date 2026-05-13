@php
    $heroSlides = get_setting('home_hero_slides');
    if (is_string($heroSlides)) {
        $heroSlides = json_decode($heroSlides, true);
    }
    
    // Default slide if none configured
    if (!is_array($heroSlides) || count($heroSlides) === 0) {
        $heroSlides = [[
            'image' => 'images/hero-bg.png',
            'welcome_text' => 'Selamat Datang',
            'main_title' => 'Sistem Penerimaan Murid Baru (SPMB)',
            'subtitle' => 'Tahun Pelajaran 2026/2027',
            'school_name' => (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SMP Negeri 3 Kedungreja')
        ]];
    }
@endphp

<section class="hero-custom">
    <!-- Slider Backgrounds -->
    <div class="hero-slider">
        @foreach($heroSlides as $index => $slide)
            <div class="hero-slide {{ $index === 0 ? 'active' : '' }}" 
                 style="background-image: url('{{ asset('storage/' . ($slide['image'] ?? '')) }}');">
                
                <div class="hero-overlay"></div>
                
                <div class="hero-content-custom">
                    <p class="hero-welcome">{{ $slide['welcome_text'] ?? 'Selamat Datang' }}</p>
                    <h1 class="hero-main-title">{{ $slide['main_title'] ?? 'Sistem Penerimaan Murid Baru (SPMB)' }}</h1>
                    <h2 class="hero-school-name">{{ $slide['school_name'] ?? 'SMP Negeri 3 Kedungreja' }}</h2>
                    <p class="hero-year">{{ $slide['subtitle'] ?? 'Tahun Pelajaran 2026/2027' }}</p>
                    
                    <div class="hero-btns-custom">
                        <a href="{{ url(get_setting('home_hero_btn1_link', '/informasi')) }}" class="btn-custom btn-orange">
                            {{ get_setting('home_hero_btn1_text', 'Informasi') }}
                        </a>
                        <a href="{{ url(get_setting('home_hero_btn2_link', '/kuota-pendaftaran')) }}" class="btn-custom btn-glass">
                            {{ get_setting('home_hero_btn2_text', 'Kuota Pendaftaran') }}
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if(count($heroSlides) > 1)
        <div class="slider-dots">
            @foreach($heroSlides as $index => $slide)
                <span class="dot {{ $index === 0 ? 'active' : '' }}" onclick="goToSlide({{ $index }})"></span>
            @endforeach
        </div>
    @endif
</section>

<style>
    .hero-slider {
        position: absolute;
        inset: 0;
        z-index: 0;
    }
    .hero-slide {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        opacity: 0;
        transition: opacity 1s ease-in-out;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .hero-slide.active {
        opacity: 1;
        z-index: 5;
    }
    .slider-dots {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 20;
        display: flex;
        gap: 10px;
    }
    .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: rgba(255,255,255,0.4);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .dot.active {
        background: #f59e0b;
        transform: scale(1.2);
    }
</style>

<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.dot');

    function goToSlide(index) {
        if (slides.length <= 1) return;
        
        slides[currentSlide].classList.remove('active');
        if (dots.length > 0) dots[currentSlide].classList.remove('active');
        
        currentSlide = index;
        
        slides[currentSlide].classList.add('active');
        if (dots.length > 0) dots[currentSlide].classList.add('active');
    }

    function nextSlide() {
        let next = (currentSlide + 1) % slides.length;
        goToSlide(next);
    }

    if (slides.length > 1) {
        setInterval(nextSlide, 7000); // Slide every 7 seconds for better readability
    }
</script>
