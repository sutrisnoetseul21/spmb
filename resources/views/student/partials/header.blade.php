@php
    $appTheme = get_setting('app_theme', 'ocean-blue');
    $headerGradients = [
        'ocean-blue'    => ['from' => '#0077b6', 'to' => '#00b4d8'],
        'forest-green'  => ['from' => '#065f46', 'to' => '#10b981'],
        'royal-purple'  => ['from' => '#4c1d95', 'to' => '#7c3aed'],
        'crimson-red'   => ['from' => '#7f1d1d', 'to' => '#dc2626'],
        'midnight-dark' => ['from' => '#0f172a', 'to' => '#1e293b'],
    ];
    $hg = $headerGradients[$appTheme] ?? $headerGradients['ocean-blue'];
    $headerStyle = "background: linear-gradient(to right, {$hg['from']}, {$hg['to']});";
    $logoTextColor = $hg['from'];
@endphp
<header class="text-white sticky top-0 z-40 shadow-lg" style="{{ $headerStyle }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            <!-- Logo & Brand -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 bg-white/10 p-2 pr-4 rounded-xl border border-white/20 backdrop-blur-md">
                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-lg overflow-hidden p-1">
                    @if(get_setting('site_logo'))
                        <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" class="w-full h-full object-contain">
                    @else
                        <span class="font-bold text-xl" style="color: {{ $logoTextColor }}">P</span>
                    @endif
                </div>
                <div>
                    <h1 class="text-base font-extrabold tracking-tight leading-none text-white">PORTAL SISWA</h1>
                    <p class="text-[9px] font-bold text-white/80 uppercase tracking-widest mt-1">SPMB {{ date('Y') }}</p>
                </div>
            </a>

            <!-- Navigation Menu -->
            <nav class="hidden md:flex items-center gap-2">
                <a href="{{ route('student.dashboard') }}" class="px-4 py-2 rounded-xl text-sm font-bold {{ request()->is('dashboard-siswa') ? 'bg-white/25 text-white' : 'text-white/90 hover:bg-white/10' }}">
                    Dashboard
                </a>
                @if(get_setting('enable_pendaftaran_mandiri', true) && !Auth::guard('student')->check())
                <a href="{{ route('pendaftaran-siswa') }}" class="px-4 py-2 rounded-xl text-sm font-bold {{ request()->is('pendaftaran-siswa') ? 'bg-white/25 text-white' : 'text-white/90 hover:bg-white/10' }}">
                    Pendaftaran
                </a>
                @endif
            </nav>

            <!-- User Actions -->
            <div class="flex items-center gap-4">
                @php
                    $student = Auth::guard('student')->user();
                    $googleData = session('google_auth_data');
                    $name = $student ? $student->nama_lengkap : ($googleData['name'] ?? 'Calon Siswa');
                    $avatar = $student ? $student->avatar : ($googleData['avatar'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($name));
                @endphp
                
                <div class="hidden sm:block text-right">
                    <div class="text-xs font-black text-white leading-none">{{ $name }}</div>
                    <div class="text-[9px] font-bold text-white/70 mt-1 uppercase tracking-tighter">Siswa Aktif</div>
                </div>

                <div class="relative group bg-white/10 p-1 rounded-xl border border-white/20">
                    <img src="{{ $avatar }}" class="w-9 h-9 rounded-lg object-cover">
                </div>

                <form action="{{ route('logout-siswa') }}" method="POST" class="ml-2">
                    @csrf
                    <button type="submit" class="p-2.5 bg-white/10 text-white hover:bg-rose-500 hover:text-white rounded-xl transition-all border border-white/10" title="Keluar">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
