<section class="hero-custom">
    <div class="hero-overlay"></div>
    <div class="hero-content-custom">
        <p class="hero-welcome">Selamat Datang</p>
        <h1 class="hero-main-title">Sistem Penerimaan Murid Baru (SPMB)</h1>
        <p class="hero-year">Tahun {{ date('Y') }}</p>
        <h2 class="hero-school-name">{{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</h2>
        
        <div class="hero-btns-custom">
            <a href="#" class="btn-custom btn-orange">
                Profil Sekolah
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
            <a href="#" class="btn-custom btn-glass">Hubungi Kami</a>
        </div>
    </div>
</section>
