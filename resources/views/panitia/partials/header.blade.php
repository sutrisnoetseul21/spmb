<header class="header text-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 h-20 flex items-center justify-between">
        <!-- Logo & Brand -->
        <div class="flex items-center gap-3 bg-white/10 p-2 pr-4 rounded-xl border border-white/20 backdrop-blur-md">
            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-lg overflow-hidden p-1">
                @if(get_setting('site_logo'))
                    <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" class="w-full h-full object-contain">
                @else
                    <div class="text-blue-600 font-bold text-xl">P</div>
                @endif
            </div>
            <div>
                <div class="font-extrabold leading-none text-lg">PORTAL SPMB</div>
                <div class="text-[10px] opacity-80 font-bold uppercase tracking-wider">{{ (isset($currentSchool) && $currentSchool) ? strtoupper($currentSchool->nama_sekolah) : 'PENDAFTARAN' }}</div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="hidden md:flex items-center gap-3">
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
        <div class="flex items-center gap-3">
            <div class="user-dropdown" x-data="{ open: false }">
                <button class="bg-white/10 px-4 py-2 rounded-full border border-white/20 text-sm font-bold backdrop-blur-md flex items-center gap-2 hover:bg-white/20 transition-all" @click="open = !open">
                    {{ Auth::user()->name }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.7; transition: transform 0.3s;" :style="open ? 'transform: rotate(180deg)' : ''"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="absolute top-full right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-200 p-2 z-[1001] text-slate-800" x-show="open" @click.away="open = false" x-transition x-cloak>
                    <a href="{{ url('/admin/profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-100 rounded-lg transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        Profil
                    </a>
                    <a href="{{ url('/admin/profile#password') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-100 rounded-lg transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        Ganti Password
                    </a>
                    <div class="h-px bg-slate-100 my-1 mx-2"></div>
                    <form method="POST" action="{{ public_url('/logout-panitia') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 rounded-lg transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1-2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
    :root {
        --header-from: #0077b6;
        --header-to: #00b4d8;
    }
    .header {
        background: linear-gradient(135deg, var(--header-from) 0%, var(--header-to) 100%);
    }
    .nav-item {
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        padding: 0.6rem 1rem;
        border-radius: 0.75rem;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .nav-item:hover { background: rgba(255, 255, 255, 0.15); color: #fff; transform: translateY(-1px); }
    .nav-item.active { background: rgba(255, 255, 255, 0.25); color: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    [x-cloak] { display: none !important; }
</style>
