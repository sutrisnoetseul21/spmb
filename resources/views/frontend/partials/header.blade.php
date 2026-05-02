<header class="header w-full text-white shadow-lg sticky top-0 z-[1000]">
    <div class="max-w-7xl mx-auto px-4 h-20 flex items-center justify-between">
        <!-- Logo & Brand -->
        <a href="{{ public_url('/') }}" class="flex items-center gap-3 bg-white/10 p-2 pr-4 rounded-xl border border-white/20 backdrop-blur-md transition-all hover:bg-white/20">
            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-lg overflow-hidden p-1">
                @if(get_setting('site_logo'))
                    <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" class="w-full h-full object-contain">
                @else
                    <div class="text-blue-600 font-bold text-xl">S</div>
                @endif
            </div>
            <div>
                <div class="font-extrabold leading-none text-lg">{{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</div>
                <div class="text-[10px] opacity-80 font-bold uppercase tracking-wider">Portal Pendaftaran</div>
            </div>
        </a>

        <!-- Navigation Menu (Desktop) -->
        <nav class="hidden lg:flex items-center gap-2">
            <a href="{{ public_url('/') }}" class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                Beranda
            </a>
            <a href="{{ public_url('/informasi') }}" class="nav-item {{ request()->is('informasi*') ? 'active' : '' }}">
                Informasi
            </a>
            <a href="{{ public_url('/rekapitulasi') }}" class="nav-item {{ request()->is('rekapitulasi*') ? 'active' : '' }}">
                Rekapitulasi
            </a>
            <a href="{{ public_url('/kuota-pendaftaran') }}" class="nav-item {{ request()->is('kuota-pendaftaran*') ? 'active' : '' }}">
                Kuota
            </a>
            @if(get_setting('enable_peringkat', true))
                <a href="{{ public_url('/peringkat') }}" class="nav-item {{ request()->is('peringkat*') ? 'active' : '' }}">
                    Peringkat
                </a>
            @endif
        </nav>

        <!-- User Actions -->
        <div class="flex items-center gap-3">
            @if(Auth::check())
                <div class="user-dropdown relative" x-data="{ open: false }">
                    <button class="bg-white/10 px-4 py-2 rounded-full border border-white/20 text-sm font-bold backdrop-blur-md flex items-center gap-2 hover:bg-white/20 transition-all" @click="open = !open">
                        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center text-[10px]">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.7; transition: transform 0.3s;" :style="open ? 'transform: rotate(180deg)' : ''"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                    <div class="absolute top-full right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-slate-200 p-2 z-[1001] text-slate-800" x-show="open" @click.away="open = false" x-transition x-cloak>
                        <div class="px-4 py-2 border-bottom border-slate-100 mb-1">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Akun Terhubung</p>
                            <p class="text-sm font-bold text-slate-700 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="h-px bg-slate-100 my-1"></div>
                        
                        @if(Auth::user()->hasAnyRole(['input_peserta', 'superadmin', 'admin_sekolah']))
                            <a href="{{ public_url('/dashboard-panitia') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                                Dashboard Panitia
                            </a>
                        @endif

                        @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']))
                            <a href="{{ url('/admin') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-100 rounded-lg transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                Panel Admin
                            </a>
                        @endif

                        <div class="h-px bg-slate-100 my-1"></div>
                        <form method="POST" action="{{ public_url('/logout-panitia') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 rounded-lg transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ public_url('/login-panitia') }}" class="bg-yellow-400 hover:bg-yellow-500 text-slate-900 px-6 py-2.5 rounded-full font-bold text-sm shadow-lg shadow-yellow-400/20 transition-all hover:scale-105 active:scale-95 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    Login
                </a>
            @endif

            <!-- Mobile Menu Toggle -->
            <button class="lg:hidden p-2 bg-white/10 rounded-lg border border-white/20" @click="$dispatch('toggle-mobile-menu')">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-data="{ open: false }" @toggle-mobile-menu.window="open = !open" x-show="open" x-transition.opacity class="fixed inset-0 z-[1100] lg:hidden" x-cloak>
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="open = false"></div>
        <div class="absolute right-0 top-0 bottom-0 w-72 bg-white shadow-2xl flex flex-col p-6" x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0">
            <div class="flex items-center justify-between mb-8">
                <span class="font-extrabold text-slate-800">Menu Navigasi</span>
                <button @click="open = false" class="p-2 text-slate-400 hover:text-slate-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            
            <nav class="flex flex-col gap-2">
                <a href="{{ public_url('/') }}" class="mobile-nav-item {{ request()->is('/') ? 'active' : '' }}">Beranda</a>
                <a href="{{ public_url('/informasi') }}" class="mobile-nav-item {{ request()->is('informasi*') ? 'active' : '' }}">Informasi</a>
                <a href="{{ public_url('/rekapitulasi') }}" class="mobile-nav-item {{ request()->is('rekapitulasi*') ? 'active' : '' }}">Rekapitulasi</a>
                <a href="{{ public_url('/kuota-pendaftaran') }}" class="mobile-nav-item {{ request()->is('kuota-pendaftaran*') ? 'active' : '' }}">Kuota</a>
                @if(get_setting('enable_peringkat', true))
                    <a href="{{ public_url('/peringkat') }}" class="mobile-nav-item {{ request()->is('peringkat*') ? 'active' : '' }}">Peringkat</a>
                @endif
            </nav>

            <div class="mt-auto pt-6 border-t border-slate-100">
                @if(Auth::check())
                     <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl mb-4">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="overflow-hidden">
                            <p class="font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] text-slate-500 truncate">{{ Auth::user()->email }}</p>
                        </div>
                     </div>
                @else
                    <a href="{{ public_url('/login-panitia') }}" class="flex items-center justify-center gap-2 w-full bg-blue-600 text-white py-3 rounded-xl font-bold shadow-lg shadow-blue-600/20">
                        Login Petugas
                    </a>
                @endif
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
    
    .mobile-nav-item {
        padding: 1rem;
        border-radius: 0.75rem;
        font-weight: 700;
        color: #475569;
        transition: all 0.2s;
    }
    .mobile-nav-item:hover { background: #f1f5f9; color: #1e293b; }
    .mobile-nav-item.active { background: #eff6ff; color: #2563eb; }

    [x-cloak] { display: none !important; }
</style>
