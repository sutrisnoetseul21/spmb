@php
    use Illuminate\Support\Str;

    $total = $participants->total();
    $firstItem = $participants->firstItem() ?? 0;
    $lastItem = $participants->lastItem() ?? 0;
    $pageStart = max(1, $participants->currentPage() - 1);
    $pageEnd = min($participants->lastPage(), $participants->currentPage() + 1);
@endphp

<div x-data="{ showPreview: false, previewUrl: '', previewType: '' }">
    @if(!$hasPermission)
        <div class="p-6 md:p-12">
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
                        Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Daftar Peserta</span>. 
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
        </div>
    @else
<div class="bg-white rounded-2xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
    <!-- Header & Search Section -->
    <div class="bg-gradient-to-br from-[#0f5bd7] via-[#1497de] to-[#14b8a6] p-6 sm:p-8 text-white text-center">
        <h2 class="text-xl sm:text-2xl font-extrabold mb-2 tracking-tight">
            Daftar Peserta SPMB {{ strtoupper((app()->bound('currentSchool') && app('currentSchool')) ? app('currentSchool')->nama_sekolah : (auth()->user()?->schoolInfo?->nama_sekolah ?? 'SEKOLAH')) }}
        </h2>
        <p class="text-blue-100 text-sm mb-6 max-w-lg mx-auto">Cari berdasarkan nama, nomor pendaftaran, atau sekolah asal untuk menemukan data peserta dengan cepat.</p>
        
        <div class="flex flex-wrap justify-center gap-3">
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
                    placeholder="Masukkan nama, nomor pendaftaran, atau sekolah asal..."
                >
            </div>
            <button 
                type="button" 
                class="px-6 py-3.5 bg-amber-400 hover:bg-amber-500 text-slate-900 font-extrabold text-sm rounded-xl uppercase tracking-wider shadow-lg transform active:scale-95 transition-all" 
                wire:click="$set('search', '')"
            >
                Reset
            </button>
            <a 
                href="{{ route('pendaftaran') }}" 
                class="px-6 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-sm rounded-xl uppercase tracking-wider shadow-lg transform active:scale-95 transition-all flex items-center gap-2"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Siswa Baru
            </a>

        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="flex flex-wrap border-b border-slate-200 bg-white overflow-x-auto">
        <button wire:click="setTab('verified')" class="flex-1 min-w-[150px] py-4 px-6 text-[11px] font-black uppercase tracking-widest border-b-2 transition-all {{ $currentTab === 'verified' ? 'border-blue-600 text-blue-600 bg-blue-50/30' : 'border-transparent text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <div class="flex items-center justify-center gap-2">
                <span>📋</span> Terverifikasi
            </div>
        </button>
        <button wire:click="setTab('draft')" class="flex-1 min-w-[150px] py-4 px-6 text-[11px] font-black uppercase tracking-widest border-b-2 transition-all {{ $currentTab === 'draft' ? 'border-amber-500 text-amber-500 bg-amber-50/30' : 'border-transparent text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <div class="flex items-center justify-center gap-2">
                <span>📝</span> Draft
            </div>
        </button>
        <button wire:click="setTab('deleted')" class="flex-1 min-w-[150px] py-4 px-6 text-[11px] font-black uppercase tracking-widest border-b-2 transition-all {{ $currentTab === 'deleted' ? 'border-rose-500 text-rose-500 bg-rose-50/30' : 'border-transparent text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
            <div class="flex items-center justify-center gap-2">
                <span>🗑️</span> Dihapus
            </div>
        </button>
    </div>

    <!-- Filter Bar -->
    @if($currentTab !== 'ukur_jarak')
    <div class="p-4 sm:p-6 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row gap-4">
        <div class="flex-1 relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V1M17.5 2.5l-10 10L15 15l10-10z"/></svg>
            </div>
            <select wire:model.live="pathFilter" class="w-full pl-10 pr-10 py-3.5 bg-white border-2 border-slate-100 rounded-2xl text-[11px] font-black uppercase tracking-widest text-slate-700 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all shadow-sm appearance-none cursor-pointer">
                <option value="">Semua Jalur Pendaftaran</option>
                @foreach ($pathOptions as $pathId => $pathName)
                    <option value="{{ $pathId }}">{{ $pathName }}</option>
                @endforeach
            </select>
            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
            </div>
        </div>
        <div class="flex-1 relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <select wire:model.live="statusFilter" class="w-full pl-10 pr-10 py-3.5 bg-white border-2 border-slate-100 rounded-2xl text-[11px] font-black uppercase tracking-widest text-slate-700 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all shadow-sm appearance-none cursor-pointer">
                <option value="">Semua Status Seleksi</option>
                @foreach ($statusOptions as $statusValue => $statusLabel)
                    <option value="{{ $statusValue }}">{{ $statusLabel }}</option>
                @endforeach
            </select>
            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
            </div>
        </div>

        <button 
            wire:click="exportExcel"
            type="button" 
            class="w-full sm:w-auto px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-black text-[11px] uppercase tracking-widest rounded-2xl transition-all flex items-center justify-center gap-2 shadow-lg shadow-emerald-500/30"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
            Export Excel
        </button>

        <div class="relative" x-data="{ open: false }">
            <button 
                @click="open = !open"
                type="button" 
                class="w-full sm:w-auto px-6 py-3.5 bg-white hover:bg-slate-50 text-slate-700 font-black text-[11px] uppercase tracking-widest rounded-2xl border-2 border-slate-100 transition-all flex items-center justify-center gap-2 shadow-sm"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                </svg>
                Atur Kolom
            </button>
            <div 
                x-show="open" 
                @click.away="open = false"
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                class="absolute right-0 mt-2 w-64 bg-white border-2 border-slate-100 rounded-2xl shadow-2xl z-50 p-5"
            >
                <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 border-b border-slate-50 pb-2">Konfigurasi Tabel</h4>
                <div class="grid grid-cols-1 gap-3">
                    @foreach($visibleColumns as $col => $visible)
                        <label class="flex items-center gap-3 cursor-pointer group p-2 hover:bg-slate-50 rounded-xl transition-colors">
                            <input type="checkbox" wire:click="toggleColumn('{{ $col }}')" {{ $visible ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 w-5 h-5 cursor-pointer">
                            <span class="text-[11px] font-black text-slate-700 uppercase tracking-tight group-hover:text-blue-600 transition-colors">
                                {{ str_replace('_', ' ', $col) }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Table Section -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white border-b border-slate-200">
                    @if($currentTab !== 'deleted')
                    <th class="px-6 py-4 w-10">
                        <input type="checkbox" wire:model.live="selectAll" class="rounded-md border-slate-300 text-blue-600 focus:ring-blue-500 w-5 h-5 cursor-pointer">
                    </th>
                    @endif
                    @if($visibleColumns['no_pendaftaran'])
                    <th class="px-6 py-4">
                        <button type="button" class="group inline-flex items-center gap-2 text-xs font-extrabold text-slate-500 uppercase tracking-widest hover:text-blue-600 transition-colors" wire:click="sortBy('no_pendaftaran')">
                            No. Pendaftaran
                            <span class="p-1 rounded-md bg-slate-100 group-hover:bg-blue-50 transition-colors">
                                @if($sortField === 'no_pendaftaran')
                                    <svg class="w-3 h-3 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $sortDirection === 'asc' ? 'M12 4l-8 8h16l-8-8z' : 'M12 20l8-8H4l8 8z' }}"/></svg>
                                @else
                                    <svg class="w-3 h-3 text-slate-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4l-8 8h16l-8-8zm0 16l8-8H4l8 8z"/></svg>
                                @endif
                            </span>
                        </button>
                    </th>
                    @endif
                    @if($visibleColumns['nama_lengkap'])
                    <th class="px-6 py-4">
                        <button type="button" class="group inline-flex items-center gap-2 text-xs font-extrabold text-slate-500 uppercase tracking-widest hover:text-blue-600 transition-colors" wire:click="sortBy('nama_lengkap')">
                            Nama Lengkap
                            <span class="p-1 rounded-md bg-slate-100 group-hover:bg-blue-50 transition-colors">
                                @if($sortField === 'nama_lengkap')
                                    <svg class="w-3 h-3 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $sortDirection === 'asc' ? 'M12 4l-8 8h16l-8-8z' : 'M12 20l8-8H4l8 8z' }}"/></svg>
                                @else
                                    <svg class="w-3 h-3 text-slate-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4l-8 8h16l-8-8zm0 16l8-8H4l8 8z"/></svg>
                                @endif
                            </span>
                        </button>
                    </th>
                    @endif
                    @if($currentTab === 'ukur_jarak')
                        <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">NISN / NIK</th>
                        <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Jarak (m)</th>
                        <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Bukti</th>
                    @elseif($currentTab !== 'deleted')
                        @if($visibleColumns['asal_sekolah']) <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Asal Sekolah</th> @endif
                        @if($visibleColumns['jalur']) <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Jalur</th> @endif
                        @if($visibleColumns['jarak_nilai']) <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Jarak / Nilai</th> @endif
                        @if($visibleColumns['status']) <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Status</th> @endif
                        @if($visibleColumns['penginput']) <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Penginput</th> @endif
                    @else
                        @if($visibleColumns['asal_sekolah']) <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Asal Sekolah</th> @endif
                        <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Alasan Hapus</th>
                        <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Dihapus Oleh</th>
                    @endif
                    <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($participants as $participant)
                    <tr class="hover:bg-slate-50/80 transition-colors {{ $participant->trashed() ? 'opacity-75' : '' }} {{ in_array($participant->id, $selectedParticipants) ? 'bg-blue-50/50' : '' }}">
                        @if($currentTab !== 'deleted')
                        <td class="px-6 py-4">
                            <input type="checkbox" wire:model.live="selectedParticipants" value="{{ $participant->id }}" class="rounded-md border-slate-300 text-blue-600 focus:ring-blue-500 w-5 h-5 cursor-pointer">
                        </td>
                        @endif
                        @if($visibleColumns['no_pendaftaran'])
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-extrabold text-blue-600">{{ $participant->no_pendaftaran }}</td>
                        @endif
                        @if($visibleColumns['nama_lengkap'])
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-900">{{ $participant->nama_lengkap }}</td>
                        @endif
                        @if($currentTab === 'ukur_jarak')
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 font-medium">
                                <div class="flex flex-col gap-1">
                                    <span class="text-[10px] uppercase font-black text-slate-400">NISN: <span class="text-slate-700">{{ $participant->nisn ?? '-' }}</span></span>
                                    <span class="text-[10px] uppercase font-black text-slate-400">NIK: <span class="text-slate-700">{{ $participant->nik ?? '-' }}</span></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-slate-800">
                                {{ number_format($participant->jarak_sekolah_meter, 0, ',', '.') }} <span class="text-slate-500 text-[10px] uppercase">m</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 font-bold">
                                @php
                                    $doc = $participant->documents->where('jenis_dokumen', 'bukti_jarak')->first();
                                @endphp
                                @if($doc)
                                    <a href="{{ Storage::url($doc->file_path) }}" 
                                       @click.prevent="previewUrl = '{{ Storage::url($doc->file_path) }}'; previewType = '{{ str_ends_with(strtolower($doc->file_path), '.pdf') ? 'pdf' : 'image' }}'; showPreview = true"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg> Lihat
                                    </a>
                                @else
                                    <span class="text-slate-400 italic text-xs">Tidak ada</span>
                                @endif
                            </td>
                        @else
                            @if($visibleColumns['asal_sekolah'])
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 font-medium truncate max-w-[12rem]" title="{{ $participant->schoolOfOrigin?->nama ?? '-' }}">
                                {{ $participant->schoolOfOrigin?->nama ?? '-' }}
                            </td>
                            @endif
                            @if($currentTab !== 'deleted')
                                @if($visibleColumns['jalur'])
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold bg-blue-50 text-blue-700 border border-blue-100 uppercase tracking-tight">
                                        {{ $participant->admissionPath?->nama ?? '-' }}
                                    </span>
                                </td>
                                @endif
                                @if($visibleColumns['jarak_nilai'])
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-slate-800">
                                    @if($participant->admissionPath?->dasar_seleksi === 'jarak')
                                        {{ number_format($participant->jarak_sekolah_meter, 0, ',', '.') }} <span class="text-slate-500 text-[10px] uppercase">m</span>
                                    @elseif($participant->admissionPath?->dasar_seleksi === 'nilai')
                                        {{ number_format($participant->grade?->skor_akhir ?? 0, 2, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                @endif
                                @if($visibleColumns['status'])
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusClass = match($participant->status_seleksi) {
                                            'verified' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'accepted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            'draft' => 'bg-slate-100 text-slate-600 border-slate-200',
                                            'withdrawn' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                            default => 'bg-blue-50 text-blue-700 border-blue-200',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold border {{ $statusClass }} uppercase tracking-tight">
                                        {{ $this->statusLabel($participant->status_seleksi) }}
                                    </span>
                                </td>
                                @endif
                                @if($visibleColumns['penginput'])
                                <td class="px-6 py-4 whitespace-nowrap text-[11px] text-slate-500 font-bold uppercase tracking-tighter">
                                    {{ $participant->createdBy?->name ?? 'Siswa/Mandiri' }}
                                </td>
                                @endif
                            @else
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-rose-600 font-bold italic">
                                    {{ $participant->alasan_hapus ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 font-bold">
                                    {{ $participant->deletedBy?->name ?? 'System' }}
                                </td>
                            @endif
                        @endif
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                @if(!$participant->trashed())
                                    @if($currentTab === 'ukur_jarak')
                                        @if($participant->is_ukur_jarak_used)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-tight">
                                                Digunakan
                                            </span>
                                        @else
                                            <button type="button" wire:click="openUkurJarakViewModal({{ $participant->id }})" class="p-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Lihat Detail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </button>

                                            @if($this->canEdit($participant))
                                            <a href="{{ url('/ukur-jarak?id=' . $participant->id) }}" class="p-2 bg-amber-400 hover:bg-amber-500 text-slate-900 rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Edit Jarak">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>

                                            <a href="{{ route('pendaftaran.berkas', $participant) }}" class="p-2 bg-indigo-500 hover:bg-indigo-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Manajemen Berkas">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" /></svg>
                                            </a>
                                            @endif

                                            @if($this->canDelete($participant))
                                            <button type="button" wire:click="deleteParticipant({{ $participant->id }})" class="p-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Hapus Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                            @endif

                                            <a href="{{ route('admin.students.print-ukur-jarak', $participant) }}" target="_blank" class="p-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Cetak Bukti Jarak">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z"/></svg>
                                            </a>
                                        @endif
                                    @else
                                        @if(auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']))
                                            @if($participant->distance_measurement_id)
                                            <button 
                                                type="button" 
                                                wire:click="unlinkDistance({{ $participant->id }})" 
                                                wire:confirm="Yakin ingin MELEPAS link ukur jarak? Jarak di data siswa akan menjadi 0 dan data ukur jarak dapat digunakan kembali."
                                                class="p-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" 
                                                title="Lepas Link Jarak"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" /></svg>
                                            </button>
                                            @else
                                            <button 
                                                type="button" 
                                                wire:click="openLinkModal({{ $participant->id }})" 
                                                class="p-2 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" 
                                                title="Pasang Link Jarak"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9" /></svg>
                                            </button>
                                            @endif
                                        @endif

                                        @if(auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(auth()->user()->dashboard_permissions['berkas_siswa']) && auth()->user()->dashboard_permissions['berkas_siswa']))
                                            @if($participant->status_seleksi === 'draft')
                                            {{-- Quick Verify: verifikasi langsung tanpa wizard --}}
                                            @if(auth()->user()->hasRole('superadmin'))
                                            <button 
                                                type="button" 
                                                wire:click="openQuickVerifyModal({{ $participant->id }})" 
                                                class="p-2 bg-teal-500 hover:bg-teal-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all inline-flex items-center" 
                                                title="Verifikasi Langsung (Tanpa Wizard)"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                                            </button>
                                            @endif
                                            {{-- Draft: arahkan ke wizard verifikasi & edit --}}
                                            <a 
                                                href="{{ route('pendaftaran.verifikasi', $participant) }}"
                                                class="p-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all inline-flex items-center"
                                                title="Verifikasi & Edit Data (Wizard)"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            </a>
                                            @else
                                            {{-- Non-draft: tetap gunakan modal popup ubah status --}}
                                            <button 
                                                type="button" 
                                                wire:click="openStatusModal({{ $participant->id }})" 
                                                class="p-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" 
                                                title="Ubah Status" 
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V1M17.5 2.5l-10 10L15 15l10-10z"/></svg>
                                            </button>
                                            @endif
                                        @endif

                                        <a href="{{ route('pendaftaran.view', $participant) }}" class="p-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Lihat Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>

                                        @if($this->canEdit($participant))
                                        <a 
                                            href="{{ route('pendaftaran.berkas', $participant) }}" 
                                            class="p-2 bg-indigo-500 hover:bg-indigo-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" 
                                            title="Manajemen Berkas"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" /></svg>
                                        </a>

                                        <a href="{{ route('pendaftaran.edit', $participant) }}" class="p-2 bg-amber-400 hover:bg-amber-500 text-slate-900 rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Edit Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        @endif

                                        @if($this->canDelete($participant))
                                        <button 
                                            type="button" 
                                            wire:click="deleteParticipant({{ $participant->id }})" 
                                            class="p-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" 
                                            title="Hapus Data"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                        @endif

                                        <a href="{{ route('admin.students.print', $participant) }}" target="_blank" class="p-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Cetak Berkas">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        </a>
                                    @endif
                                @else
                                    <div class="flex items-center justify-center gap-2">
                                        <button 
                                            type="button" 
                                            wire:click="restoreParticipant({{ $participant->id }})" 
                                            class="px-3 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-black rounded-lg shadow-sm transition-all flex items-center gap-1" 
                                            title="Pulihkan Data"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                            PULIHKAN
                                        </button>
                                        @if(auth()->user()->hasRole('superadmin'))
                                        <button 
                                            type="button" 
                                            wire:click="confirmForceDelete({{ $participant->id }})" 
                                            class="px-3 py-2 bg-rose-500 hover:bg-rose-600 text-white text-xs font-black rounded-lg shadow-sm transition-all flex items-center gap-1" 
                                            title="Hapus Permanen"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            HAPUS PERMANEN
                                        </button>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                    {{-- Log Edit Data Siswa (hanya admin/superadmin) --}}
                    @if(auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']) && $participant->edit_log)
                    <tr class="bg-indigo-50/40 border-t border-indigo-100">
                        <td colspan="{{ $currentTab === 'deleted' ? 7 : 9 }}" class="px-6 py-2.5">
                            <div x-data="{ openEditLog: false }">
                                <button type="button" @click="openEditLog = !openEditLog"
                                    class="flex items-center gap-2 text-[10px] font-black text-indigo-700 hover:text-indigo-900 uppercase tracking-widest transition-colors">
                                    <svg class="w-3.5 h-3.5 transition-transform" :class="{ 'rotate-90': openEditLog }" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                    📝 Log Edit Data Siswa
                                    <span class="bg-indigo-200 text-indigo-800 px-1.5 py-0.5 rounded-md font-black">
                                        {{ substr_count(trim($participant->edit_log), "\n") + 1 }} entri
                                    </span>
                                </button>
                                <div x-show="openEditLog" x-transition class="mt-2 p-3 bg-white border border-indigo-200 rounded-xl shadow-sm">
                                    <pre class="text-[10px] text-slate-600 font-mono whitespace-pre-wrap leading-relaxed">{{ trim($participant->edit_log) }}</pre>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endif

                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center bg-slate-50/50">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h3 class="text-base font-extrabold text-slate-900 mb-1">Belum ada data yang cocok</h3>
                            <p class="text-sm text-slate-500 max-w-xs mx-auto">Periksa kembali kata kunci pencarian atau filter yang Anda pilih.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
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
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            @if ($participants->lastPage() > 1)
                <button
                    type="button"
                    class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:border-blue-400 hover:text-blue-600 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm transition-all"
                    wire:click="previousPage"
                    @disabled($participants->onFirstPage())
                >
                    Prev
                </button>

                @for ($page = $pageStart; $page <= $pageEnd; $page++)
                    <button
                        type="button"
                        class="w-10 h-10 flex items-center justify-center rounded-xl text-sm font-bold transition-all shadow-sm {{ $participants->currentPage() === $page ? 'bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] text-white shadow-blue-200' : 'bg-white border border-slate-200 text-slate-700 hover:border-blue-400' }}"
                        wire:click="gotoPage({{ $page }})"
                    >
                        {{ $page }}
                    </button>
                @endfor

                <button
                    type="button"
                    class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:border-blue-400 hover:text-blue-600 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm transition-all"
                    wire:click="nextPage"
                    @disabled(! $participants->hasMorePages())
                >
                    Next
                </button>
            @else
                <span class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-bold text-slate-500">Halaman 1 dari 1</span>
            @endif
        </div>
    </div>

    </div>

    <!-- Bulk Actions Floating Bar -->
    @if(count($selectedParticipants) > 0)
    <div class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 transition-all duration-300 ease-in-out transform translate-y-0 opacity-100">
        <div class="bg-slate-900 text-white px-6 py-3 rounded-2xl shadow-2xl flex items-center gap-4 border border-slate-700 backdrop-blur-xl bg-opacity-95 overflow-x-auto max-w-[90vw]">
            <div class="flex items-center gap-3 shrink-0">
                <div class="w-8 h-8 bg-blue-600 rounded-xl flex items-center justify-center font-black text-sm shadow-lg shadow-blue-500/40">
                    {{ count($selectedParticipants) }}
                </div>
                <div class="hidden sm:block">
                    <div class="text-[10px] font-black uppercase tracking-widest text-slate-400">Terpilih</div>
                </div>
            </div>
            
            <div class="h-6 w-px bg-slate-700 shrink-0"></div>
            
            <div class="flex items-center gap-2">
                @if(count($selectedParticipants) === 1)
                    @php
                        $singleId = $selectedParticipants[0] ?? null;
                    @endphp
                    @if($singleId)
                        <a href="{{ route('pendaftaran.view', $singleId) }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all border border-slate-700 flex items-center gap-2 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Lihat
                        </a>
                        <a href="{{ route('pendaftaran.edit', $singleId) }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-slate-900 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-amber-500/30 flex items-center gap-2 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </a>
                    @endif
                @endif

                @if(auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']))
                    @if($currentTab === 'draft')
                    <button 
                        wire:click="bulkVerify"
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-emerald-500/30 flex items-center gap-2 shrink-0"
                        title="Verifikasi Masal"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                        Verif
                    </button>
                    @endif

                    <button 
                        onclick="window.open('/adminspmb/students/print-bulk?ids={{ implode(',', $selectedParticipants) }}', '_blank')"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-blue-500/30 flex items-center gap-2 shrink-0"
                        title="Cetak Masal"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Cetak
                    </button>
                    
                    <button 
                        wire:click="bulkDelete"
                        class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-rose-500/30 flex items-center gap-2 shrink-0"
                        title="Hapus Masal"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Hapus
                    </button>
                @endif
                
                <div class="h-6 w-px bg-slate-700 shrink-0 mx-1"></div>

                <button 
                    wire:click="$set('selectedParticipants', [])"
                    class="px-3 py-2 text-slate-400 hover:text-white transition-colors shrink-0"
                    title="Batal"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Delete Reason Modal -->
    @if($showDeleteModal)
    <div class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="$set('showDeleteModal', false)"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-in zoom-in-95 duration-300">
                <div class="bg-white px-8 pt-8 pb-6">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-2xl bg-rose-50 sm:mx-0 sm:h-12 sm:w-12">
                            <svg class="h-7 w-7 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-5 sm:text-left">
                            <h3 class="text-xl font-black text-slate-900 tracking-tight" id="modal-title">Konfirmasi Hapus Peserta</h3>
                            <div class="mt-2">
                                <p class="text-sm text-slate-500 font-medium">Data ini akan dipindahkan ke Sampah. Mohon tuliskan alasan penghapusan untuk keperluan audit.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Alasan Penghapusan</label>
                        <textarea 
                            wire:model="deleteReason" 
                            rows="3" 
                            class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 rounded-2xl font-bold text-sm transition-all placeholder:text-slate-300"
                            placeholder="Misal: Salah input data, Pindah sekolah, dll..."
                        ></textarea>
                        @error('deleteReason') <span class="text-[10px] font-bold text-rose-600 mt-1 ml-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-4 p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-start gap-3">
                        <input 
                            type="checkbox" 
                            wire:model.live="releaseDistance" 
                            id="releaseDistance"
                            class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 w-5 h-5 cursor-pointer"
                        >
                        <label for="releaseDistance" class="text-xs font-bold text-slate-700 leading-tight cursor-pointer">
                            Lepas Link Ukur Jarak (Kembalikan status data ukur jarak menjadi 'Belum Digunakan')
                        </label>
                    </div>

                    <div class="mt-6 p-4 bg-rose-50 rounded-2xl border border-rose-100 flex items-start gap-3">
                        <input 
                            type="checkbox" 
                            wire:model.live="confirmDeleteCheck" 
                            id="confirmDeleteCheck"
                            class="mt-0.5 rounded border-rose-300 text-rose-600 focus:ring-rose-500 w-5 h-5 cursor-pointer"
                        >
                        <label for="confirmDeleteCheck" class="text-xs font-bold text-rose-900 leading-tight cursor-pointer">
                            Saya sadar dan yakin ingin memindahkan data ini ke dalam Sampah. Data yang dihapus tetap dapat dipulihkan melalui Tab Sampah.
                        </label>
                    </div>
                </div>
                <div class="bg-slate-50 px-8 py-6 sm:flex sm:flex-row-reverse gap-3">
                    <button 
                        type="button" 
                        wire:click="confirmDelete" 
                        @disabled(!$confirmDeleteCheck)
                        class="w-full inline-flex justify-center rounded-2xl border border-transparent shadow-lg {{ $confirmDeleteCheck ? 'bg-rose-600 shadow-rose-200 hover:bg-rose-700' : 'bg-slate-300 cursor-not-allowed shadow-none' }} px-6 py-3 text-xs font-black text-white uppercase tracking-widest transition-all sm:w-auto"
                    >
                        HAPUS SEKARANG
                    </button>
                    <button type="button" wire:click="$set('showDeleteModal', false)" class="mt-3 w-full inline-flex justify-center rounded-2xl border-2 border-slate-200 px-6 py-3 bg-white text-xs font-black text-slate-600 uppercase tracking-widest hover:bg-slate-50 transition-all sm:mt-0 sm:w-auto">
                        BATAL
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif


    <!-- Status Update Modal -->
    @if($showStatusModal)
    <div class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="$set('showStatusModal', false)"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full animate-in zoom-in-95 duration-300 border border-slate-200">
                @if($this->selectedStudent)
                <div class="bg-white px-6 pt-8 pb-6 sm:px-8 sm:pt-10">
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 shadow-sm border border-emerald-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V1"/></svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-slate-900 leading-tight">Ubah Status Seleksi</h3>
                                <p class="text-slate-500 text-sm font-medium mt-1">Siswa: <span class="text-blue-600 font-bold">{{ $this->selectedStudent->nama_lengkap }}</span></p>
                            </div>
                        </div>
                        <button wire:click="$set('showStatusModal', false)" class="p-2 bg-slate-100 text-slate-400 hover:text-slate-600 rounded-xl transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Left: Status Selection -->
                        <div class="space-y-4">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block ml-1">Pilih Status Baru</label>
                            <div class="space-y-2">
                                @foreach($statusOptions as $val => $label)
                                    <label class="relative flex items-center p-3 rounded-xl border-2 cursor-pointer transition-all {{ $selectedStatus === $val ? 'border-blue-500 bg-blue-50/50' : 'border-slate-50 hover:border-slate-200 bg-slate-50/50' }}">
                                        <input type="radio" wire:model.live="selectedStatus" value="{{ $val }}" class="w-4 h-4 text-blue-600 border-slate-300 focus:ring-blue-500">
                                        <span class="ml-3 flex flex-col">
                                            <span class="text-xs font-black {{ $selectedStatus === $val ? 'text-blue-700' : 'text-slate-700' }}">{{ $label }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Right: Reason & Checklists -->
                        <div class="space-y-5">
                            <!-- Reason -->
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block ml-1">Alasan Perubahan</label>
                                <textarea 
                                    wire:model="statusReason" 
                                    rows="3" 
                                    class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all placeholder:text-slate-300"
                                    placeholder="Jelaskan alasan perubahan status..."
                                ></textarea>
                                @error('statusReason') <p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Checkboxes -->
                            <div class="space-y-3">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block ml-1">Konfirmasi Panitia</label>
                                
                                @if($this->selectedStudent->status_seleksi === 'draft' && $selectedStatus === 'verified')
                                    <label class="flex items-start gap-3 p-3 bg-blue-50 rounded-xl border border-blue-100 cursor-pointer hover:bg-blue-100/50 transition-all">
                                        <input type="checkbox" wire:model="statusCheckboxes" value="verified_correct" class="mt-1 w-4 h-4 text-blue-600 rounded border-blue-300 focus:ring-blue-500">
                                        <span class="text-[11px] font-bold text-blue-700 leading-relaxed">Saya menyatakan bahwa panitia sudah mengecek data-data siswa dengan benar dan valid.</span>
                                    </label>
                                @elseif($this->selectedStudent->status_seleksi === 'verified' && $selectedStatus === 'draft')
                                    <label class="flex items-start gap-3 p-3 bg-amber-50 rounded-xl border border-amber-100 cursor-pointer hover:bg-amber-100/50 transition-all">
                                        <input type="checkbox" wire:model="statusCheckboxes" value="return_to_draft" class="mt-1 w-4 h-4 text-amber-600 rounded border-amber-300 focus:ring-amber-500">
                                        <span class="text-[11px] font-bold text-amber-700 leading-relaxed">Kembalikan ke status Draft untuk perbaikan data oleh siswa atau panitia.</span>
                                    </label>
                                @else
                                    <label class="flex items-start gap-3 p-3 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-100 transition-all">
                                        <input type="checkbox" wire:model="statusCheckboxes" value="confirmed" class="mt-1 w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                                        <span class="text-[11px] font-bold text-slate-600 leading-relaxed">Konfirmasi perubahan status ini sudah sesuai dengan prosedur.</span>
                                    </label>
                                @endif
                                @error('statusCheckboxes') <p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- History Section -->
                    <div class="mt-10 border-t border-slate-100 pt-6">
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Riwayat Perubahan Status</h4>
                        </div>
                        <div class="space-y-3 max-h-40 overflow-y-auto pr-2 custom-scrollbar">
                            @forelse($this->statusHistories as $history)
                                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                                    <div class="flex justify-between items-start mb-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-slate-200 text-slate-600 uppercase">{{ $history->old_status }}</span>
                                            <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
                                            <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-blue-100 text-blue-700 uppercase">{{ $history->new_status }}</span>
                                        </div>
                                        <span class="text-[9px] font-bold text-slate-400">{{ $history->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    <p class="text-[10px] text-slate-600 font-medium italic">"{{ $history->alasan }}"</p>
                                    <div class="mt-1 text-[9px] font-black text-blue-500 uppercase tracking-tighter">— {{ $history->user?->name ?? 'System' }}</div>
                                </div>
                            @empty
                                <p class="text-[10px] text-slate-400 italic text-center py-2">Belum ada riwayat perubahan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 px-8 py-6 sm:flex sm:flex-row-reverse gap-3">
                    <button 
                        type="button" 
                        wire:click="updateStatus" 
                        class="w-full inline-flex justify-center rounded-2xl border border-transparent shadow-lg bg-emerald-600 shadow-emerald-200 hover:bg-emerald-700 px-8 py-3.5 text-xs font-black text-white uppercase tracking-widest transition-all sm:w-auto active:scale-95"
                    >
                        SIMPAN PERUBAHAN
                    </button>
                    <button type="button" wire:click="$set('showStatusModal', false)" class="mt-3 w-full inline-flex justify-center rounded-2xl border-2 border-slate-200 px-6 py-3.5 bg-white text-xs font-black text-slate-600 uppercase tracking-widest hover:bg-slate-50 transition-all sm:mt-0 sm:w-auto">
                        BATAL
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Verify Modal -->
    @if($showQuickVerifyModal)
    <div class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="quick-verify-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="$set('showQuickVerifyModal', false)"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-in zoom-in-95 duration-300 border border-slate-200">
                <div class="bg-white px-6 pt-8 pb-6 sm:px-8">
                    {{-- Header --}}
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-teal-50 flex items-center justify-center text-teal-600 shadow-sm border border-teal-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-slate-900 leading-tight" id="quick-verify-title">Verifikasi Langsung</h3>
                                <p class="text-slate-500 text-sm font-medium mt-0.5">Ubah status Draft → Terverifikasi</p>
                            </div>
                        </div>
                        <button wire:click="$set('showQuickVerifyModal', false)" class="p-2 bg-slate-100 text-slate-400 hover:text-slate-600 rounded-xl transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    {{-- Student Info Card --}}
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 mb-6 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Siswa</span>
                            <span class="text-sm font-bold text-slate-900">{{ $quickVerifyStudentName }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">No. Pendaftaran Lama</span>
                            <span class="text-sm font-bold text-blue-600">{{ $quickVerifyOldNumber }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Jalur Masuk</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold bg-blue-50 text-blue-700 border border-blue-100 uppercase tracking-tight">{{ $quickVerifyJalur }}</span>
                        </div>
                    </div>

                    {{-- New Registration Number Preview --}}
                    <div class="p-4 bg-teal-50 rounded-2xl border border-teal-200 mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-teal-100 flex items-center justify-center text-teal-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5l-3.9 19.5m-2.1-19.5l-3.9 19.5"/></svg>
                            </div>
                            <div>
                                <div class="text-[10px] font-black text-teal-600 uppercase tracking-widest">No. Pendaftaran Baru (Panitia)</div>
                                <div class="text-lg font-black text-teal-800 tracking-wide">{{ $quickVerifyNewNumber }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Reason --}}
                    <div class="mb-5">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Catatan / Alasan Verifikasi</label>
                        <textarea 
                            wire:model="quickVerifyReason" 
                            rows="3" 
                            class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 rounded-2xl font-bold text-sm transition-all placeholder:text-slate-300"
                            placeholder="Misal: Data siswa sudah lengkap dan valid, siap diverifikasi..."
                        ></textarea>
                        @error('quickVerifyReason') <span class="text-[10px] font-bold text-rose-600 mt-1 ml-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Confirmation Checkbox --}}
                    <div class="p-4 bg-blue-50 rounded-2xl border border-blue-100">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input 
                                type="checkbox" 
                                wire:model.live="quickVerifyConfirm" 
                                class="mt-0.5 rounded border-blue-300 text-teal-600 focus:ring-teal-500 w-5 h-5 cursor-pointer"
                            >
                            <span class="text-[11px] font-bold text-blue-700 leading-relaxed">
                                Saya menyatakan bahwa data siswa sudah diperiksa dengan benar dan valid. Status akan diubah menjadi <strong>Terverifikasi</strong> dan nomor pendaftaran baru akan diberikan.
                            </span>
                        </label>
                    </div>
                </div>

                {{-- Footer Buttons --}}
                <div class="bg-slate-50 px-8 py-6 sm:flex sm:flex-row-reverse gap-3">
                    <button 
                        type="button" 
                        wire:click="executeQuickVerify" 
                        @disabled(!$quickVerifyConfirm)
                        class="w-full inline-flex justify-center rounded-2xl border border-transparent shadow-lg {{ $quickVerifyConfirm ? 'bg-teal-600 shadow-teal-200 hover:bg-teal-700' : 'bg-slate-300 cursor-not-allowed shadow-none' }} px-6 py-3 text-xs font-black text-white uppercase tracking-widest transition-all sm:w-auto"
                    >
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                        VERIFIKASI SEKARANG
                    </button>
                    <button type="button" wire:click="$set('showQuickVerifyModal', false)" class="mt-3 w-full inline-flex justify-center rounded-2xl border-2 border-slate-200 px-6 py-3 bg-white text-xs font-black text-slate-600 uppercase tracking-widest hover:bg-slate-50 transition-all sm:mt-0 sm:w-auto">
                        BATAL
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Verify Success Modal -->
    @if($showQuickVerifySuccessModal)
    <div class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-md animate-in fade-in duration-500">
        <div class="bg-white w-full max-w-xl rounded-[2.5rem] shadow-[0_32px_64px_-12px_rgba(0,0,0,0.2)] overflow-hidden animate-in zoom-in-95 slide-in-from-bottom-10 duration-500 border border-white/20">
            
            <!-- Header Section with Celebration Gradient -->
            <div class="relative bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-500 p-12 text-center overflow-hidden">
                <div class="absolute inset-0 bg-grid-white/[0.1] -z-0"></div>
                <div class="absolute top-0 right-0 -mr-10 -mt-10 w-40 h-40 bg-white/20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-10 -mb-10 w-32 h-32 bg-emerald-400/30 rounded-full blur-2xl"></div>
                
                <div class="relative z-10 space-y-6">
                    <div class="w-24 h-24 bg-white/20 backdrop-blur-md rounded-3xl flex items-center justify-center mx-auto shadow-2xl border border-white/30 animate-bounce">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-3xl font-black text-white mb-2 tracking-tight">Verifikasi Berhasil!</h3>
                        <p class="text-emerald-50 font-medium text-lg leading-relaxed max-w-md mx-auto">
                            Data <span class="font-black underline decoration-2 underline-offset-4">{{ $quickVerifyStudentName }}</span> telah diverifikasi.
                        </p>
                        <p class="text-emerald-100 font-bold text-sm mt-2">
                            Nomor Pendaftaran: <span class="text-white">{{ $quickVerifyNewNumber }}</span>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Actions Content -->
            <div class="p-10 bg-white">
                <p class="text-center text-slate-400 font-bold text-xs uppercase tracking-[0.2em] mb-8">Pilih Tindakan Selanjutnya</p>
                
                <div class="flex justify-center gap-6">
                    @if($quickVerifyFinalStudentId)
                    <a href="{{ route('admin.students.print', $quickVerifyFinalStudentId) }}" target="_blank" class="flex-1 max-w-[200px] group relative flex flex-col items-center justify-center gap-4 p-6 bg-gradient-to-br from-orange-400 to-rose-600 text-white rounded-[2rem] transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-orange-200 border-2 border-white/20 active:scale-95 shadow-xl shadow-orange-100/50">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center group-hover:scale-110 group-hover:bg-white/30 transition-all duration-300 shadow-inner">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
                        </div>
                        <span class="text-[11px] font-black uppercase tracking-widest text-center leading-tight">Cetak Bukti<br>Pendaftaran</span>
                    </a>
                    @endif
                </div>
            </div>
            
            <div class="px-10 py-6 bg-slate-50/50 border-t border-slate-100 flex items-center justify-between">
                <button wire:click="$set('showQuickVerifySuccessModal', false)" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:text-blue-700">Tutup</button>
            </div>
        </div>
    </div>
    @endif

    @if($showQuickEdit)
    <div class="fixed inset-0 z-[70] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="$set('showQuickEdit', false)"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-in zoom-in-95 duration-300 border border-slate-200">
                <div class="bg-white px-8 pt-8 pb-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold">
                                @if($editSection === 'identitas') 👤 @else 📊 @endif
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-slate-900 tracking-tight">
                                    Quick Edit: {{ $editSection === 'identitas' ? 'Identitas & NIK' : 'Update Nilai' }}
                                </h3>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Lengkapi data dengan teliti</p>
                            </div>
                        </div>
                        <button wire:click="$set('showQuickEdit', false)" class="text-slate-400 hover:text-slate-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="space-y-4">
                        @if($editSection === 'identitas')
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Nama Lengkap</label>
                                    <input type="text" wire:model="editData.nama_lengkap" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1.5 ml-1">NISN</label>
                                        <input type="text" wire:model="editData.nisn" maxlength="10" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1.5 ml-1">NIK</label>
                                        <input type="text" wire:model="editData.nik" maxlength="16" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1.5 ml-1">No. HP / WhatsApp</label>
                                        <input type="text" wire:model="editData.no_hp" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                    </div>
                                </div>
                            </div>
                        @elseif($editSection === 'nilai')
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="col-span-2">
                                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Rata-rata Rapor</label>
                                        <input type="number" step="0.01" wire:model.live="editData.rata_rata_rapor" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Nilai TKA MTK</label>
                                        <input type="number" step="0.01" wire:model.live="editData.nilai_tka_mtk" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Nilai TKA B.Indo</label>
                                        <input type="number" step="0.01" wire:model.live="editData.nilai_tka_bindo" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                                    </div>
                                </div>
                                <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-100">
                                    <div class="flex justify-between items-center">
                                        <span class="text-[10px] font-black text-emerald-700 uppercase tracking-widest">Estimasi Skor Akhir</span>
                                        <span class="text-xl font-black text-emerald-600">
                                            @php
                                                $bobotRapot = (float)(\App\Models\AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
                                                $bobotTka = (float)(\App\Models\AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);
                                                $mtk = (float)($editData['nilai_tka_mtk'] ?? 0);
                                                $bindo = (float)($editData['nilai_tka_bindo'] ?? 0);
                                                $tkaAvg = ($mtk + $bindo) / 2;
                                                $rapor = (float)($editData['rata_rata_rapor'] ?? 0) * ($bobotRapot / 100);
                                                $tka = $tkaAvg * ($bobotTka / 100);
                                                $total = $rapor + $tka;
                                            @endphp
                                            {{ number_format($total, 2) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-slate-50 px-8 py-6 flex flex-col sm:flex-row-reverse gap-3">
                    <button 
                        type="button" 
                        wire:click="saveQuickEdit" 
                        class="w-full inline-flex justify-center rounded-2xl bg-indigo-600 hover:bg-indigo-700 px-6 py-3.5 text-xs font-black text-white uppercase tracking-widest transition-all shadow-lg shadow-indigo-200 active:scale-95 sm:w-auto"
                    >
                        SIMPAN PERUBAHAN
                    </button>
                    <button type="button" wire:click="$set('showQuickEdit', false)" class="w-full inline-flex justify-center rounded-2xl border-2 border-slate-200 px-6 py-3.5 bg-white text-xs font-black text-slate-600 uppercase tracking-widest hover:bg-slate-50 transition-all sm:w-auto">
                        BATAL
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
    <!-- Ukur Jarak View Modal -->
    @if($showUkurJarakViewModal && $this->ukurJarakStudent)
    <div class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="$set('showUkurJarakViewModal', false)"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-in zoom-in-95 duration-300 border border-slate-200">
                <div class="bg-white px-6 pt-8 pb-6 sm:px-8 sm:pt-10">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-black text-slate-900 leading-tight">Detail Ukur Jarak</h3>
                        <button wire:click="$set('showUkurJarakViewModal', false)" class="p-2 bg-slate-100 text-slate-400 hover:text-slate-600 rounded-xl transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-3 gap-2 border-b border-slate-100 pb-2">
                            <span class="text-xs font-bold text-slate-500">Nama Lengkap</span>
                            <span class="text-sm font-black text-slate-900 col-span-2">{{ $this->ukurJarakStudent->nama_lengkap }}</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2 border-b border-slate-100 pb-2">
                            <span class="text-xs font-bold text-slate-500">NIK</span>
                            <span class="text-sm font-black text-slate-900 col-span-2">{{ $this->ukurJarakStudent->nik }}</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2 border-b border-slate-100 pb-2">
                            <span class="text-xs font-bold text-slate-500">NISN</span>
                            <span class="text-sm font-black text-slate-900 col-span-2">{{ $this->ukurJarakStudent->nisn }}</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2 border-b border-slate-100 pb-2">
                            <span class="text-xs font-bold text-slate-500">Jarak</span>
                            <span class="text-sm font-black text-emerald-600 col-span-2">{{ number_format($this->ukurJarakStudent->jarak_sekolah_meter, 0, ',', '.') }} Meter</span>
                        </div>
                        <div class="pt-4">
                            <span class="text-xs font-black text-slate-500 uppercase tracking-widest block mb-3">Bukti Jarak</span>
                            @php
                                $doc = $this->ukurJarakStudent->documents->where('jenis_dokumen', 'bukti_jarak')->first();
                            @endphp
                            @if($doc)
                                @if(in_array(pathinfo($doc->file_path, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'webp']))
                                    <img src="{{ Storage::url($doc->file_path) }}" alt="Bukti Jarak" class="w-full rounded-2xl border-2 border-slate-100 shadow-sm max-h-[300px] object-contain bg-slate-50">
                                @else
                                    <div class="p-6 bg-slate-50 rounded-2xl border-2 border-slate-100 text-center">
                                        <svg class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        <p class="text-sm font-bold text-slate-600 mb-4">Dokumen berupa PDF</p>
                                        <a href="{{ Storage::url($doc->file_path) }}" 
                                           @click.prevent="previewUrl = '{{ Storage::url($doc->file_path) }}'; previewType = '{{ str_ends_with(strtolower($doc->file_path), '.pdf') ? 'pdf' : 'image' }}'; showPreview = true"
                                           class="inline-flex px-4 py-2 bg-blue-500 text-white text-xs font-black rounded-lg hover:bg-blue-600 transition-colors">Buka PDF</a>
                                    </div>
                                @endif
                            @else
                                <div class="p-4 bg-slate-50 rounded-xl text-center text-sm font-medium text-slate-500">Tidak ada bukti yang diunggah.</div>
                            @endif
                        </div>
                    </div>

                    {{-- Log Perubahan Ukur Jarak (hanya admin/superadmin) --}}
                    @if(auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']) && $this->ukurJarakStudent->distanceMeasurement?->keterangan)
                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <div x-data="{ openDmLog: false }">
                            <button type="button" @click="openDmLog = !openDmLog"
                                class="flex items-center gap-2 text-[10px] font-black text-amber-700 hover:text-amber-900 uppercase tracking-widest transition-colors mb-3">
                                <svg class="w-3.5 h-3.5 transition-transform" :class="{ 'rotate-90': openDmLog }" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                📋 Log Perubahan Ukur Jarak
                                <span class="bg-amber-200 text-amber-800 px-1.5 py-0.5 rounded-md font-black">
                                    {{ substr_count(trim($this->ukurJarakStudent->distanceMeasurement->keterangan), "\n") + 1 }} entri
                                </span>
                            </button>
                            <div x-show="openDmLog" x-transition class="p-3 bg-amber-50 border border-amber-200 rounded-xl">
                                <pre class="text-[10px] text-slate-600 font-mono whitespace-pre-wrap leading-relaxed">{{ trim($this->ukurJarakStudent->distanceMeasurement->keterangan) }}</pre>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Preview Modal -->
    <div x-show="showPreview" 
         class="fixed inset-0 z-[150] flex items-center justify-center p-4 bg-slate-900/90 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-cloak>
        <div class="bg-white w-full max-w-5xl h-[90vh] rounded-3xl shadow-2xl overflow-hidden flex flex-col relative" @click.away="showPreview = false">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight">Pratinjau Dokumen</h3>
                <button @click="showPreview = false" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 bg-slate-50 overflow-auto flex items-center justify-center p-4">
                <template x-if="previewType === 'image'">
                    <img :src="previewUrl" class="max-w-full max-h-full object-contain rounded-lg shadow-lg">
                </template>
                <template x-if="previewType === 'pdf'">
                    <iframe :src="previewUrl" class="w-full h-full rounded-lg border-0 bg-white" frameborder="0"></iframe>
                </template>
            </div>
            <div class="p-4 bg-white border-t border-slate-100 flex justify-end shrink-0">
                <a :href="previewUrl" target="_blank" class="px-6 py-2 bg-blue-600 text-white rounded-xl font-black text-xs uppercase tracking-widest hover:bg-blue-700 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Buka di Tab Baru
                </a>
            </div>
        </div>
    </div>
    <!-- Link Distance Modal -->
    @if($showLinkModal)
    <div class="fixed inset-0 z-[999] flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showLinkModal', false)"></div>

        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl relative z-[1000] overflow-hidden border border-slate-200 animate-in zoom-in-95 duration-300">
            <!-- Modal Header -->
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center border border-blue-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" /></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight">Pasang Link Jarak</h3>
                        <p class="text-xs font-black text-blue-600 truncate max-w-[250px] uppercase">{{ $this->selectedStudent->nama_lengkap ?? '-' }}</p>
                    </div>
                </div>
                <button wire:click="$set('showLinkModal', false)" class="text-slate-400 hover:text-rose-500 p-2 bg-slate-50 hover:bg-rose-50 rounded-xl transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="flex flex-col max-h-[75vh]">
                <!-- Search Bar -->
                <div class="p-4 bg-slate-50/50 border-b border-slate-100">
                    <div class="relative group">
                        <input 
                            type="search" 
                            wire:model.live.debounce.300ms="linkSearch"
                            class="w-full pl-10 pr-4 py-2.5 bg-white border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl font-bold text-sm transition-all shadow-sm"
                            placeholder="Cari Nama, NIK, atau NISN..."
                        >
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </div>
                    </div>
                </div>

                <!-- Results List -->
                <div class="flex-1 overflow-y-auto p-4 space-y-3 custom-scrollbar">
                    @forelse($this->availableMeasurements as $m)
                        @php
                            $student = $this->selectedStudent;
                            $nameMatch = $student && strtoupper(trim($student->nama_lengkap)) === strtoupper(trim($m->nama_lengkap));
                            $nikMatch = $student && trim($student->nik) === trim($m->nik);
                            $nisnMatch = $student && trim($student->nisn) === trim($m->nisn);
                            $schoolMatch = $student && (int)$student->school_of_origin_id === (int)$m->school_of_origin_id;
                            $isFullMatch = $nameMatch && $nikMatch && $nisnMatch && $schoolMatch;
                        @endphp
                        
                        <div class="p-4 rounded-2xl border transition-all {{ $isFullMatch ? 'border-emerald-100 bg-emerald-50/50 hover:border-emerald-400' : 'border-slate-100 bg-white hover:border-rose-200' }}">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div class="flex-1 min-w-0 space-y-3">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 {{ $isFullMatch ? 'bg-emerald-500' : 'bg-rose-500' }} text-white text-[10px] font-black uppercase tracking-widest rounded">
                                            {{ $isFullMatch ? '✓ MATCH' : '✗ MISMATCH' }}
                                        </span>
                                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-tighter">ID: {{ $m->registration_code }}</span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-x-6 gap-y-2">
                                        <div class="flex items-center gap-2 overflow-hidden">
                                            <div class="w-2 h-2 rounded-full {{ $nameMatch ? 'bg-emerald-500' : 'bg-rose-500' }} shrink-0"></div>
                                            <span class="text-xs font-black truncate {{ $nameMatch ? 'text-slate-800' : 'text-rose-600' }}">{{ $m->nama_lengkap }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 overflow-hidden">
                                            <div class="w-2 h-2 rounded-full {{ $schoolMatch ? 'bg-emerald-500' : 'bg-rose-500' }} shrink-0"></div>
                                            <span class="text-xs font-black truncate {{ $schoolMatch ? 'text-slate-800' : 'text-rose-600' }}">{{ $m->schoolOfOrigin?->nama ?? '-' }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 overflow-hidden">
                                            <div class="w-2 h-2 rounded-full {{ $nikMatch ? 'bg-emerald-500' : 'bg-rose-500' }} shrink-0"></div>
                                            <span class="text-xs font-black truncate {{ $nikMatch ? 'text-slate-800' : 'text-rose-600' }}">{{ $m->nik }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 overflow-hidden">
                                            <div class="w-2 h-2 rounded-full {{ $nisnMatch ? 'bg-emerald-500' : 'bg-rose-500' }} shrink-0"></div>
                                            <span class="text-xs font-black truncate {{ $nisnMatch ? 'text-slate-800' : 'text-rose-600' }}">{{ $m->nisn }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex sm:flex-col items-center justify-between sm:justify-center gap-2 w-full sm:w-32 shrink-0">
                                    <span class="text-sm font-black text-blue-600">{{ number_format($m->jarak_meter, 0, ',', '.') }}m</span>
                                    @if($isFullMatch)
                                        <button 
                                            type="button"
                                            wire:click="linkDistance({{ $m->id }})"
                                            class="w-full py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all bg-emerald-600 text-white shadow-lg shadow-emerald-200 active:scale-95"
                                        >
                                            ✓ PILIH
                                        </button>
                                    @else
                                        <button 
                                            type="button"
                                            onclick="alert('Mohon maaf data tidak sesuai')"
                                            class="w-full py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all bg-slate-200 text-slate-400"
                                        >
                                            ✗ TIDAK COCOK
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center text-slate-400 text-[11px] font-bold italic">Data tidak ditemukan.</div>
                    @endforelse
                </div>

                <!-- Modal Footer -->
                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between shrink-0">
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter max-w-[150px]">Pastikan data identik untuk integritas sistem.</span>
                    <button type="button" wire:click="$set('showLinkModal', false)" class="px-5 py-2 bg-white border border-slate-200 rounded-xl text-[10px] font-black text-slate-500 uppercase tracking-widest hover:bg-slate-100">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Force Delete Confirmation Modal -->
    @if($showForceDeleteModal)
    <div class="fixed inset-0 z-[70] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-md transition-opacity" aria-hidden="true" wire:click="$set('showForceDeleteModal', false)"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-in zoom-in-95 duration-300 border-4 border-rose-500/20">
                <div class="bg-white px-8 pt-8 pb-6">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-16 w-16 rounded-2xl bg-rose-100 sm:mx-0 sm:h-14 sm:w-14 shadow-inner">
                            <svg class="h-8 w-8 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-4 text-center sm:mt-0 sm:ml-6 sm:text-left">
                            <h3 class="text-2xl font-black text-rose-600 tracking-tight leading-none mb-2 uppercase" id="modal-title">Hapus Permanen?</h3>
                            <div class="mt-2">
                                <p class="text-sm text-slate-500 font-bold leading-relaxed">
                                    <span class="text-rose-600">PERINGATAN KERAS!</span> Data peserta ini beserta seluruh berkas dan riwayatnya akan dihapus selamanya dari database. Tindakan ini <span class="underline decoration-rose-500 decoration-2">TIDAK DAPAT DIBATALKAN</span>.
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($this->selectedStudent && $this->selectedStudent->distance_measurement_id)
                    <div class="mt-8 space-y-4">
                        <div class="p-4 bg-rose-50 rounded-2xl border-2 border-rose-100 shadow-sm">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 mt-1">
                                    <input 
                                        type="checkbox" 
                                        wire:model.live="forceDeleteDistanceRecord" 
                                        id="forceDeleteDistanceRecord"
                                        class="w-6 h-6 rounded-lg border-rose-300 text-rose-600 focus:ring-rose-500 cursor-pointer shadow-sm"
                                    >
                                </div>
                                <label for="forceDeleteDistanceRecord" class="cursor-pointer group">
                                    <span class="block text-[11px] font-black text-rose-700 uppercase tracking-widest mb-1">Opsi Tambahan</span>
                                    <span class="text-xs font-bold text-slate-700 leading-snug block group-hover:text-rose-600 transition-colors">
                                        Hapus juga data ukur jarak dari database secara permanen.
                                    </span>
                                    <span class="text-[10px] text-slate-400 mt-1 block italic leading-tight">
                                        *Jika tidak dicentang, data ukur jarak hanya akan dilepas (status menjadi Belum Digunakan) dan tetap tersimpan di database.
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                
                <div class="bg-slate-50 px-8 py-6 sm:flex sm:flex-row-reverse gap-4">
                    <button 
                        type="button" 
                        wire:click="forceDeleteParticipant" 
                        class="w-full inline-flex justify-center rounded-2xl border border-transparent shadow-xl shadow-rose-200 bg-rose-600 px-8 py-4 text-xs font-black text-white uppercase tracking-widest hover:bg-rose-700 transition-all active:scale-95 sm:w-auto"
                    >
                        YA, HAPUS PERMANEN
                    </button>
                    <button 
                        type="button" 
                        wire:click="$set('showForceDeleteModal', false)" 
                        class="mt-3 w-full inline-flex justify-center rounded-2xl border-2 border-slate-200 px-8 py-4 bg-white text-xs font-black text-slate-500 uppercase tracking-widest hover:bg-slate-50 transition-all sm:mt-0 sm:w-auto"
                    >
                        BATAL
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endif
</div>

