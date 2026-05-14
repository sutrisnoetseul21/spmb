<header class="hdr" x-data="{ mobileMenuOpen: false }">
    <div class="hdr-inner">
        <!-- Logo & Brand -->
        <a href="{{ url('/') }}" class="hdr-brand">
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
        </a>

        <!-- Navigation Menu (Desktop) -->
        <nav class="hdr-nav">
            <a href="{{ public_url('/dashboard-panitia') }}" class="nav-item {{ request()->is('dashboard-panitia') ? 'active' : '' }}">
                Beranda
            </a>
            @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['ukur_jarak']) && Auth::user()->dashboard_permissions['ukur_jarak']))
            <a href="{{ public_url('/ukur-jarak') }}" class="nav-item {{ request()->is('ukur-jarak') ? 'active' : '' }}">
                Ukur Jarak
            </a>
            @endif
            @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['registrasi']) && Auth::user()->dashboard_permissions['registrasi']))
            <a href="{{ public_url('/pendaftaran') }}" class="nav-item {{ request()->is('pendaftaran') ? 'active' : '' }}">
                Registrasi
            </a>
            @endif
            @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['daftar_peserta']) && Auth::user()->dashboard_permissions['daftar_peserta']) || (isset(Auth::user()->dashboard_permissions['berkas_siswa']) && Auth::user()->dashboard_permissions['berkas_siswa']))
            <a href="{{ public_url('/daftar-peserta') }}" class="nav-item {{ request()->is('daftar-peserta') ? 'active' : '' }}">
                Data Siswa
            </a>
            @endif
            @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['cetak_berkas']) && Auth::user()->dashboard_permissions['cetak_berkas']))
            <a href="{{ public_url('/cetak-berkas') }}" class="nav-item {{ request()->is('cetak-berkas') ? 'active' : '' }}">
                Cetak Berkas
            </a>
            @endif
            @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['berkas_siswa']) && Auth::user()->dashboard_permissions['berkas_siswa']))
            <a href="{{ public_url('/pendaftaran/berkas') }}" class="nav-item {{ request()->is('pendaftaran/berkas*') ? 'active' : '' }}">
                Upload Berkas
            </a>
            @endif
        </nav>

        <!-- User Actions -->
        <div class="hdr-actions">
            <div class="user-dropdown" x-data="{ open: false }">
                <button class="hdr-user-btn" @click="open = !open">
                    <span class="hdr-user-name">{{ Auth::user()->name }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.7; transition: transform 0.3s;" :style="open ? 'transform: rotate(180deg)' : ''"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="hdr-dropdown-menu" x-show="open" @click.away="open = false" x-transition x-cloak>
                    <a href="{{ url('/') }}" class="hdr-dropdown-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        Beranda Utama
                    </a>
                    
                    @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']))
                        <a href="{{ public_url('/pengaturan-aplikasi') }}" class="hdr-dropdown-item hdr-dropdown-item-blue" style="color: #2563eb;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                            Pengaturan Aplikasi
                        </a>
                    @endif

                    <div class="hdr-dropdown-divider"></div>

                    <a href="{{ url('/adminspmb/profile') }}" class="hdr-dropdown-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        Edit Profil
                    </a>
                    <a href="{{ url('/adminspmb/profile#password') }}" class="hdr-dropdown-item">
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

            <!-- Mobile Menu Toggle -->
            <button class="hdr-mobile-toggle" @click="mobileMenuOpen = !mobileMenuOpen">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileMenuOpen" x-transition.opacity class="mobile-overlay" x-cloak>
        <div class="mobile-backdrop" @click="mobileMenuOpen = false"></div>
        <div class="mobile-drawer" x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0">
            <div class="mobile-drawer-header">
                <span class="mobile-drawer-title">Menu Panitia</span>
                <button @click="mobileMenuOpen = false" class="mobile-drawer-close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            
            <nav class="mobile-drawer-nav">
                <a href="{{ public_url('/dashboard-panitia') }}" class="mobile-nav-item {{ request()->is('dashboard-panitia') ? 'active' : '' }}">Beranda</a>
                @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['ukur_jarak']) && Auth::user()->dashboard_permissions['ukur_jarak']))
                <a href="{{ public_url('/ukur-jarak') }}" class="mobile-nav-item {{ request()->is('ukur-jarak') ? 'active' : '' }}">Ukur Jarak</a>
                @endif
                @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['registrasi']) && Auth::user()->dashboard_permissions['registrasi']))
                <a href="{{ public_url('/pendaftaran') }}" class="mobile-nav-item {{ request()->is('pendaftaran') ? 'active' : '' }}">Registrasi</a>
                @endif
                @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['daftar_peserta']) && Auth::user()->dashboard_permissions['daftar_peserta']) || (isset(Auth::user()->dashboard_permissions['berkas_siswa']) && Auth::user()->dashboard_permissions['berkas_siswa']))
                <a href="{{ public_url('/daftar-peserta') }}" class="mobile-nav-item {{ request()->is('daftar-peserta') ? 'active' : '' }}">Data Siswa</a>
                @endif
                @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['cetak_berkas']) && Auth::user()->dashboard_permissions['cetak_berkas']))
                <a href="{{ public_url('/cetak-berkas') }}" class="mobile-nav-item {{ request()->is('cetak-berkas') ? 'active' : '' }}">Cetak Berkas</a>
                @endif
                @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['berkas_siswa']) && Auth::user()->dashboard_permissions['berkas_siswa']))
                <a href="{{ public_url('/pendaftaran/berkas') }}" class="mobile-nav-item {{ request()->is('pendaftaran/berkas*') ? 'active' : '' }}">Upload Berkas</a>
                @endif
            </nav>

            <div class="mobile-drawer-footer">
                <div class="mobile-user-info">
                    <div class="mobile-user-avatar">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="mobile-user-meta">
                        <p class="mobile-user-name">{{ Auth::user()->name }}</p>
                        <p class="mobile-user-email">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ public_url('/logout-panitia') }}" style="margin-top: 1rem;">
                    @csrf
                    <button type="submit" class="mobile-login-btn" style="width: 100%; border: none; cursor: pointer;">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
