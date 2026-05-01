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
    <nav class="header-nav">
        <a href="{{ public_url('/') }}" class="nav-link">Beranda</a>
        <a href="{{ public_url('/informasi') }}" class="nav-link">Informasi</a>
        <a href="{{ public_url('/rekapitulasi') }}" class="nav-link">Rekapitulasi</a>
        <a href="{{ public_url('/kuota-pendaftaran') }}" class="nav-link">Kuota Pendaftaran</a>
        @if(get_setting('enable_peringkat', true))
            <a href="{{ public_url('/peringkat') }}" class="nav-link">Peringkat</a>
        @endif
        <a href="{{ public_url('/statistik') }}" class="nav-link">Statistik</a>
    </nav>
    @if(Auth::check())
        <div style="display: flex; gap: 1rem; align-items: center;">
            @if(Auth::user()->hasRole('input_peserta'))
                <a href="{{ public_url('/pendaftaran') }}" class="admin-link" style="background: #e0e7ff; color: #4338ca;">
                    <span>📋</span>
                    <span>Input Pendaftar</span>
                </a>
            @else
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
        <div style="display: flex; gap: 1rem;">
            <a href="{{ public_url('/login-panitia') }}" class="admin-link" style="background: #e0e7ff; color: #4338ca;">
                <span>👨‍💻</span>
                <span>Login Panitia</span>
            </a>
            <a href="{{ url('/admin') }}" class="admin-link">
                <span>🔒</span>
                <span>Login SPMB</span>
            </a>
        </div>
    @endif
</header>
