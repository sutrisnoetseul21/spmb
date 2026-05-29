<div class="relative min-h-[600px]">
    @if(!$hasPermission)
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden p-12 text-center space-y-8 animate-in fade-in zoom-in duration-500">
            <div class="relative inline-block">
                <div class="w-32 h-32 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto shadow-inner border-4 border-white ring-8 ring-rose-50/50">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                </div>
                <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-amber-400 rounded-full border-4 border-white flex items-center justify-center text-slate-900 font-black animate-bounce">
                    !
                </div>
            </div>
            
            <div class="max-w-md mx-auto">
                <h3 class="text-2xl font-black text-slate-900 mb-3 tracking-tight uppercase">Akses Tidak Diizinkan</h3>
                <p class="text-slate-500 font-medium leading-relaxed">
                    Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Rekap & Laporan</span>. 
                    Silakan hubungi Administrator untuk mendapatkan akses.
                </p>
            </div>
            
            <div class="pt-6 flex justify-center gap-4">
                <a href="{{ route('dashboard-panitia') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-slate-900 text-white rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-slate-800 transition-all active:scale-95 shadow-xl shadow-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    @else
<div class="space-y-8 animate-in fade-in duration-700">
    <!-- Header & Quick Filters -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
        <div class="bg-gradient-to-br from-[#0f5bd7] via-[#1497de] to-[#14b8a6] p-6 sm:p-10 text-white">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">Rekapitulasi Pendaftaran</h2>
                    <p class="text-blue-100 font-medium mt-1">Pantau perkembangan data pendaftar secara real-time dan akurat.</p>
                </div>
                
                <div class="flex flex-wrap gap-3">
                    <div class="relative min-w-[200px]">
                        <select wire:model.live="admission_path_id" class="w-full bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl px-4 py-3 text-sm font-bold text-white focus:bg-white focus:text-slate-900 transition-all outline-none">
                            <option value="">Semua Jalur</option>
                            @foreach($paths as $path)
                                <option value="{{ $path->id }}">{{ $path->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="relative min-w-[180px]">
                        <select wire:model.live="selected_date" class="w-full bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl px-4 py-3 text-sm font-bold text-white focus:bg-white focus:text-slate-900 transition-all outline-none">
                            <option value="">Semua Tanggal</option>
                            @foreach($availableDates as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button wire:click="exportExcel" class="px-6 py-3 bg-amber-400 hover:bg-amber-500 text-slate-900 text-sm font-black rounded-2xl flex items-center justify-center gap-2 shadow-lg transition-all active:scale-95 uppercase tracking-widest border border-amber-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        Download Laporan
                    </button>
                </div>
            </div>
        </div>

        <!-- Summary Cards Overlay -->
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-slate-100 border-b border-slate-200">
            <div class="p-6 sm:p-8 hover:bg-slate-50/50 transition-colors">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Pendaftar</p>
                <h3 class="text-3xl font-black text-slate-900">{{ number_format($summary['total']) }}</h3>
                <div class="text-[10px] font-bold text-slate-400 mt-1">Sejak awal pembukaan</div>
            </div>
            <div class="p-6 sm:p-8 hover:bg-slate-50/50 transition-colors">
                <p class="text-[10px] font-black text-blue-400 uppercase tracking-widest mb-1">Pendaftar Hari Ini</p>
                <h3 class="text-3xl font-black text-blue-600">{{ number_format($summary['hari_ini']) }}</h3>
                <div class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-500 mt-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                    Update Real-time
                </div>
            </div>
            <div class="p-6 sm:p-8 hover:bg-slate-50/50 transition-colors">
                <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-1">Laki-laki (L)</p>
                <h3 class="text-3xl font-black text-indigo-600">{{ number_format($summary['laki']) }}</h3>
                <div class="text-[10px] font-bold text-slate-400 mt-1">Persentase: {{ $summary['total'] > 0 ? round(($summary['laki'] / $summary['total']) * 100) : 0 }}%</div>
            </div>
            <div class="p-6 sm:p-8 hover:bg-slate-50/50 transition-colors">
                <p class="text-[10px] font-black text-pink-400 uppercase tracking-widest mb-1">Perempuan (P)</p>
                <h3 class="text-3xl font-black text-pink-500">{{ number_format($summary['perempuan']) }}</h3>
                <div class="text-[10px] font-bold text-slate-400 mt-1">Persentase: {{ $summary['total'] > 0 ? round(($summary['perempuan'] / $summary['total']) * 100) : 0 }}%</div>
            </div>
        </div>
    </div>

    <!-- Path Capacity Progress -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($pathRecaps as $recap)
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-lg shadow-slate-200/40 relative overflow-hidden group hover:-translate-y-1 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-xs font-black text-slate-900 uppercase tracking-widest">{{ $recap['path']->nama }}</h4>
                    <span class="text-[10px] font-black {{ $recap['percentage'] >= 90 ? 'text-rose-600' : ($recap['percentage'] >= 70 ? 'text-amber-600' : 'text-emerald-600') }}">
                        {{ $recap['percentage'] }}% TERISI
                    </span>
                </div>
                
                <div class="flex items-end justify-between mb-2">
                    <div>
                        <span class="text-2xl font-black text-slate-900">{{ $recap['registered'] }}</span>
                        <span class="text-xs font-bold text-slate-400">/ {{ $recap['kuota'] }}</span>
                    </div>
                    <div class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter">Sisa: {{ $recap['remaining'] }}</div>
                </div>

                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden border border-slate-50 shadow-inner">
                    <div 
                        class="h-full rounded-full transition-all duration-1000 shadow-sm {{ $recap['percentage'] >= 90 ? 'bg-rose-500' : ($recap['percentage'] >= 70 ? 'bg-amber-400' : 'bg-emerald-500') }}"
                        style="width: {{ $recap['percentage'] }}%"
                    ></div>
                </div>
                
                <!-- Background Decoration -->
                <div class="absolute -right-2 -bottom-2 opacity-[0.03] transform rotate-12 group-hover:scale-110 transition-transform">
                    <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5s-3 1.34-3 3 1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Daily Progress -->
        <!-- Daily Progress -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Tabel Sesuai Jadwal -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
                <div class="p-6 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-lg font-black text-slate-900 tracking-tight">Statistik Pendaftaran Harian</h3>
                    <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-black uppercase tracking-widest">Sesuai Jadwal</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50/50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Tanggal</th>
                                @foreach($paths as $path)
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">{{ $path->nama }}</th>
                                @endforeach
                                <th class="px-6 py-4 text-[10px] font-black text-slate-900 uppercase tracking-widest text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($dailyStats as $stat)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-700">{{ $stat['tanggal'] }}</td>
                                    @foreach($paths as $path)
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <span class="text-sm font-extrabold {{ $stat['paths'][$path->id] > 0 ? 'text-slate-900' : 'text-slate-300' }}">
                                                {{ $stat['paths'][$path->id] }}
                                            </span>
                                        </td>
                                    @endforeach
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center justify-center min-w-[40px] px-2 py-1 bg-blue-50 text-blue-700 rounded-lg text-sm font-black border border-blue-100">
                                            {{ $stat['total_hari_ini'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $paths->count() + 2 }}" class="px-6 py-12 text-center text-slate-400 font-bold italic">Belum ada data pendaftaran jadwal</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="bg-slate-50 p-4 border-t border-slate-200 flex justify-between items-center px-6">
                    <span class="text-xs font-black text-slate-500 uppercase tracking-widest">Total Sesuai Jadwal</span>
                    <span class="text-lg font-black text-slate-900">{{ collect($dailyStats)->sum('total_hari_ini') }}</span>
                </div>
            </div>

            <!-- Tabel Luar Jadwal -->
            @if(count($outOfScheduleDailyStats) > 0)
            <div class="bg-white rounded-3xl border border-rose-200 shadow-xl shadow-rose-200/20 overflow-hidden animate-in fade-in slide-in-from-bottom-4 duration-500">
                <div class="p-6 border-b border-rose-100 flex items-center justify-between bg-rose-50/50">
                    <h3 class="text-lg font-black text-rose-900 tracking-tight">Statistik Pendaftaran Harian <span class="text-rose-500">(Di Luar Jadwal)</span></h3>
                    <span class="px-3 py-1 bg-rose-100 text-rose-600 rounded-lg text-[10px] font-black uppercase tracking-widest">Tidak Sesuai Jadwal</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-rose-50/50 border-b border-rose-100">
                            <tr>
                                <th class="px-6 py-4 text-[10px] font-black text-rose-800 uppercase tracking-widest">Tanggal</th>
                                @foreach($paths as $path)
                                    <th class="px-6 py-4 text-[10px] font-black text-rose-800 uppercase tracking-widest text-center">{{ $path->nama }}</th>
                                @endforeach
                                <th class="px-6 py-4 text-[10px] font-black text-rose-900 uppercase tracking-widest text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rose-50">
                            @foreach($outOfScheduleDailyStats as $stat)
                                <tr class="hover:bg-rose-50/30 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-rose-700">{{ $stat['tanggal'] }}</td>
                                    @foreach($paths as $path)
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <span class="text-sm font-extrabold {{ $stat['paths'][$path->id] > 0 ? 'text-rose-900' : 'text-rose-300' }}">
                                                {{ $stat['paths'][$path->id] }}
                                            </span>
                                        </td>
                                    @endforeach
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center justify-center min-w-[40px] px-2 py-1 bg-rose-100 text-rose-700 rounded-lg text-sm font-black border border-rose-200">
                                            {{ $stat['total_hari_ini'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="bg-rose-50/80 p-4 border-t border-rose-100 flex justify-between items-center px-6">
                    <span class="text-xs font-black text-rose-600 uppercase tracking-widest">Total Tidak Sesuai Jadwal</span>
                    <span class="text-lg font-black text-rose-900">{{ collect($outOfScheduleDailyStats)->sum('total_hari_ini') }}</span>
                </div>
            </div>
            @endif

            <!-- Tabel Data Siswa Anomali -->
            @if(count($anomalousStudents) > 0)
            <div class="bg-white rounded-3xl border border-amber-200 shadow-xl shadow-amber-200/20 overflow-hidden animate-in fade-in slide-in-from-bottom-4 duration-500 delay-100">
                <div class="p-6 border-b border-amber-100 flex items-center justify-between bg-amber-50/50">
                    <div>
                        <h3 class="text-lg font-black text-amber-900 tracking-tight">Data Siswa Analisis</h3>
                        <p class="text-xs font-bold text-amber-700 mt-1">Siswa mendaftar di luar jadwal atau data jarak/nilai di luar range</p>
                    </div>
                    <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-lg text-[10px] font-black uppercase tracking-widest">{{ count($anomalousStudents) }} Siswa</span>
                </div>
                <div class="overflow-x-auto max-h-[500px] custom-scrollbar">
                    <table class="w-full text-left relative">
                        <thead class="bg-amber-50/80 backdrop-blur border-b border-amber-200 sticky top-0 z-10">
                            <tr>
                                <th class="px-6 py-4 text-[10px] font-black text-amber-700 uppercase tracking-widest">Siswa</th>
                                <th class="px-6 py-4 text-[10px] font-black text-amber-700 uppercase tracking-widest">Tanggal</th>
                                <th class="px-6 py-4 text-[10px] font-black text-amber-700 uppercase tracking-widest">Jalur</th>
                                <th class="px-6 py-4 text-[10px] font-black text-amber-700 uppercase tracking-widest text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-amber-100">
                            @foreach($anomalousStudents as $student)
                                <tr class="hover:bg-amber-50/30 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-black text-slate-900">{{ $student->nama_lengkap }}</div>
                                        <div class="text-[10px] font-bold text-slate-500 mt-0.5">{{ $student->nisn }} &bull; {{ $student->schoolOfOrigin->nama ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-xs font-bold {{ $student->is_out_of_schedule ? 'text-rose-600 bg-rose-50 px-2 py-1 rounded-lg' : 'text-slate-600' }}">
                                            {{ \Carbon\Carbon::parse($student->tanggal_mendaftar)->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-xs font-black text-slate-700">{{ $student->admissionPath->nama ?? '-' }}</span>
                                        @if($student->is_out_of_range)
                                            <div class="text-[9px] font-black text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded uppercase tracking-wider mt-1 inline-block">Data Diluar Range / Kosong</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex px-2 py-1 text-[10px] font-black uppercase tracking-widest rounded-lg 
                                            {{ $student->status_seleksi === 'verified' ? 'bg-emerald-50 text-emerald-600' : 
                                              ($student->status_seleksi === 'accepted' ? 'bg-blue-50 text-blue-600' : 'bg-slate-100 text-slate-600') }}">
                                            {{ $student->status_seleksi }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        <!-- Distribution Sidebars -->
        <div class="space-y-6">
            @foreach($distributionStats as $dist)
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
                    <div class="p-6 border-b border-slate-200 bg-slate-50/50">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white shadow-sm border border-slate-200 flex items-center justify-center text-blue-600">
                                @if($dist['type'] === 'jarak')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a7.5 7.5 0 1115 0z"/></svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a4.242 4.242 0 01.972-6.593l.574-.31a.45.45 0 00-.142-.851h-5.803a.45.45 0 00-.142.851l.574.31a4.242 4.242 0 01.972 6.593"/></svg>
                                @endif
                            </div>
                            <div>
                                <h4 class="text-sm font-black text-slate-900 leading-tight">{{ $dist['path']->nama }}</h4>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Distribusi {{ $dist['type'] === 'jarak' ? 'Jarak' : 'Nilai' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 space-y-5">
                        @php $maxCount = collect($dist['stats'])->max('count') ?: 1; @endphp
                        @foreach($dist['stats'] as $stat)
                            <div class="group">
                                <div class="flex items-center justify-between mb-1.5 px-1">
                                    <span class="text-xs font-bold text-slate-600">{{ $stat['name'] }}</span>
                                    <span class="text-xs font-black text-slate-900">{{ number_format($stat['count']) }}</span>
                                </div>
                                <div class="w-full h-2.5 bg-slate-50 rounded-full overflow-hidden border border-slate-200 shadow-inner">
                                    <div 
                                        class="h-full rounded-full bg-gradient-to-r transition-all duration-1000 shadow-sm"
                                        style="width: {{ ($stat['count'] / $maxCount) * 100 }}%; 
                                               background-image: linear-gradient(to right, {{ $dist['type'] === 'jarak' ? '#3b82f6, #60a5fa' : '#8b5cf6, #a78bfa' }});"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
