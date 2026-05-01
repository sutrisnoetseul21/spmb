<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="hero-title">{{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</h1>
        <p class="hero-subtitle">Selamat Datang di Website Resmi Sekolah</p>
        <div class="hero-btns">
            <a href="#" class="btn btn-primary">
                Profil Sekolah
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
            <a href="#" class="btn btn-outline">Hubungi Kami</a>
        </div>
    </div>
</section>
