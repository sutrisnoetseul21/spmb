@php
    use Illuminate\Support\Str;

    $total = $participants->total();
    $firstItem = $participants->firstItem() ?? 0;
    $lastItem = $participants->lastItem() ?? 0;
    $pageStart = max(1, $participants->currentPage() - 1);
    $pageEnd = min($participants->lastPage(), $participants->currentPage() + 1);
@endphp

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

    <!-- Filter Bar -->
    <div class="p-4 sm:p-6 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <select wire:model.live="pathFilter" class="w-full bg-white border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                <option value="">Semua Jalur Pendaftaran</option>
                @foreach ($pathOptions as $pathId => $pathName)
                    <option value="{{ $pathId }}">{{ $pathName }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex-1">
            <select wire:model.live="statusFilter" class="w-full bg-white border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                <option value="">Semua Status Seleksi</option>
                @foreach ($statusOptions as $statusValue => $statusLabel)
                    <option value="{{ $statusValue }}">{{ $statusLabel }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Table Section -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white border-b border-slate-200">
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
                    <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Asal Sekolah</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Jalur</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($participants as $participant)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-extrabold text-blue-600">{{ $participant->no_pendaftaran }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-900">{{ $participant->nama_lengkap }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 font-medium truncate max-w-[12rem]" title="{{ $participant->schoolOfOrigin?->nama ?? '-' }}">
                            {{ $participant->schoolOfOrigin?->nama ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold bg-blue-50 text-blue-700 border border-blue-100 uppercase tracking-tight">
                                {{ $participant->admissionPath?->nama ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusClass = match($participant->status_seleksi) {
                                    'verified' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'accepted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'draft' => 'bg-slate-100 text-slate-600 border-slate-200',
                                    default => 'bg-blue-50 text-blue-700 border-blue-200',
                                };
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold border {{ $statusClass }} uppercase tracking-tight">
                                {{ $this->statusLabel($participant->status_seleksi) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('pendaftaran.view', $participant) }}" class="p-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>

                                @if($this->canEdit($participant))
                                <a href="{{ route('pendaftaran.edit', $participant) }}" class="p-2 bg-amber-400 hover:bg-amber-500 text-slate-900 rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Edit Data">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                @endif

                                @if($this->canDelete($participant))
                                <button 
                                    type="button" 
                                    wire:click="deleteParticipant({{ $participant->id }})" 
                                    wire:confirm="Apakah Anda yakin ingin menghapus data {{ $participant->nama_lengkap }}?"
                                    class="p-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" 
                                    title="Hapus Data"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                                @endif

                                <a href="{{ route('admin.students.print', $participant) }}" target="_blank" class="p-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg shadow-sm transform hover:-translate-y-0.5 transition-all" title="Cetak Berkas">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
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
