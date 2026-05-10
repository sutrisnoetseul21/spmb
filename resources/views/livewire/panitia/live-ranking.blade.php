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
                    Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Live Ranking</span>. 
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
<div class="space-y-6">
    <!-- Path Navigation Tabs -->
    <div class="bg-white p-2 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 flex flex-wrap gap-2">
        @foreach($availablePaths as $p)
            <button 
                wire:click="$set('pathId', {{ $p->id }})"
                class="flex-1 min-w-[150px] px-6 py-4 rounded-2xl transition-all group {{ $pathId == $p->id ? 'bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] text-white shadow-lg shadow-blue-200' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }}"
            >
                <div class="text-[10px] font-black uppercase tracking-[0.2em] opacity-70 mb-1 group-hover:opacity-100 transition-opacity">Jalur</div>
                <div class="text-sm font-black truncate">{{ $p->nama }}</div>
            </button>
        @endforeach
    </div>

    <!-- Main Content Area -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
        <!-- Header with Search -->
        <div class="p-6 sm:p-8 border-b border-slate-200 bg-slate-50/50 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Live Ranking: {{ $path?->nama ?? '-' }}</h3>
                <p class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-widest">Seleksi Berdasarkan: <span class="text-blue-600">{{ $path?->dasar_seleksi == 'nilai' ? 'Total Nilai' : 'Jarak Terdekat' }}</span> • Kuota: {{ $path?->kuota ?? 0 }}</p>
            </div>

            <div class="relative w-full max-w-sm">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    class="w-full pl-11 pr-4 py-3.5 bg-white border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm placeholder:text-slate-400 transition-all shadow-sm"
                    placeholder="Cari siswa dalam jalur ini..."
                >
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center w-24">Rank</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Siswa</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Kriteria</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($students as $student)
                        <tr class="hover:bg-slate-50/80 transition-all group">
                            <td class="px-8 py-6 whitespace-nowrap text-center">
                                <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl text-lg font-black {{ $student->is_safe ? 'bg-blue-50 text-blue-700 border-2 border-blue-100' : 'bg-slate-100 text-slate-400 border-2 border-slate-300' }}">
                                    {{ $student->rank_number }}
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="text-sm font-black text-slate-900 group-hover:text-blue-600 transition-colors">{{ $student->nama_lengkap }}</div>
                                <div class="text-[10px] text-slate-400 font-bold tracking-wider mt-0.5">NISN: {{ $student->nisn }} • NO: {{ $student->no_pendaftaran }}</div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-center">
                                @if($path?->dasar_seleksi == 'nilai')
                                    <div class="text-sm font-black text-indigo-600">{{ $student->studentGrade?->skor_akhir ?? '0.00' }}</div>
                                    <div class="text-[9px] font-bold text-slate-400 uppercase">Poin Prestasi</div>
                                @else
                                    <div class="text-sm font-black text-amber-600">{{ number_format($student->jarak_sekolah_meter) }} m</div>
                                    <div class="text-[9px] font-bold text-slate-400 uppercase">Radius Zonasi</div>
                                @endif
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-center">
                                @if($student->is_safe)
                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-[10px] font-black bg-emerald-50 text-emerald-700 border-2 border-emerald-100 uppercase tracking-widest shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Aman
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-[10px] font-black bg-rose-50 text-rose-600 border-2 border-rose-100 uppercase tracking-widest opacity-70">
                                        Tergeser
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center bg-slate-50/30">
                                <div class="w-16 h-16 bg-white border border-slate-200 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm text-slate-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </div>
                                <h3 class="text-base font-black text-slate-900 mb-1">Belum ada data peringkat</h3>
                                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest">Siswa akan muncul di sini setelah diverifikasi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer / Pagination -->
        @if($students->hasPages())
            <div class="px-8 py-6 bg-slate-50 border-t border-slate-200">
                {{ $students->links() }}
            </div>
        @endif
    </div>
    @endif
</div>
