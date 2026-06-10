@php
    $total = $students->total();
    $firstItem = $students->firstItem() ?? 0;
    $lastItem = $students->lastItem() ?? 0;
    $pageStart = max(1, $students->currentPage() - 1);
    $pageEnd = min($students->lastPage(), $students->currentPage() + 1);
@endphp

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
                    Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Verifikasi & Pengumuman</span>. 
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
    <!-- Sticky Tabs Container -->
    <div class="sticky top-20 z-40 space-y-2">
        <!-- Tab Navigation -->
        <div class="bg-white/90 backdrop-blur-md p-2 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 flex flex-wrap gap-2">
            @php
                $tabs = [
                    ['id' => 'verifikasi', 'label' => 'Verifikasi', 'icon' => '🛡️'],
                    ['id' => 'diterima', 'label' => 'Siswa Diterima', 'icon' => '✅'],
                    ['id' => 'ditolak', 'label' => 'Siswa Ditolak', 'icon' => '🚫'],
                ];
            @endphp
            @foreach($tabs as $tab)
                <button 
                    wire:click="setTab('{{ $tab['id'] }}')"
                    class="flex-1 min-w-[120px] px-4 py-3 rounded-2xl transition-all flex items-center justify-center gap-2 {{ $activeTab == $tab['id'] ? 'bg-[#0f5bd7] text-white shadow-lg shadow-blue-200' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }}"
                >
                    <span class="text-lg">{{ $tab['icon'] }}</span>
                    <span class="text-xs font-black uppercase tracking-wider hidden sm:inline">{{ $tab['label'] }}</span>
                </button>
            @endforeach
        </div>

        <!-- Sub-Tab Jalur Pendaftaran -->
        <div class="bg-white/90 backdrop-blur-md p-2 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 flex flex-wrap gap-2">
            @foreach($paths as $p)
                <button 
                    wire:click="$set('pathFilter', {{ $p->id }})"
                    class="flex-1 min-w-[120px] px-4 py-3 rounded-2xl transition-all flex items-center justify-center gap-2 {{ $pathFilter == $p->id ? 'bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] text-white shadow-lg shadow-blue-200' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }}"
                >
                    <span class="text-xs font-black uppercase tracking-wider">{{ $p->nama }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session()->has('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500 shadow-sm">
            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <span class="text-xs font-bold">{{ session('success') }}</span>
        </div>
    @endif
    @if(session()->has('error'))
        <div class="p-4 bg-red-50 border border-red-100 text-red-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500 shadow-sm">
            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <span class="text-xs font-bold">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Content Sections -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
        
        <!-- Header & Filters -->
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex-1 w-full max-w-md relative">
                <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" wire:model.live.debounce.1500ms="search" placeholder="Cari nama, NISN, atau no daftar..." class="w-full pl-12 pr-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-semibold text-sm transition-all placeholder-slate-400">
            </div>
            
            <div class="w-full md:w-auto flex items-center gap-3">
                <button 
                    wire:click="exportExcel"
                    class="w-full md:w-auto px-5 py-3 bg-white border-2 border-slate-200 text-emerald-600 hover:border-emerald-500 hover:bg-emerald-50 rounded-2xl font-bold text-xs transition-all flex items-center justify-center gap-2 shadow-sm"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                    Excel
                </button>

                @if($activeTab === 'verifikasi')
                    @if(count($selectedStudents) > 0)
                        <button 
                            wire:click="confirmAction(null, 'bulk_accepted')"
                            class="w-full md:w-auto px-5 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-emerald-200 active:scale-95 transition-all flex items-center justify-center gap-2 whitespace-nowrap"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Terima Massal ({{ count($selectedStudents) }})
                        </button>
                        <button 
                            wire:click="confirmAction(null, 'bulk_rejected')"
                            class="w-full md:w-auto px-5 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-rose-200 active:scale-95 transition-all flex items-center justify-center gap-2 whitespace-nowrap"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Tolak Massal ({{ count($selectedStudents) }})
                        </button>
                    @else
                        <button 
                            disabled
                            class="w-full md:w-auto px-5 py-3 bg-slate-300 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest cursor-not-allowed transition-all flex items-center justify-center gap-2 whitespace-nowrap"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Aksi Massal (0)
                        </button>
                    @endif
                @endif
            </div>
        </div>

        <!-- Quota Status Bar -->
        <div class="bg-blue-50/50 border-b border-blue-100 p-6 flex gap-4 overflow-x-auto snap-x hide-scrollbar">
            @foreach($paths as $path)
                @php
                    $count = 0;
                    $label = '';
                    if ($activeTab === 'verifikasi') {
                        $count = $path->verified_count;
                        $label = 'Terverifikasi';
                    } elseif ($activeTab === 'diterima') {
                        $count = $path->accepted_count;
                        $label = 'Diterima';
                    } elseif ($activeTab === 'ditolak') {
                        $count = $path->rejected_count;
                        $label = 'Ditolak';
                    }
                    $totalPendaftar = $path->total_pendaftar_count ?: 0;
                    $percent = $totalPendaftar > 0 ? min(100, ($count / $totalPendaftar) * 100) : 0;
                @endphp
                <div class="min-w-[200px] flex-shrink-0 bg-white border border-blue-100 rounded-2xl p-4 shadow-sm snap-start">
                    <div class="flex justify-between items-end mb-2">
                        <div>
                            <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ $label }}</div>
                            <h5 class="text-xs font-black text-blue-900 uppercase tracking-wider">{{ $path->nama }}</h5>
                        </div>
                        <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg">{{ $count }} / {{ $totalPendaftar }}</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                        <div class="bg-blue-500 h-2 rounded-full transition-all duration-1000" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Data Table -->
        <div class="overflow-x-auto relative">
            <div wire:loading.delay wire:target="search, pathFilter, activeTab, bulkVerify, verifyStudent, confirmAction" class="absolute inset-0 bg-white/60 backdrop-blur-sm z-10 flex items-center justify-center">
                <div class="w-8 h-8 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
            </div>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        @if($activeTab === 'verifikasi')
                        <th class="p-4 w-12 text-center">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" wire:model.live="selectAll" class="sr-only peer">
                                <div class="w-5 h-5 border-2 border-slate-300 rounded bg-white peer-checked:bg-blue-600 peer-checked:border-blue-600 transition-colors flex items-center justify-center">
                                    <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100" fill="none" stroke="currentColor" stroke-width="4" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                </div>
                            </label>
                        </th>
                        @endif
                        <th class="p-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pendaftar</th>
                        <th class="p-4 text-[10px] font-black text-slate-400 uppercase tracking-widest hidden md:table-cell text-center">Ranking / Kuota</th>
                        <th class="p-4 text-[10px] font-black text-slate-400 uppercase tracking-widest hidden lg:table-cell">Jalur</th>
                        <th class="p-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                        <th class="p-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($students as $student)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            @if($activeTab === 'verifikasi')
                            <td class="p-4 text-center">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" wire:model.live="selectedStudents" value="{{ $student->id }}" class="student-checkbox sr-only peer">
                                    <div class="w-5 h-5 border-2 border-slate-300 rounded bg-white peer-checked:bg-blue-600 peer-checked:border-blue-600 transition-colors flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100" fill="none" stroke="currentColor" stroke-width="4" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                </label>
                            </td>
                            @endif
                            <td class="p-4">
                                <div class="font-bold text-slate-900 text-sm mb-0.5">{{ $student->nama_lengkap }}</div>
                                <div class="text-[10px] text-slate-500 font-medium tracking-wider">
                                    NISN: <span class="font-bold text-slate-700">{{ $student->nisn }}</span> • Reg: <span class="font-bold text-slate-700">{{ $student->no_pendaftaran ?? '-' }}</span>
                                    
                                    @php
                                        $lastHistory = $student->statusChangeHistories->sortByDesc('created_at')->first();
                                    @endphp
                                    @if($lastHistory)
                                        <div class="mt-2 flex items-center gap-2 p-2 bg-slate-100/80 rounded-xl border border-slate-200">
                                            <div class="flex-shrink-0 w-6 h-6 rounded-lg bg-white flex items-center justify-center text-[10px] font-black text-blue-600 shadow-sm border border-slate-100">@</div>
                                            <div class="leading-tight">
                                                <div class="text-[9px] font-black text-slate-900 uppercase tracking-tighter">{{ $lastHistory->user->name ?? 'System' }}</div>
                                                <div class="text-[9px] italic text-slate-500 font-medium truncate max-w-[180px]" title="{{ $lastHistory->alasan }}">{{ $lastHistory->alasan }}</div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="p-4 hidden md:table-cell text-center">
                                <div class="flex flex-col items-center gap-1">
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-[10px] font-black border border-slate-200 shadow-sm">
                                        {{ $student->rank_number }} / {{ $student->admissionPath?->kuota ?: '∞' }}
                                    </span>
                                    @if($activeTab === 'verifikasi')
                                        @if($student->rank_number > ($student->admissionPath?->kuota ?: 999999))
                                            <span class="text-[8px] font-black text-amber-600 uppercase tracking-tighter">Di luar kuota</span>
                                        @else
                                            <span class="text-[8px] font-black text-emerald-600 uppercase tracking-tighter">Dalam kuota</span>
                                        @endif
                                    @endif
                                </div>
                            </td>
                            <td class="p-4 hidden lg:table-cell">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200">
                                    {{ $student->admissionPath?->nama ?? 'Belum Dipilih' }}
                                </span>
                                @if($student->admissionPath?->dasar_seleksi === 'nilai')
                                    <div class="mt-1 text-[10px] font-bold text-blue-600 uppercase tracking-widest">Skor: {{ $student->grade->skor_akhir ?? '0' }}</div>
                                @else
                                    <div class="mt-1 text-[10px] font-bold text-emerald-600 uppercase tracking-widest">Jarak: {{ number_format($student->jarak_sekolah_meter ?? 0, 0, ',', '.') }}m</div>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                @if($student->status_seleksi === 'accepted')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-200 shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Diterima
                                    </span>
                                @elseif($student->status_seleksi === 'rejected')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-red-50 text-red-600 border border-red-200 shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-amber-50 text-amber-600 border border-amber-200 shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Menunggu
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($activeTab === 'verifikasi')
                                        <!-- Terima Action -->
                                        <button wire:click="confirmAction({{ $student->id }}, 'accepted')" class="p-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-xl transition-all shadow-sm active:scale-95" title="Terima/Valid">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                        <!-- Tolak Action -->
                                        <button wire:click="confirmAction({{ $student->id }}, 'rejected')" class="p-2 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-xl transition-all shadow-sm active:scale-95" title="Tolak">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    @elseif($activeTab === 'diterima')
                                        <!-- In Diterima Tab, allow revert to verified with modal -->
                                        <button wire:click="confirmAction({{ $student->id }}, 'verified')" class="text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-red-500 transition-colors">
                                            Batal Terima
                                        </button>
                                    @else
                                        <!-- In Ditolak Tab, allow revert to verified -->
                                        <button wire:click="confirmAction({{ $student->id }}, 'verified')" class="text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-blue-500 transition-colors">
                                            Urungkan Tolak
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center">
                                <div class="w-16 h-16 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">🔍</div>
                                <h3 class="text-sm font-bold text-slate-700 mb-1">Tidak ada data siswa</h3>
                                <p class="text-xs text-slate-400">Belum ada siswa yang sesuai dengan kriteria filter saat ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    @php
        $total = $students->total();
        $firstItem = $students->firstItem() ?? 0;
        $lastItem = $students->lastItem() ?? 0;
        $pageStart = max(1, $students->currentPage() - 1);
        $pageEnd = min($students->lastPage(), $students->currentPage() + 1);
    @endphp
    <div class="px-6 py-6 bg-slate-50 border-t border-slate-200 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="text-sm font-bold text-slate-600 text-center md:text-left">
            @if ($total > 0)
                Menampilkan <span class="text-blue-600">{{ $firstItem }}</span> sampai <span class="text-blue-600">{{ $lastItem }}</span> dari <span class="text-blue-600">{{ $total }}</span> data
            @else
                Tidak ada data
            @endif
        </div>

        <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm">
            <label for="per-page" class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Per Halaman</label>
            <select id="per-page" wire:model.live="perPage" class="border-none bg-transparent text-sm font-bold text-slate-900 focus:ring-0 cursor-pointer">
                <option value="10">10</option>
                <option value="20">20</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            @if ($students->lastPage() > 1)
                <button
                    type="button"
                    class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:border-blue-400 hover:text-blue-600 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm transition-all"
                    wire:click="previousPage"
                    @disabled($students->onFirstPage())
                >
                    Prev
                </button>

                @for ($page = $pageStart; $page <= $pageEnd; $page++)
                    <button
                        type="button"
                        class="w-10 h-10 flex items-center justify-center rounded-xl text-sm font-bold transition-all shadow-sm {{ $students->currentPage() === $page ? 'bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] text-white shadow-blue-200' : 'bg-white border border-slate-200 text-slate-700 hover:border-blue-400' }}"
                        wire:click="gotoPage({{ $page }})"
                    >
                        {{ $page }}
                    </button>
                @endfor

                <button
                    type="button"
                    class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:border-blue-400 hover:text-blue-600 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm transition-all"
                    wire:click="nextPage"
                    @disabled(! $students->hasMorePages())
                >
                    Next
                </button>
            @else
                <span class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-bold text-slate-500">Halaman 1 dari 1</span>
            @endif
        </div>
    </div>  </div>
    </div>

    <!-- Reason Modal -->
    <div 
        x-data="{ show: false }" 
        x-on:show-action-modal.window="show = true" 
        x-on:hide-action-modal.window="show = false"
        x-show="show" 
        x-cloak
        class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
    >
        <div 
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="bg-white rounded-[2rem] shadow-2xl w-full max-w-md overflow-hidden border border-slate-100"
        >
            <div class="p-8">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-6" 
                    :class="{
                        'bg-emerald-50 text-emerald-600': $wire.actionType === 'accepted' || $wire.actionType === 'bulk_accepted',
                        'bg-red-50 text-red-600': $wire.actionType === 'rejected' || $wire.actionType === 'bulk_rejected',
                        'bg-amber-50 text-amber-600': $wire.actionType === 'verified'
                    }">
                    <template x-if="$wire.actionType === 'accepted' || $wire.actionType === 'bulk_accepted'">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </template>
                    <template x-if="$wire.actionType === 'rejected' || $wire.actionType === 'bulk_rejected'">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </template>
                    <template x-if="$wire.actionType === 'verified'">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" /></svg>
                    </template>
                </div>

                <h2 class="text-2xl font-black text-slate-900 tracking-tight mb-2">
                    <span x-text="$wire.actionType === 'accepted' ? 'Konfirmasi Terima' : ($wire.actionType === 'rejected' ? 'Konfirmasi Tolak' : ($wire.actionType === 'bulk_accepted' ? 'Terima Massal' : ($wire.actionType === 'bulk_rejected' ? 'Tolak Massal' : 'Batalkan Penerimaan')))"></span>
                </h2>
                
                @if($outOfRangeWarning)
                <div class="mb-6 p-4 bg-amber-50 border-2 border-amber-200 rounded-2xl animate-in fade-in slide-in-from-top-2">
                    <div class="flex gap-3">
                        <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0 text-amber-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-amber-900 uppercase tracking-wider mb-1">Peringatan Kuota!</h4>
                            <p class="text-xs font-semibold text-amber-700 leading-relaxed">
                                Terdapat siswa yang peringkatnya berada di luar batas kuota jalur saat ini. 
                                Jika Anda melanjutkan, mereka akan mengambil sisa kuota yang ada dan berpotensi menggeser posisi siswa lain.
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                <p class="text-slate-500 font-medium text-sm mb-8">Berikan alasan atau catatan verifikasi untuk siswa ini (opsional).</p>

                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Alasan / Catatan</label>
                        <textarea 
                            wire:model="alasan"
                            rows="3" 
                            class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/5 rounded-2xl font-semibold text-sm transition-all placeholder-slate-400"
                            placeholder="Masukan alasan..."
                        ></textarea>
                    </div>

                    <div class="flex items-center gap-3">
                        <button 
                            x-on:click="show = false" 
                            type="button"
                            class="flex-1 px-6 py-4 bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all"
                        >
                            Batal
                        </button>
                        <button 
                            wire:click="verifyStudent"
                            wire:loading.attr="disabled"
                            class="flex-1 px-6 py-4 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg transition-all active:scale-95 flex items-center justify-center gap-2"
                            :class="{
                                'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-200': $wire.actionType === 'accepted' || $wire.actionType === 'bulk_accepted',
                                'bg-red-600 hover:bg-red-700 shadow-red-200': $wire.actionType === 'rejected' || $wire.actionType === 'bulk_rejected',
                                'bg-amber-600 hover:bg-amber-700 shadow-amber-200': $wire.actionType === 'verified'
                            }"
                        >
                            <span wire:loading.remove wire:target="verifyStudent">Konfirmasi</span>
                            <span wire:loading wire:target="verifyStudent" class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
