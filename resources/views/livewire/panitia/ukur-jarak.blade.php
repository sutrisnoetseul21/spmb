@php
    use Illuminate\Support\Str;
@endphp

<div x-data="{ showPreview: false, previewUrl: '', previewType: '' }">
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
                    Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Ukur Jarak</span>. 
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
    <!-- Header Section (Premium Gradient) -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden mb-6">
        <div class="bg-gradient-to-br from-[#0f5bd7] via-[#1497de] to-[#14b8a6] p-6 sm:p-8 text-white text-center">
            <h2 class="text-xl sm:text-2xl font-extrabold mb-2 tracking-tight uppercase">
                {{ $viewMode === 'list' ? 'Dashboard Pengukuran Jarak' : ($measurement_id ? 'Ubah Data Jarak' : 'Input Jarak Siswa Baru') }}
            </h2>
            <p class="text-blue-100 text-sm mb-6 max-w-lg mx-auto">
                {{ $viewMode === 'list' 
                    ? 'Kelola data pengukuran jarak secara terpusat. Data ini akan digunakan sebagai referensi saat pendaftaran.' 
                    : 'Gunakan form di bawah ini untuk mencatat hasil pengukuran jarak dari titik koordinat ke sekolah.' }}
            </p>
            
            <div class="flex flex-wrap justify-center gap-3">
                @if($viewMode === 'list')
                    <div class="relative w-full max-w-lg group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-blue-300 group-focus-within:text-blue-500">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input
                            type="search"
                            wire:model.live.debounce.300ms="search"
                            class="w-full pl-11 pr-4 py-3.5 bg-white text-slate-900 border-2 border-transparent focus:border-amber-400 focus:ring-4 focus:ring-amber-400/20 rounded-xl font-bold text-sm placeholder:text-slate-400 placeholder:font-medium transition-all shadow-lg"
                            placeholder="Cari nama, NIK, NISN, atau ID Jarak..."
                        >
                    </div>
                    <button 
                        type="button" 
                        class="px-6 py-3.5 bg-amber-400 hover:bg-amber-500 text-slate-900 font-extrabold text-sm rounded-xl uppercase tracking-wider shadow-lg transform active:scale-95 transition-all" 
                        wire:click="$set('search', '')"
                    >
                        Reset
                    </button>
                    <button 
                        type="button"
                        wire:click="exportExcel"
                        class="px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm rounded-xl uppercase tracking-wider shadow-lg transform active:scale-95 transition-all flex items-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        Export Excel
                    </button>
                    <button 
                        type="button"
                        wire:click="setMode('form')"
                        class="px-6 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-sm rounded-xl uppercase tracking-wider shadow-lg transform active:scale-95 transition-all flex items-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Input Jarak Baru
                    </button>
                @else
                    <button 
                        type="button"
                        wire:click="setMode('list')"
                        class="px-6 py-3.5 bg-white/20 hover:bg-white/30 text-white font-extrabold text-sm rounded-xl uppercase tracking-wider shadow-lg transform active:scale-95 transition-all flex items-center gap-2 border border-white/30 backdrop-blur-sm"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Daftar
                    </button>
                @endif
            </div>
        </div>

    <!-- Flash Messages (Simple) -->
    @if (session()->has('success'))
        <div class="mb-6 p-4 bg-emerald-50 border-2 border-emerald-100 rounded-2xl flex items-center gap-3 animate-in zoom-in-95 duration-300 shadow-lg shadow-emerald-500/10">
            <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center text-white shrink-0 shadow-lg shadow-emerald-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
            </div>
            <p class="text-sm font-bold text-emerald-800">{{ session('success') }}</p>
        </div>
    @endif

    @if($viewMode === 'list')
            <!-- Table Section -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white border-b border-slate-200 uppercase tracking-widest">
                            <th class="px-6 py-4 text-xs font-black text-slate-400">Siswa & ID Jarak</th>
                            <th class="px-6 py-4 text-xs font-black text-slate-400">NISN / NIK</th>
                            <th class="px-6 py-4 text-xs font-black text-slate-400">Status & Sumber</th>
                            <th class="px-6 py-4 text-xs font-black text-slate-400">Jarak (m)</th>
                            <th class="px-6 py-4 text-xs font-black text-slate-400">Bukti</th>
                            <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($measurements as $m)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-black text-slate-900">{{ $m->nama_lengkap }}</span>
                                        <span class="text-[10px] font-black text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md mt-1 inline-block w-fit tracking-widest">ID: {{ $m->registration_code }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-[10px] uppercase font-black text-slate-400">NISN: <span class="text-slate-700">{{ $m->nisn ?? '-' }}</span></span>
                                        <span class="text-[10px] uppercase font-black text-slate-400">NIK: <span class="text-slate-700">{{ $m->nik ?? '-' }}</span></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col gap-1.5">
                                        @if($m->is_used)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-widest w-fit shadow-sm">
                                                Sudah Digunakan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] font-black bg-slate-100 text-slate-500 border border-slate-200 uppercase tracking-widest w-fit">
                                                Belum Digunakan
                                            </span>
                                        @endif
                                        
                                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest italic">
                                            @if($m->source === 'ukur_jarak')
                                                Sumber: Aplikasi Jarak
                                            @elseif($m->source === 'pendaftaran')
                                                Sumber: Pendaftaran Langsung
                                            @elseif($m->source === 'pindah_jalur')
                                                Sumber: Pindah Jalur
                                            @else
                                                Sumber: {{ $m->source }}
                                            @endif
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-black text-slate-800">{{ number_format($m->jarak_meter, 0, ',', '.') }}</span> 
                                    <span class="text-slate-500 text-[10px] font-black uppercase">m</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($m->bukti_jarak)
                                        <button 
                                           @click.prevent="previewUrl = '{{ Storage::url($m->bukti_jarak) }}'; previewType = '{{ str_ends_with(strtolower($m->bukti_jarak), '.pdf') ? 'pdf' : 'image' }}'; showPreview = true"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors text-[10px] font-black uppercase tracking-widest shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            Lihat
                                        </button>
                                    @else
                                        <span class="text-slate-300 italic text-[10px] font-bold">Tanpa Bukti</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        @if($this->canEdit($m))
                                        <button type="button" wire:click="setMode('form', {{ $m->id }})" class="p-2 bg-amber-400 hover:bg-amber-500 text-slate-900 rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Edit Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        @endif
                                        
                                        @if($this->canDelete($m))
                                            <button type="button" wire:confirm="Yakin ingin menghapus data ukur jarak ini?" wire:click="deleteMeasurement({{ $m->id }})" class="p-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Hapus Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        @elseif($m->is_used)
                                            <button type="button" class="p-2 bg-slate-200 text-slate-400 rounded-lg cursor-not-allowed shadow-sm" title="Data sudah digunakan, tidak bisa dihapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            </button>
                                        @endif
                                        <a href="{{ route('admin.students.print-ukur-jarak', $m->id) }}" target="_blank" class="p-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Cetak Bukti Jarak">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            {{-- Log Keterangan Accordion (hanya untuk admin/superadmin) --}}
                            @if(auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']) && $m->keterangan)
                            <tr class="bg-amber-50/60 border-t border-amber-100">
                                <td colspan="6" class="px-6 py-3">
                                    <div x-data="{ openLog: false }">
                                        <button type="button" @click="openLog = !openLog"
                                            class="flex items-center gap-2 text-[10px] font-black text-amber-700 hover:text-amber-900 uppercase tracking-widest transition-colors">
                                            <svg class="w-3.5 h-3.5 transition-transform" :class="{ 'rotate-90': openLog }" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                            📋 Log Perubahan
                                            <span class="bg-amber-200 text-amber-800 px-1.5 py-0.5 rounded-md font-black">
                                                {{ substr_count(trim($m->keterangan), "\n") + 1 }} entri
                                            </span>
                                        </button>
                                        <div x-show="openLog" x-transition class="mt-3 p-3 bg-white border border-amber-200 rounded-xl shadow-sm">
                                            <pre class="text-[10px] text-slate-600 font-mono whitespace-pre-wrap leading-relaxed">{{ trim($m->keterangan) }}</pre>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-20 text-center bg-slate-50/50">
                                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-slate-100 text-slate-300 mb-6">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                    </div>
                                    <h3 class="text-lg font-black text-slate-900 mb-1">Belum Ada Data Pengukuran</h3>
                                    <p class="text-sm text-slate-500 max-w-xs mx-auto">Silakan cari atau tambah data pengukuran jarak siswa baru untuk memulai.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table Footer (Consistent with Student List) -->
            <div class="px-6 py-6 bg-slate-50 border-t border-slate-200 flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="text-sm font-bold text-slate-600 text-center lg:text-left">
                        @if ($measurements->total() > 0)
                            Menampilkan <span class="text-blue-600 font-black">{{ $measurements->count() }}</span> dari <span class="text-blue-600 font-black">{{ $measurements->total() }}</span> Data
                        @else
                            Tidak ada data
                        @endif
                </div>

                <div class="flex flex-col md:flex-row items-center gap-6">
                    <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm">
                        <label for="per-page" class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Per Halaman</label>
                        <select id="per-page" wire:model.live="perPage" class="border-none bg-transparent text-sm font-bold text-slate-900 focus:ring-0 cursor-pointer">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        @if ($measurements->lastPage() > 1)
                            <button
                                type="button"
                                class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:border-blue-400 hover:text-blue-600 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm transition-all"
                                wire:click="previousPage"
                                @disabled($measurements->onFirstPage())
                            >
                                Prev
                            </button>

                            @php
                                $startPage = max(1, $measurements->currentPage() - 2);
                                $endPage = min($measurements->lastPage(), $startPage + 4);
                                if ($endPage - $startPage < 4) {
                                    $startPage = max(1, $endPage - 4);
                                }
                            @endphp

                            @for ($page = $startPage; $page <= $endPage; $page++)
                                <button
                                    type="button"
                                    class="w-10 h-10 flex items-center justify-center rounded-xl text-sm font-bold transition-all shadow-sm {{ $measurements->currentPage() === $page ? 'bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] text-white shadow-blue-200' : 'bg-white border border-slate-200 text-slate-700 hover:border-blue-400' }}"
                                    wire:click="gotoPage({{ $page }})"
                                >
                                    {{ $page }}
                                </button>
                            @endfor

                            <button
                                type="button"
                                class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:border-blue-400 hover:text-blue-600 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm transition-all"
                                wire:click="nextPage"
                                @disabled(! $measurements->hasMorePages())
                            >
                                Next
                            </button>
                        @else
                            <span class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-bold text-slate-500 uppercase tracking-widest">Halaman 1 dari 1</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Trash Table Section -->
            @if(count($deletedMeasurements) > 0)
                <div class="mt-12 mb-6 px-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 bg-rose-50 text-rose-500 rounded-lg flex items-center justify-center shadow-sm border border-rose-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </div>
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest">Data Ukur Jarak Dihapus (Sampah)</h3>
                    </div>
                    
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-lg overflow-hidden opacity-75 hover:opacity-100 transition-opacity">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 uppercase tracking-widest">
                                        <th class="px-6 py-4 text-[10px] font-black text-slate-400">Siswa</th>
                                        <th class="px-6 py-4 text-[10px] font-black text-slate-400">NISN / NIK</th>
                                        <th class="px-6 py-4 text-[10px] font-black text-slate-400">Jarak (m)</th>
                                        <th class="px-6 py-4 text-[10px] font-black text-slate-400">Dihapus Pada</th>
                                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($deletedMeasurements as $dm)
                                        <tr class="bg-slate-50/30">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="text-xs font-bold text-slate-600 line-through">{{ $dm->nama_lengkap }}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="text-[10px] font-medium text-slate-400">{{ $dm->nisn ?? $dm->nik }}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="text-xs font-bold text-slate-400">{{ number_format($dm->jarak_meter, 0, ',', '.') }} m</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="text-[10px] font-medium text-slate-400 italic">{{ $dm->deleted_at->format('d/m/Y H:i') }}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                                <div class="flex items-center justify-center gap-2">
                                                    <button type="button" 
                                                        wire:click="restoreMeasurement({{ $dm->id }})" 
                                                        wire:confirm="Kembalikan data ukur jarak ini?"
                                                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition-all text-[10px] font-black uppercase tracking-widest shadow-sm">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>
                                                        Pulihkan
                                                    </button>
                                                    @if(auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']))
                                                    <button type="button" 
                                                        wire:click="forceDeleteMeasurement({{ $dm->id }})" 
                                                        wire:confirm="PERINGATAN: Data akan dihapus PERMANEN dan tidak dapat dikembalikan! Lanjutkan?"
                                                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition-all text-[10px] font-black uppercase tracking-widest shadow-sm">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                        Hapus Permanen
                                                    </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Trash Footer (Perfectly Identical with Main) -->
                    <div class="px-6 py-6 bg-slate-50 border-t border-slate-200 flex flex-col lg:flex-row items-center justify-between gap-6">
                        <div class="text-sm font-bold text-slate-600 text-center lg:text-left">
                            @if ($deletedMeasurements->total() > 0)
                                Menampilkan <span class="text-rose-600 font-black">{{ $deletedMeasurements->count() }}</span> dari <span class="text-rose-600 font-black">{{ $deletedMeasurements->total() }}</span> Data
                            @else
                                <span class="text-slate-400 italic font-bold">Keranjang sampah kosong</span>
                            @endif
                        </div>

                        <div class="flex flex-col md:flex-row items-center gap-6">
                            <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm">
                                <label for="per-page-trash" class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Per Halaman</label>
                                <select id="per-page-trash" wire:model.live="perPageTrash" class="border-none bg-transparent text-sm font-bold text-slate-900 focus:ring-0 cursor-pointer">
                                    <option value="5">5</option>
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                </select>
                            </div>

                            <div class="flex items-center gap-2">
                                @if ($deletedMeasurements->lastPage() > 1)
                                    <button
                                        type="button"
                                        class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:border-rose-400 hover:text-rose-600 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm transition-all"
                                        wire:click="previousPage('trashPage')"
                                        @disabled($deletedMeasurements->onFirstPage())
                                    >
                                        Prev
                                    </button>

                                    @php
                                        $startPageTrash = max(1, $deletedMeasurements->currentPage() - 2);
                                        $endPageTrash = min($deletedMeasurements->lastPage(), $startPageTrash + 4);
                                        if ($endPageTrash - $startPageTrash < 4) {
                                            $startPageTrash = max(1, $endPageTrash - 4);
                                        }
                                    @endphp

                                    @for ($page = $startPageTrash; $page <= $endPageTrash; $page++)
                                        <button
                                            type="button"
                                            class="w-10 h-10 flex items-center justify-center rounded-xl text-sm font-bold transition-all shadow-sm {{ $deletedMeasurements->currentPage() === $page ? 'bg-gradient-to-br from-rose-500 to-rose-600 text-white shadow-rose-200' : 'bg-white border border-slate-200 text-slate-700 hover:border-rose-400' }}"
                                            wire:click="gotoPage({{ $page }}, 'trashPage')"
                                        >
                                            {{ $page }}
                                        </button>
                                    @endfor

                                    <button
                                        type="button"
                                        class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:border-rose-400 hover:text-rose-600 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm transition-all"
                                        wire:click="nextPage('trashPage')"
                                        @disabled(! $deletedMeasurements->hasMorePages())
                                    >
                                        Next
                                    </button>
                                @else
                                    @if($deletedMeasurements->total() > 0)
                                        <span class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-bold text-slate-500 uppercase tracking-widest">Halaman 1 dari 1</span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @else
            <!-- Form Content -->
            @if($isBlocked)
                <div class="p-16 text-center space-y-8 animate-in fade-in zoom-in duration-500">
                    <div class="w-24 h-24 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center mx-auto shadow-inner border-4 border-white ring-8 ring-rose-50/50">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div class="max-w-md mx-auto">
                        <h3 class="text-2xl font-black text-slate-900 mb-3 tracking-tight uppercase">Fitur Dinonaktifkan</h3>
                        <p class="text-slate-500 font-medium leading-relaxed">
                            Mohon maaf, penginputan data ukuran jarak melalui portal panitia saat ini ditutup sementara oleh Admin.
                        </p>
                    </div>
                </div>
            @else
            <form wire:submit="confirmSave" class="p-6 md:p-10 space-y-10">

                {{-- Banner Mode Edit Terbatas --}}
                @if($measurement_id && $isEditTerbatas)
                <div class="p-5 bg-amber-50 border-2 border-amber-200 rounded-2xl flex items-start gap-4 shadow-sm animate-in fade-in zoom-in-95 duration-300">
                    <div class="w-10 h-10 bg-amber-400 rounded-xl flex items-center justify-center text-white shrink-0 shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-black text-amber-900 uppercase tracking-wider">Data Sudah Terpakai — Mode Edit Terbatas</p>
                        <p class="text-xs text-amber-800 mt-1 leading-relaxed">
                            Data identitas dikunci karena sudah digunakan dalam proses pendaftaran.
                            Anda hanya dapat mengubah <strong>Jarak (meter)</strong> dan <strong>Gambar Bukti</strong>.
                        </p>
                        <p class="text-xs text-amber-700 mt-2 font-bold">
                            ⚡ Perubahan jarak akan otomatis memperbarui data di halaman Data Siswa.
                        </p>
                    </div>
                </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                        <!-- Left Column: Identity -->
                        <div class="space-y-8">
                            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <h4 class="text-xs font-black text-slate-900 uppercase tracking-[0.2em]">Identitas Calon Siswa</h4>
                            </div>
                            
                            @if($measurement_id)
                                <div class="p-4 bg-indigo-50 border-2 border-indigo-100 rounded-2xl flex items-center justify-between mb-4 shadow-sm">
                                    <div class="flex flex-col">
                                        <span class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">ID Jarak (Otomatis)</span>
                                        <span class="text-lg font-black text-indigo-700 tracking-[0.3em]">{{ $registration_code }}</span>
                                    </div>
                                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-indigo-600 shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M7 20l4-16m2 16l4-16"/></svg>
                                    </div>
                                </div>
                            @endif

                            <div class="space-y-2">
                                <label class="block text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                                @if($isEditTerbatas)
                                    <div class="w-full px-5 py-4 bg-slate-100 border-2 border-slate-200 rounded-2xl flex items-center gap-3 cursor-not-allowed">
                                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                        <span class="text-sm font-black text-slate-500">{{ $nama_siswa }}</span>
                                    </div>
                                @else
                                    <input type="text" wire:model="nama_siswa" placeholder="Ketik nama lengkap sesuai ijazah/akta..."
                                        class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/5 rounded-2xl font-black text-sm transition-all @error('nama_siswa') border-red-300 bg-red-50 @enderror">
                                @endif
                                @error('nama_siswa') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider ml-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">NIK (16 Digit) <span class="text-rose-500">*</span></label>
                                    @if($isEditTerbatas)
                                        <div class="w-full px-5 py-4 bg-slate-100 border-2 border-slate-200 rounded-2xl flex items-center gap-3 cursor-not-allowed">
                                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span class="text-sm font-black text-slate-500">{{ $nik ?: '-' }}</span>
                                        </div>
                                    @else
                                        <input type="text" wire:model="nik" placeholder="Input NIK..." maxlength="16"
                                            class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/5 rounded-2xl font-black text-sm transition-all @error('nik') border-red-300 bg-red-50 @enderror">
                                    @endif
                                    @error('nik') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider ml-1">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">NISN (10 Digit)</label>
                                    @if($isEditTerbatas)
                                        <div class="w-full px-5 py-4 bg-slate-100 border-2 border-slate-200 rounded-2xl flex items-center gap-3 cursor-not-allowed">
                                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span class="text-sm font-black text-slate-500">{{ $nisn ?: '-' }}</span>
                                        </div>
                                    @else
                                        <input type="text" wire:model="nisn" placeholder="Input NISN..." maxlength="10"
                                            class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/5 rounded-2xl font-black text-sm transition-all @error('nisn') border-red-300 bg-red-50 @enderror">
                                    @endif
                                    @error('nisn') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider ml-1">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Sekolah Asal (SD/MI) <span class="text-rose-500">*</span></label>
                                @if($isEditTerbatas)
                                    <div class="w-full px-5 py-5 bg-slate-100 border-2 border-slate-200 rounded-3xl flex items-center gap-4 cursor-not-allowed shadow-sm">
                                        <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                        <span class="text-sm font-black text-slate-500">{{ $searchOriginSchool ?: '-' }}</span>
                                    </div>
                                @elseif($school_of_origin_id)
                                    <div class="w-full px-5 py-5 bg-blue-50 border-2 border-blue-200 rounded-3xl flex items-center justify-between shadow-sm group">
                                        <div class="flex items-center gap-4 overflow-hidden">
                                            <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-blue-600 flex-shrink-0 shadow-sm border border-blue-100">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                            </div>
                                            <div class="truncate">
                                                <p class="text-sm font-black text-slate-900 truncate">{{ $searchOriginSchool }}</p>
                                                <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest">Terpilih</p>
                                            </div>
                                        </div>
                                        <button type="button" wire:click="clearSchool" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                @else
                                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                                        <div class="flex gap-3">
                                            <div class="relative group flex-1">
                                                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                                </div>
                                                <input type="text" 
                                                    wire:model.live.debounce.300ms="searchOriginSchool"
                                                    @focus="open = true"
                                                    placeholder="Ketik Nama Sekolah..."
                                                    class="w-full pl-12 pr-5 py-4 bg-slate-50 border-2 border-slate-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/5 rounded-2xl font-black text-sm transition-all @error('school_of_origin_id') border-red-300 bg-red-50 @enderror">
                                            </div>
                                            <button type="button" wire:click="$set('showQuickSchoolModal', true)" class="flex-shrink-0 w-[58px] h-[58px] bg-indigo-50 text-indigo-600 rounded-2xl border-2 border-indigo-100 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all shadow-sm active:scale-95" title="Tambah Sekolah Baru">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                                            </button>
                                        </div>
                                        
                                        <div x-show="open" class="absolute z-50 w-full mt-2 bg-white border-2 border-slate-200 rounded-2xl shadow-2xl max-h-72 overflow-y-auto p-2">
                                            @forelse($schoolsOfOrigin as $school)
                                                <button type="button" wire:click="selectSchool({{ $school->id }})" 
                                                    class="w-full text-left px-5 py-4 hover:bg-blue-50 rounded-xl transition-colors mb-1 last:mb-0 group">
                                                    <p class="text-sm font-black text-slate-800 group-hover:text-blue-700">{{ $school->nama }}</p>
                                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter mt-1 group-hover:text-slate-500">NPSN: {{ $school->npsn ?? '-' }} • {{ Str::limit($school->alamat, 50) }}</p>
                                                </button>
                                            @empty
                                                <div class="p-8 text-center">
                                                    <p class="text-xs font-bold text-slate-400 mb-4 italic">Sekolah tidak ditemukan</p>
                                                    <button type="button" wire:click="$set('showQuickSchoolModal', true)" 
                                                        class="px-6 py-2.5 bg-indigo-50 text-indigo-600 rounded-xl text-[10px] font-black uppercase tracking-widest border-2 border-indigo-100 hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                                        Tambah Sekolah Baru
                                                    </button>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                @endif
                                @error('school_of_origin_id') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider ml-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Right Column: Measurement -->
                        <div class="space-y-8">
                            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                </div>
                                <h4 class="text-xs font-black text-slate-900 uppercase tracking-[0.2em]">Data Jarak & Bukti</h4>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Jarak ke Sekolah <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <input type="number" wire:model="jarak_meter" placeholder="Contoh: 1250" 
                                        class="w-full px-5 py-5 bg-slate-50 border-2 border-slate-100 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/5 rounded-3xl font-black text-2xl transition-all @error('jarak_meter') border-red-300 bg-red-50 @enderror">
                                    <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none text-slate-300 font-black tracking-widest text-xs uppercase">
                                        Meter
                                    </div>
                                </div>
                                @error('jarak_meter') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider ml-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-2">
                                <div class="flex items-center justify-between ml-1">
                                    <label class="block text-[11px] font-black text-slate-500 uppercase tracking-widest">Unggah Bukti Jarak <span class="text-rose-500">*</span></label>
                                    <div class="flex items-center gap-2">
                                        <a href="https://www.google.com/maps" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-[9px] font-black uppercase tracking-widest border border-blue-100 hover:bg-blue-600 hover:text-white transition-all active:scale-95 shadow-sm">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                            Buka Google Maps
                                        </a>
                                        <a href="https://earth.google.com/web/" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[9px] font-black uppercase tracking-widest border border-emerald-100 hover:bg-emerald-600 hover:text-white transition-all active:scale-95 shadow-sm">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253"/></svg>
                                            Buka Google Earth
                                        </a>
                                    </div>
                                </div>
                                    <div class="relative" 
                                        x-data="{ isUploading: false, progress: 0 }" 
                                        x-on:livewire-upload-start="isUploading = true" 
                                        x-on:livewire-upload-finish="isUploading = false" 
                                        x-on:livewire-upload-error="isUploading = false" 
                                        x-on:livewire-upload-progress="progress = $event.detail.progress"
                                        x-on:paste.window="
                                            if ($wire.viewMode !== 'form') return;
                                            const items = $event.clipboardData.items;
                                            for (let i = 0; i < items.length; i++) {
                                                if (items[i].type.indexOf('image') !== -1) {
                                                    const blob = items[i].getAsFile();
                                                    const file = new File([blob], 'screenshot_' + new Date().getTime() + '.png', { type: blob.type });
                                                    @this.upload('bukti_jarak', file);
                                                }
                                            }
                                        ">
                                    
                                    <div class="flex items-center justify-center w-full">
                                        <label class="flex flex-col items-center justify-center w-full h-48 border-4 border-slate-100 border-dashed rounded-[2.5rem] cursor-pointer bg-slate-50/50 hover:bg-white hover:border-blue-400 transition-all group relative overflow-hidden">
                                            <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-6">
                                                @if ($bukti_jarak)
                                                    @if (str_starts_with($bukti_jarak->getMimeType(), 'image/'))
                                                        <div class="relative group/preview">
                                                            <img src="{{ $bukti_jarak->temporaryUrl() }}" class="w-32 h-32 object-cover rounded-2xl mb-3 shadow-lg border-4 border-white ring-1 ring-slate-200 transition-transform group-hover/preview:scale-105">
                                                            <div class="absolute -top-2 -right-2 bg-emerald-500 text-white p-1 rounded-full shadow-lg">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-4 shadow-sm border border-emerald-50">
                                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                                        </div>
                                                    @endif
                                                    <p class="text-[10px] font-black text-slate-800 uppercase tracking-widest line-clamp-1 max-w-[150px]">{{ $bukti_jarak->getClientOriginalName() }}</p>
                                                    <p class="text-[9px] text-emerald-600 font-black mt-0.5 uppercase tracking-widest">Siap diunggah</p>
                                                @else
                                                    <div class="w-16 h-16 rounded-2xl bg-white flex items-center justify-center text-slate-300 mb-4 shadow-sm border border-slate-100 group-hover:text-blue-500 group-hover:scale-110 transition-all">
                                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                    </div>
                                                    <p class="text-[11px] font-black text-slate-600 uppercase tracking-widest mb-1 group-hover:text-blue-600 transition-colors">Pilih File Bukti</p>
                                                    <p class="text-[10px] text-slate-400 font-bold max-w-[200px]">Surat Domisili/KK/Peta (JPG, PNG, PDF max 2MB)</p>
                                                @endif
                                            </div>
                                            <input type="file" wire:model="bukti_jarak" class="hidden" />
                                        </label>
                                    </div>

                                    @if($existing_bukti_url && !$bukti_jarak)
                                        <div class="mt-4 p-4 bg-indigo-50 border-2 border-indigo-100 rounded-2xl flex items-center justify-between shadow-sm animate-in fade-in slide-in-from-top-2">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-indigo-600 shadow-sm">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                </div>
                                                <span class="text-[10px] font-black text-indigo-700 uppercase tracking-widest leading-tight">File Saat Ini<br>Sudah Terunggah</span>
                                            </div>
                                            <button type="button" @click.prevent="previewUrl = '{{ $existing_bukti_url }}'; previewType = '{{ $existing_bukti_ext === 'pdf' ? 'pdf' : 'image' }}'; showPreview = true" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-700 transition-all shadow-sm">PRATINJAU</button>
                                        </div>
                                    @endif

                                    <!-- Progress Bar -->
                                    <div x-show="isUploading" class="mt-4">
                                        <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-blue-600 transition-all duration-300" :style="'width: ' + progress + '%'"></div>
                                        </div>
                                    </div>
                                </div>
                                @error('bukti_jarak') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider ml-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Field Catatan Perubahan (untuk semua mode edit) --}}
                    @if($measurement_id)
                    <div class="space-y-2 pt-4 border-t border-slate-100">
                        <label class="block text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">
                            Catatan Perubahan
                            <span class="text-slate-400 font-medium normal-case tracking-normal">(opsional)</span>
                        </label>
                        <textarea wire:model="catatan_edit" rows="2"
                            placeholder="Alasan perubahan, misal: Koreksi pengukuran ulang, perbaikan data, dll..."
                            class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 rounded-2xl text-sm transition-all resize-none font-medium text-slate-700"></textarea>
                        <p class="text-[10px] text-slate-400 ml-1">📋 Catatan ini akan disimpan sebagai bagian dari log perubahan data.</p>
                    </div>
                    @endif

                    <div class="pt-10 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-end gap-5">
                        <button type="button" wire:click="setMode('list')" class="w-full sm:w-auto px-10 py-4 bg-white border-2 border-slate-200 text-slate-500 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-50 hover:text-slate-700 transition-all active:scale-95">
                            Batal & Kembali
                        </button>
                        <button type="submit" wire:loading.attr="disabled" 
                            class="w-full sm:w-auto px-12 py-5 bg-gradient-to-r from-[#0f5bd7] to-[#14b8a6] hover:from-[#14b8a6] hover:to-[#0f5bd7] text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-blue-200 transition-all transform active:scale-95 disabled:opacity-50">
                            <span wire:loading.remove>Simpan Data Pengukuran</span>
                            <span wire:loading>Memproses Data...</span>
                        </button>
                    </div>
                </form>
            @endif
        @endif
    </div>

    <!-- Quick Add School Modal -->
    @if($showQuickSchoolModal)
    <div class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/70 backdrop-blur-md transition-opacity" aria-hidden="true" wire:click="$set('showQuickSchoolModal', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-[2.5rem] text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-100">
                <div class="bg-white px-8 pt-10 pb-8">
                    <div class="flex items-center gap-5 mb-8">
                        <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold border-2 border-indigo-100 shadow-sm">🏫</div>
                        <div>
                            <h3 class="text-2xl font-black text-slate-900 tracking-tight uppercase">Tambah Sekolah</h3>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1 leading-tight">Pastikan data sekolah asal sesuai (SD/MI)</p>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Nama Lengkap Sekolah <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="new_school_nama" placeholder="Masukkan nama sekolah..." class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-black focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 transition-all">
                            @error('new_school_nama') <span class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">NPSN (8 Digit)</label>
                            <input type="text" wire:model="new_school_npsn" placeholder="Kosongkan jika tidak ada" maxlength="8" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-black focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 transition-all">
                            @error('new_school_npsn') <span class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-8 py-6 flex flex-col sm:flex-row-reverse gap-3 border-t border-slate-100">
                    <button type="button" wire:click="addQuickSchool" class="w-full inline-flex justify-center rounded-2xl bg-indigo-600 hover:bg-indigo-700 px-8 py-4 text-xs font-black text-white uppercase tracking-widest transition-all shadow-xl shadow-indigo-200 sm:w-auto active:scale-95">Simpan Data</button>
                    <button type="button" wire:click="$set('showQuickSchoolModal', false)" class="w-full inline-flex justify-center rounded-2xl border-2 border-slate-200 px-8 py-4 bg-white text-xs font-black text-slate-500 uppercase tracking-widest hover:bg-slate-100 transition-all sm:w-auto active:scale-95">Batal</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Preview Modal -->
    <div x-show="showPreview" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/95 backdrop-blur-xl" x-cloak>
        <div class="relative w-full max-w-5xl h-full flex flex-col bg-white rounded-[3rem] overflow-hidden shadow-2xl animate-in zoom-in-95 duration-500">
            <div class="flex items-center justify-between p-8 border-b border-slate-100 shrink-0">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 shadow-sm border border-blue-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 tracking-tight uppercase">Pratinjau Bukti Jarak</h3>
                </div>
                <button @click="showPreview = false" class="p-3 bg-slate-100 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-2xl transition-all active:scale-90">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 bg-slate-100 overflow-hidden flex items-center justify-center p-4">
                <template x-if="previewType === 'image'">
                    <img :src="previewUrl" class="max-w-full max-h-full object-contain shadow-2xl rounded-2xl border-4 border-white ring-1 ring-slate-200">
                </template>
                <template x-if="previewType === 'pdf'">
                    <iframe :src="previewUrl" class="w-full h-full border-none rounded-2xl shadow-xl bg-white"></iframe>
                </template>
            </div>
            <div class="p-6 bg-white border-t border-slate-100 shrink-0 text-center">
                <button @click="showPreview = false" class="px-10 py-3 bg-slate-900 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-800 transition-all active:scale-95 shadow-xl shadow-slate-200">Tutup Pratinjau</button>
            </div>
        </div>
    </div>

    <!-- Confirm Save Modal -->
    @if($showConfirmModal)
        <div class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-md animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-md rounded-[2.5rem] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-500 border-t-8 border-amber-400">
                <div class="p-10 text-center space-y-8">
                    <div class="w-24 h-24 bg-amber-50 rounded-[2rem] flex items-center justify-center mx-auto text-amber-500 shadow-inner border border-amber-100">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-black text-slate-900 mb-3 uppercase tracking-tight">Konfirmasi Data</h3>
                        <p class="text-sm font-bold text-slate-500 leading-relaxed px-4 italic">
                            Jarak <strong class="text-slate-900 font-black tracking-tight underline decoration-amber-400 decoration-4">{{ number_format($jarak_meter, 0, ',', '.') }} Meter</strong> untuk <strong class="text-slate-900 font-black">{{ $nama_siswa }}</strong> akan disimpan sebagai referensi.
                        </p>
                        <p class="mt-4 text-[11px] font-medium text-slate-400 leading-relaxed bg-slate-50 p-4 rounded-2xl border border-slate-100 text-justify">
                            "Menyatakan bahwa ukur jarak yang dilakukan dengan panitia SPMB <strong>{{ get_setting('site_name', 'Nama Sekolah') }}</strong>, adalah <strong>BENAR dan TEPAT</strong>, apabila di kemudian hari ternyata data tersebut tidak sesuai / salah maka Saya bersedia menerima sanksi."
                        </p>
                    </div>
                </div>
                <div class="p-8 bg-slate-50 border-t border-slate-100 flex gap-4">
                    <button type="button" wire:click="$set('showConfirmModal', false)" class="flex-1 px-6 py-4 bg-white border-2 border-slate-200 text-slate-600 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-100 transition-all active:scale-95">Batal</button>
                    <button type="button" wire:click="save" class="flex-1 px-6 py-4 bg-amber-500 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-amber-600 shadow-xl shadow-amber-200 transition-all flex items-center justify-center gap-3 group active:scale-95">
                        <span wire:loading.remove wire:target="save">Ya, Simpan Data</span>
                        <span wire:loading wire:target="save" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Proses...
                        </span>
                        <svg wire:loading.remove wire:target="save" class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Success Modal -->
    @if($showSuccessModal)
        <div class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-xl animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-md rounded-[3rem] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-500 border-t-8 border-emerald-500">
                <div class="p-12 text-center space-y-8">
                    <div class="w-24 h-24 bg-emerald-50 rounded-full flex items-center justify-center mx-auto text-emerald-500 shadow-inner border-2 border-emerald-100 animate-bounce">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-3xl font-black text-slate-900 mb-3 tracking-tight uppercase">Penyimpanan Berhasil!</h3>
                        <p class="text-sm font-bold text-slate-500 leading-relaxed px-6">Data pengukuran jarak telah aman tersimpan di database dan siap digunakan untuk pendaftaran.</p>
                    </div>
                </div>
                
                <div class="p-10 bg-slate-50 border-t border-slate-100 flex flex-col gap-4">
                    <!-- Option 2: Cetak Ukur Jarak -->
                    @if($savedMeasurementId)
                    <a href="{{ route('admin.students.print-ukur-jarak', $savedMeasurementId) }}" target="_blank" class="flex-1 flex flex-col items-center justify-center gap-3 p-5 bg-gradient-to-br from-orange-400 to-orange-500 text-white rounded-2xl hover:from-orange-500 hover:to-orange-600 transition-all shadow-lg shadow-orange-200 hover:-translate-y-1 active:scale-95 group border border-orange-300/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z"/></svg>
                        <span class="text-[10px] font-black uppercase tracking-widest">Cetak Bukti Jarak</span>
                    </a>
                    @endif
                    <button type="button" wire:click="resetUkurJarak" class="w-full flex items-center justify-center gap-3 px-8 py-5 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-[2rem] font-black text-xs uppercase tracking-widest hover:from-emerald-600 hover:to-emerald-700 transition-all shadow-2xl shadow-emerald-200 active:scale-95 group">
                        <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Selesai & Kembali ke Daftar
                    </button>
                </div>
            </div>
        </div>
    @endif
    @endif
</div>
