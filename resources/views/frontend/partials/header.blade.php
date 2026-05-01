<header class="header">
    <div class="header-brand">
        <a href="{{ public_url('/') }}" style="display: flex; align-items: center; gap: 0.75rem; text-decoration: none;">
            @if(get_setting('site_logo'))
                <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" class="header-logo">
            @else
                <div class="header-logo-fallback">S</div>
            @endif
            <span class="header-title">{{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</span>
        </a>
    </div>

    <!-- Hamburger Toggle -->
    <button class="mobile-nav-toggle" id="mobile-nav-toggle" aria-label="Menu Utama">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
    </button>

    <div class="header-nav-wrapper" id="header-nav-wrapper">
        <nav class="header-nav">
            <a href="{{ public_url('/') }}" class="nav-link">Beranda</a>
            <a href="{{ public_url('/informasi') }}" class="nav-link">Informasi</a>
            <a href="{{ public_url('/rekapitulasi') }}" class="nav-link">Rekapitulasi</a>
            <a href="{{ public_url('/kuota-pendaftaran') }}" class="nav-link">Kuota Pendaftaran</a>
            @if(get_setting('enable_peringkat', true))
                <a href="{{ public_url('/peringkat') }}" class="nav-link">Peringkat</a>
            @endif
        </nav>

        <div class="header-actions">
            @if(Auth::check())
            <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                @if(Auth::user()->hasAnyRole(['input_peserta', 'superadmin', 'admin_sekolah']))
                    <a href="{{ public_url('/pendaftaran') }}" class="admin-link" style="background: #e0e7ff; color: #4338ca;">
                        <span>📋</span>
                        <span>Input Pendaftar</span>
                    </a>
                @endif
                
                @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']))
                    <a href="{{ url('/admin') }}" class="admin-link">
                        <span>🔒</span>
                        <span>Dashboard Admin</span>
                    </a>
                @endif

                <form method="POST" action="{{ public_url('/logout-panitia') }}" style="display:inline;">

                        @csrf
                        <button type="submit" class="admin-link" style="background: #fee2e2; color: #b91c1c; border:none; cursor:pointer;">
                            <span>🚪</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ public_url('/login-panitia') }}" class="admin-link">
                    <span>🔒</span>
                    <span>Login</span>
                </a>
            @endif
        </div>
    </div>
</header>

<style>
    /* Reset & Base Header Styles */
    .header {
        position: sticky; top: 0; width: 100%;
        padding: 0.75rem 1.5rem;
        display: flex; justify-content: space-between; align-items: center;
        z-index: 1000;
        background: linear-gradient(90deg, #00b4d8 0%, #0077b6 100%);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    }
    .header-brand {
        display: flex; align-items: center; gap: 0.75rem;
        background: white; padding: 0.25rem 0.75rem; border-radius: 0.5rem;
    }
    .header-logo { height: 2.25rem; width: auto; }
    .header-logo-fallback {
        width: 2rem; height: 2rem; background: #0077b6; color: white;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; border-radius: 0.375rem;
    }
    .header-title { font-weight: 800; font-size: 1rem; color: #0f172a; white-space: nowrap; }

    /* Nav Styles */
    .header-nav { display: flex; gap: 1rem; align-items: center; }
    .nav-link {
        font-size: 0.875rem; font-weight: 700; color: rgba(255,255,255,0.95);
        text-decoration: none; transition: all 0.2s;
        padding: 0.5rem 0.25rem;
    }
    .nav-link:hover { color: white; opacity: 1; }

    /* Actions & Buttons */
    .admin-link {
        display: inline-flex; align-items: center; gap: 0.375rem;
        padding: 0.5rem 1.25rem; border-radius: 0.5rem;
        font-size: 0.875rem; font-weight: 700; color: #000;
        background: #ffcc00; text-decoration: none;
        transition: all 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        border: none; cursor: pointer;
    }
    .admin-link:hover { background: #e6b800; transform: translateY(-1px); }

    /* Mobile Toggle */
    .mobile-nav-toggle {
        display: none; background: rgba(255,255,255,0.15); border: none;
        color: white; padding: 0.5rem; border-radius: 0.5rem; cursor: pointer;
        transition: background 0.2s;
    }
    .mobile-nav-toggle:hover { background: rgba(255,255,255,0.25); }

    /* Responsive Logic */
    @media (max-width: 991px) {
        .header { padding: 0.75rem 1rem; }
        .mobile-nav-toggle { display: block; }
        
        .header-nav-wrapper {
            display: none; position: absolute; top: 100%; left: 0; right: 0;
            background: #0077b6; padding: 1.5rem; flex-direction: column;
            gap: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }
        .header-nav-wrapper.active { display: flex; }
        
        .header-nav { flex-direction: column; align-items: flex-start; width: 100%; }
        .nav-link { width: 100%; padding: 0.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .header-actions { width: 100%; pt: 0.5rem; }
    }

    @media (min-width: 992px) {
        .header-nav-wrapper { display: flex; align-items: center; gap: 2rem; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('mobile-nav-toggle');
        const wrapper = document.getElementById('header-nav-wrapper');
        
        if (toggle && wrapper) {
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                wrapper.classList.toggle('active');
            });
            
            // Close menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!wrapper.contains(e.target) && !toggle.contains(e.target)) {
                    wrapper.classList.remove('active');
                }
            });
        }
    });
</script>
