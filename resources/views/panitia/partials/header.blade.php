<header class="hdr">
    <div class="hdr-inner">
        <!-- Logo & Brand -->
        <div class="hdr-brand">
            <div class="hdr-logo-box">
                @if(get_setting('site_logo'))
                    <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" class="hdr-logo-img">
                @else
                    <div class="hdr-logo-fallback">P</div>
                @endif
            </div>
            <div>
                <div class="hdr-title">PORTAL SPMB</div>
                <div class="hdr-subtitle">{{ (isset($currentSchool) && $currentSchool) ? strtoupper($currentSchool->nama_sekolah) : 'PENDAFTARAN' }}</div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="hdr-nav">
            <a href="{{ public_url('/dashboard-panitia') }}" class="nav-item {{ request()->is('dashboard-panitia') ? 'active' : '' }}">
                Beranda
            </a>
            <a href="{{ public_url('/pendaftaran') }}" class="nav-item {{ request()->is('pendaftaran') ? 'active' : '' }}">
                Pendaftaran
            </a>
            <a href="{{ public_url('/pindah-jalur') }}" class="nav-item {{ request()->is('pindah-jalur') ? 'active' : '' }}">
                Pindah Jalur
            </a>
            <a href="{{ public_url('/live-ranking') }}" class="nav-item {{ request()->is('live-ranking*') ? 'active' : '' }}">
                Live Ranking
            </a>
        </nav>

        <!-- User Actions -->
        <div class="hdr-actions">
            <div class="user-dropdown" x-data="{ open: false }">
                <button class="hdr-user-btn" @click="open = !open">
                    {{ Auth::user()->name }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.7; transition: transform 0.3s;" :style="open ? 'transform: rotate(180deg)' : ''"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="hdr-dropdown-menu" x-show="open" @click.away="open = false" x-transition x-cloak>
                    <a href="{{ url('/admin/profile') }}" class="hdr-dropdown-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        Profil
                    </a>
                    <a href="{{ url('/admin/profile#password') }}" class="hdr-dropdown-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        Ganti Password
                    </a>
                    <div class="hdr-dropdown-divider"></div>
                    <form method="POST" action="{{ public_url('/logout-panitia') }}">
                        @csrf
                        <button type="submit" class="hdr-dropdown-item hdr-dropdown-logout">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
