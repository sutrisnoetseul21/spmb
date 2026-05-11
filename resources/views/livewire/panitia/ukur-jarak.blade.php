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
            <h2 class="text-xl sm:text-2xl font-extrabold mb-2 tracking-tight">
                {{ $viewMode === 'list' ? 'Daftar Pengukuran Jarak' : ($student_id ? 'Ubah Data Pengukuran' : 'Input Jarak Siswa Baru') }}
            </h2>
            <p class="text-blue-100 text-sm mb-6 max-w-lg mx-auto">
                {{ $viewMode === 'list' 
                    ? 'Kelola data pengukuran jarak siswa untuk keperluan seleksi zonasi dengan akurat.' 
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
                            placeholder="Cari nama, NIK, atau NISN..."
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
                        wire:click="setMode('form')"
                        class="px-6 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-sm rounded-xl uppercase tracking-wider shadow-lg transform active:scale-95 transition-all flex items-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah / Input Jarak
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

        @if($viewMode === 'list')
            <!-- Table Section -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white border-b border-slate-200">
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Nama Lengkap</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">NISN / NIK</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Sekolah Asal</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Jarak (m)</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Bukti</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Penginput</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($participants as $participant)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-900">{{ $participant->nama_lengkap }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 font-medium">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-[10px] uppercase font-black text-slate-400">NISN: <span class="text-slate-700">{{ $participant->nisn ?? '-' }}</span></span>
                                        <span class="text-[10px] uppercase font-black text-slate-400">NIK: <span class="text-slate-700">{{ $participant->nik ?? '-' }}</span></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 font-medium truncate max-w-[12rem]">
                                    {{ $participant->schoolOfOrigin?->nama ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-slate-800">
                                    {{ number_format($participant->jarak_sekolah_meter, 0, ',', '.') }} <span class="text-slate-500 text-[10px] uppercase">m</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 font-bold">
                                    @php
                                        $doc = $participant->documents->where('jenis_dokumen', 'bukti_jarak')->first();
                                    @endphp
                                    @if($doc)
                                        <button 
                                           @click.prevent="previewUrl = '{{ Storage::url($doc->file_path) }}'; previewType = '{{ str_ends_with(strtolower($doc->file_path), '.pdf') ? 'pdf' : 'image' }}'; showPreview = true"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg> Lihat
                                        </button>
                                    @else
                                        <span class="text-slate-400 italic text-xs">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-[10px] text-slate-500 font-black uppercase tracking-tighter">
                                    {{ $participant->createdBy?->name ?? 'System' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        @if($participant->is_ukur_jarak_used)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-widest shadow-sm">
                                                Digunakan
                                            </span>
                                        @else
                                            @if($this->canEdit($participant))
                                            <button type="button" wire:click="setMode('form', {{ $participant->id }})" class="p-2 bg-amber-400 hover:bg-amber-500 text-slate-900 rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Edit Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            @endif
                                            
                                            @if($this->canDelete($participant))
                                            <button type="button" wire:confirm="Yakin ingin menghapus data ini?" wire:click="deleteParticipant({{ $participant->id }})" class="p-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Hapus Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                            @endif
                                        @endif
                                        <a href="{{ route('admin.students.print-ukur-jarak', $participant) }}" target="_blank" class="p-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Cetak Bukti Jarak">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center bg-slate-50/50">
                                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <h3 class="text-base font-extrabold text-slate-900 mb-1">Belum ada data pengukuran</h3>
                                    <p class="text-sm text-slate-500 max-w-xs mx-auto">Klik tombol "Tambah / Input Jarak" untuk memulai pencatatan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            @if($participants->hasPages())
            <div class="px-6 py-6 bg-slate-50 border-t border-slate-200 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="text-sm font-bold text-slate-600 text-center md:text-left">
                    Menampilkan <span class="text-blue-600">{{ $participants->firstItem() }}</span> sampai <span class="text-blue-600">{{ $participants->lastItem() }}</span> dari <span class="text-blue-600">{{ $participants->total() }}</span> data
                </div>
                <div class="flex items-center gap-2">
                    {{ $participants->links() }}
                </div>
            </div>
            @endif
        @else
            <!-- Form Content -->
            @if($isBlocked)
                <div class="p-12 text-center space-y-6 animate-in fade-in zoom-in duration-500">
                    <div class="w-24 h-24 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto shadow-inner">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div class="max-w-md mx-auto">
                        <h3 class="text-xl font-black text-slate-900 mb-2 tracking-tight uppercase">Fitur Dinonaktifkan</h3>
                        <p class="text-slate-500 font-medium leading-relaxed">
                            Mohon maaf, pengambilan data ukuran jarak melalui portal panitia saat ini ditutup sementara oleh Admin.
                        </p>
                    </div>
                </div>
            @else
                <form wire:submit="confirmSave" class="p-6 md:p-8 space-y-8">
                    <!-- Alert Messages -->
                    <div>
                        @if(session()->has('success'))
                            <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500 shadow-sm mb-4">
                                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span class="text-xs font-bold">{{ session('success') }}</span>
                            </div>
                        @endif
                        @if(session()->has('error'))
                            <div class="p-4 bg-red-50 border border-red-100 text-red-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500 shadow-sm mb-4">
                                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                <span class="text-xs font-bold">{{ session('error') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Left Column: Identity -->
                        <div class="space-y-6">
                            <h4 class="text-[11px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-2">Identitas Siswa</h4>
                            
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700 ml-1">Nama Lengkap Siswa <span class="text-rose-500">*</span></label>
                                <input type="text" wire:model="nama_siswa" placeholder="Sesuai KK/Ijazah" 
                                    class="w-full px-4 py-3.5 bg-slate-50 border-2 border-slate-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all @error('nama_siswa') border-red-300 bg-red-50 @enderror">
                                @error('nama_siswa') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider ml-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="block text-sm font-bold text-slate-700 ml-1">NIK <span class="text-rose-500">*</span></label>
                                    <input type="text" wire:model="nik" placeholder="16 Digit" maxlength="16"
                                        class="w-full px-4 py-3.5 bg-slate-50 border-2 border-slate-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all @error('nik') border-red-300 bg-red-50 @enderror">
                                    @error('nik') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider ml-1">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-bold text-slate-700 ml-1">NISN (Opsional)</label>
                                    <input type="text" wire:model="nisn" placeholder="10 Digit" maxlength="10"
                                        class="w-full px-4 py-3.5 bg-slate-50 border-2 border-slate-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all @error('nisn') border-red-300 bg-red-50 @enderror">
                                    @error('nisn') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider ml-1">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700 ml-1">Sekolah Asal (SD/MI) <span class="text-rose-500">*</span></label>
                                @if($school_of_origin_id)
                                    <div class="w-full px-4 py-4 bg-blue-50 border-2 border-blue-200 rounded-2xl flex items-center justify-between shadow-sm">
                                        <div class="flex items-center gap-3 overflow-hidden">
                                            <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                            </div>
                                            <div class="truncate">
                                                <p class="text-sm font-black text-slate-800 truncate">{{ $searchOriginSchool }}</p>
                                                <p class="text-[9px] font-black text-blue-600 uppercase tracking-widest">Sekolah Terpilih</p>
                                            </div>
                                        </div>
                                        <button type="button" wire:click="clearSchool" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-100 rounded-xl transition-colors flex-shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                @else
                                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                                        <div class="flex gap-2">
                                            <div class="relative group flex-1">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                                </div>
                                                <input type="text" 
                                                    wire:model.live.debounce.300ms="searchOriginSchool"
                                                    @focus="open = true"
                                                    placeholder="Ketik Nama Sekolah..."
                                                    class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border-2 border-slate-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all @error('school_of_origin_id') border-red-300 bg-red-50 @enderror">
                                            </div>
                                            <button type="button" wire:click="$set('showQuickSchoolModal', true)" class="flex-shrink-0 w-[54px] h-[54px] bg-indigo-50 text-indigo-600 rounded-2xl border-2 border-indigo-100 flex items-center justify-center hover:bg-indigo-100 transition-all shadow-sm group-hover:scale-105 active:scale-95" title="Tambah Sekolah Baru">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                                            </button>
                                        </div>
                                        
                                        <div x-show="open" class="absolute z-50 w-full mt-2 bg-white border-2 border-slate-100 rounded-2xl shadow-2xl max-h-64 overflow-y-auto">
                                            @forelse($schoolsOfOrigin as $school)
                                                <button type="button" wire:click="selectSchool({{ $school->id }})" 
                                                    class="w-full text-left px-5 py-3 hover:bg-blue-50 border-b border-slate-50 last:border-0 transition-colors">
                                                    <p class="text-sm font-black text-slate-800">{{ $school->nama }}</p>
                                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">NPSN: {{ $school->npsn ?? '-' }} • {{ $school->alamat ?? '-' }}</p>
                                                </button>
                                            @empty
                                                <div class="p-6 text-center">
                                                    <p class="text-xs font-bold text-slate-400 mb-3 italic">Sekolah tidak ditemukan</p>
                                                    <button type="button" wire:click="$set('showQuickSchoolModal', true)" 
                                                        class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl text-[10px] font-black uppercase tracking-widest border border-indigo-100 hover:bg-indigo-100 transition-all">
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
                        <div class="space-y-6">
                            <h4 class="text-[11px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-2">Data Pengukuran</h4>

                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700 ml-1">Jarak ke Sekolah (Meter) <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <input type="number" wire:model="jarak_meter" placeholder="Contoh: 1250" 
                                        class="w-full px-4 py-3.5 bg-slate-50 border-2 border-slate-100 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 rounded-2xl font-black text-lg transition-all @error('jarak_meter') border-red-300 bg-red-50 @enderror">
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400 font-black">
                                        METER
                                    </div>
                                </div>
                                @error('jarak_meter') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider ml-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700 ml-1">Bukti Ukur Jarak <span class="text-rose-500">*</span></label>
                                <div class="relative" 
                                    x-data="{ isUploading: false, progress: 0 }" 
                                    x-on:livewire-upload-start="isUploading = true" 
                                    x-on:livewire-upload-finish="isUploading = false" 
                                    x-on:livewire-upload-error="isUploading = false" 
                                    x-on:livewire-upload-progress="progress = $event.detail.progress">
                                    
                                    <div class="flex items-center justify-center w-full">
                                        <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-slate-200 border-dashed rounded-3xl cursor-pointer bg-slate-50 hover:bg-white hover:border-blue-400 transition-all group">
                                            <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4">
                                                @if ($bukti_jarak)
                                                    <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 mb-2">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                                    </div>
                                                    <p class="text-xs font-black text-slate-800 uppercase tracking-tighter">{{ $bukti_jarak->getClientOriginalName() }}</p>
                                                    <p class="text-[10px] text-slate-400 mt-1">File siap diunggah</p>
                                                @else
                                                    <svg class="w-8 h-8 mb-3 text-slate-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                    <p class="text-xs font-black text-slate-600 uppercase tracking-widest mb-1">Klik untuk Upload</p>
                                                    <p class="text-[10px] text-slate-400 font-medium">Surat Domisili/KK/Peta (JPG, PNG, PDF max 2MB)</p>
                                                @endif
                                            </div>
                                            <input type="file" wire:model="bukti_jarak" class="hidden" />
                                        </label>
                                    </div>

                                    @if($existing_bukti_url && !$bukti_jarak)
                                        <div class="mt-3 p-3 bg-blue-50 rounded-2xl border border-blue-100 flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                <span class="text-[10px] font-black text-blue-700 uppercase tracking-widest">File Terupload Sebelumnya</span>
                                            </div>
                                            <button type="button" @click.prevent="previewUrl = '{{ $existing_bukti_url }}'; previewType = '{{ $existing_bukti_ext === 'pdf' ? 'pdf' : 'image' }}'; showPreview = true" class="text-[10px] font-black text-blue-600 hover:underline">LIHAT</button>
                                        </div>
                                    @endif

                                    <!-- Progress Bar -->
                                    <div x-show="isUploading" class="mt-4">
                                        <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-blue-600 transition-all duration-300" :style="'width: ' + progress + '%'"></div>
                                        </div>
                                    </div>
                                </div>
                                @error('bukti_jarak') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider ml-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-end gap-4">
                        <button type="button" wire:click="setMode('list')" class="w-full sm:w-auto px-8 py-3.5 bg-white border-2 border-slate-200 text-slate-600 rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-slate-50 transition-all">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" 
                            class="w-full sm:w-auto px-10 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl shadow-blue-200 transition-all transform active:scale-95 disabled:opacity-50">
                            <span wire:loading.remove>Simpan Data Pengukuran</span>
                            <span wire:loading>Memproses...</span>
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
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="$set('showQuickSchoolModal', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-200">
                <div class="bg-white px-8 pt-8 pb-6">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold border border-indigo-100">🏫</div>
                        <div>
                            <h3 class="text-xl font-black text-slate-900 tracking-tight">Tambah Sekolah Baru</h3>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Tambahkan data sekolah asal jika belum terdaftar</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Nama Sekolah <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="new_school_nama" placeholder="Contoh: SD Negeri 1 ..." class="w-full px-4 py-3.5 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                            @error('new_school_nama') <span class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">NPSN (8 Digit)</label>
                            <input type="text" wire:model="new_school_npsn" placeholder="Kosongkan jika tidak tahu" maxlength="8" class="w-full px-4 py-3.5 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                            @error('new_school_npsn') <span class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-8 py-6 flex flex-col sm:flex-row-reverse gap-3">
                    <button type="button" wire:click="addQuickSchool" class="w-full inline-flex justify-center rounded-2xl bg-indigo-600 hover:bg-indigo-700 px-8 py-3.5 text-xs font-black text-white uppercase tracking-widest transition-all shadow-lg shadow-indigo-200 sm:w-auto">Simpan Sekolah</button>
                    <button type="button" wire:click="$set('showQuickSchoolModal', false)" class="w-full inline-flex justify-center rounded-2xl border-2 border-slate-200 px-8 py-3.5 bg-white text-xs font-black text-slate-600 uppercase tracking-widest hover:bg-slate-50 transition-all sm:w-auto">Batal</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Preview Modal -->
    <div x-show="showPreview" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/90 backdrop-blur-md" x-cloak>
        <div class="relative w-full max-w-5xl h-full flex flex-col bg-white rounded-3xl overflow-hidden shadow-2xl animate-in zoom-in-95 duration-300">
            <div class="flex items-center justify-between p-6 border-b border-slate-100 shrink-0">
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Pratinjau Bukti Ukur Jarak</h3>
                <button @click="showPreview = false" class="p-2 bg-slate-100 text-slate-400 hover:text-slate-600 rounded-xl transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 bg-slate-100 overflow-hidden flex items-center justify-center">
                <template x-if="previewType === 'image'">
                    <img :src="previewUrl" class="max-w-full max-h-full object-contain shadow-lg rounded-lg">
                </template>
                <template x-if="previewType === 'pdf'">
                    <iframe :src="previewUrl" class="w-full h-full border-none"></iframe>
                </template>
            </div>
        </div>
    </div>
    @endif

    <!-- Confirm Save Modal -->
    @if($showConfirmModal)
        <div class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300 border-t-8 border-amber-400">
                <div class="p-8 text-center space-y-6">
                    <div class="w-20 h-20 bg-amber-50 rounded-full flex items-center justify-center mx-auto text-amber-500 shadow-inner">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-900 mb-2">Konfirmasi Simpan</h3>
                        <p class="text-sm font-medium text-slate-500 leading-relaxed px-4">Apakah Anda yakin data jarak <strong class="text-slate-800">{{ $jarak_meter }} meter</strong> untuk <strong class="text-slate-800">{{ $nama_siswa }}</strong> sudah benar?</p>
                    </div>
                </div>
                <div class="p-6 bg-slate-50 border-t border-slate-100 flex gap-3">
                    <button type="button" wire:click="$set('showConfirmModal', false)" class="flex-1 px-6 py-3.5 bg-white border border-slate-200 text-slate-600 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">Batal</button>
                    <button type="button" wire:click="save" class="flex-1 px-6 py-3.5 bg-amber-500 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-amber-600 shadow-lg shadow-amber-200 transition-all flex items-center justify-center gap-2">
                        <span wire:loading.remove wire:target="save">Ya, Sudah Benar</span>
                        <span wire:loading wire:target="save">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Success Options Modal -->
    @if($showSuccessModal)
        <div class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300 border-t-8 border-emerald-500">
                <div class="p-8 text-center space-y-4">
                    <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto text-emerald-500 shadow-inner">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-black text-slate-900 mb-2">Penyimpanan Berhasil!</h3>
                        <p class="text-sm font-medium text-slate-500 leading-relaxed px-4">Data pengukuran jarak telah tersimpan ke dalam sistem. Apa yang ingin Anda lakukan selanjutnya?</p>
                    </div>
                </div>
                
                <div class="p-6 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row gap-3 justify-center items-stretch">
                    <!-- Option 1: Ke Beranda -->
                    <button type="button" wire:click="resetUkurJarak" class="flex-1 flex flex-col items-center justify-center gap-3 p-5 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white rounded-2xl hover:from-emerald-600 hover:to-emerald-700 transition-all shadow-lg shadow-emerald-200 hover:-translate-y-1 active:scale-95 group border border-emerald-400/50">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center group-hover:scale-110 group-hover:bg-white/30 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                        </div>
                        <span class="text-[11px] font-black uppercase tracking-widest text-center leading-tight">Ke<br>Beranda</span>
                    </button>

                    <!-- Option 2: Cetak Ukur Jarak -->
                    @if($savedStudentId)
                    <a href="{{ route('admin.students.print-ukur-jarak', $savedStudentId) }}" target="_blank" class="flex-1 flex flex-col items-center justify-center gap-3 p-5 bg-gradient-to-br from-orange-400 to-orange-500 text-white rounded-2xl hover:from-orange-500 hover:to-orange-600 transition-all shadow-lg shadow-orange-200 hover:-translate-y-1 active:scale-95 group border border-orange-300/50">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center group-hover:scale-110 group-hover:bg-white/30 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
                        </div>
                        <span class="text-[11px] font-black uppercase tracking-widest text-center leading-tight">Cetak<br>Ukur Jarak</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>

