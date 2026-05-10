<div>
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
                    Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Manajemen Berkas Siswa</span>. 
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
<div x-data="{ showPreview: false, previewUrl: '', previewType: '' }">
    <div class="bg-white rounded-3xl shadow-2xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
        <!-- Header & Navigation -->
        <div class="bg-gradient-to-br from-[#0f5bd7] via-[#1497de] to-[#14b8a6] p-8 sm:p-10 text-white relative overflow-hidden">
            <div class="absolute -top-12 -right-12 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-12 -left-12 w-48 h-48 bg-blue-400/20 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <div class="flex flex-wrap items-center justify-between gap-6">
                    <div>
                        <p class="text-[10px] font-black text-blue-200 uppercase tracking-widest mb-2 flex items-center gap-2">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/></svg>
                            Manajemen Berkas Dokumen
                        </p>
                        <h2 class="text-2xl sm:text-3xl font-black tracking-tight mb-1">{{ $student->nama_lengkap }}</h2>
                        <p class="text-blue-100 font-bold text-sm flex items-center gap-3">
                            <span class="px-2 py-0.5 bg-white/20 rounded-lg">{{ $student->no_pendaftaran }}</span>
                            <span class="opacity-60">•</span>
                            <span>{{ $student->admissionPath?->nama ?? '-' }}</span>
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('pendaftaran.berkas.index') }}" class="px-5 py-3 bg-amber-400 hover:bg-amber-300 text-slate-900 font-black text-xs rounded-xl uppercase tracking-wider transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            Cari Siswa Lain
                        </a>
                        <a href="{{ route('daftar-peserta') }}" class="px-5 py-3 bg-white/20 hover:bg-white/30 backdrop-blur-md text-white font-black text-xs rounded-xl uppercase tracking-wider transition-all border border-white/30 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h16.5"/></svg>
                            Daftar Peserta
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <!-- Left: Document Checklist & Upload -->
                <div class="lg:col-span-1">
                    <div class="bg-slate-50 rounded-3xl border-2 border-slate-100 p-8 sticky top-8">
                        <h3 class="text-lg font-black text-slate-900 mb-6 flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 12h3.75M9 15h3.375M9 18h3.375m1.875-12h1.125c.621 0 1.125.504 1.125 1.125v17.25c0 .621-.504 1.125-1.125 1.125h-12.75c-.621 0-1.125-.504-1.125-1.125V7.125c0-.621.504-1.125 1.125-1.125h1.125m2.25 0h4.5m-4.5 0a2.25 2.25 0 00-2.25 2.25v.75a2.25 2.25 0 002.25 2.25h4.5a2.25 2.25 0 002.25-2.25v-.75a2.25 2.25 0 00-2.25-2.25m-4.5 0V3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V6"/></svg>
                            </span>
                            Ceklis Berkas
                        </h3>

                        <div class="space-y-4">
                            @foreach($this->availableTypes as $key => $type)
                                @php
                                    $uploaded = $student->documents->filter(fn($d) => 
                                        $d->jenis_dokumen == $key ||
                                        $d->jenis_dokumen == $type ||
                                        stripos($d->jenis_dokumen, $type) !== false || 
                                        stripos($type, $d->jenis_dokumen) !== false
                                    )->first();
                                @endphp
                                
                                <div class="p-4 rounded-2xl border-2 {{ $uploaded ? 'bg-emerald-50 border-emerald-100' : 'bg-white border-slate-100' }} transition-all">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3 overflow-hidden">
                                            <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center {{ $uploaded ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-100' : 'bg-slate-100 text-slate-400' }}">
                                                @if($uploaded)
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                @else
                                                    <span class="text-[10px] font-black">{{ $loop->iteration }}</span>
                                                @endif
                                            </div>
                                            <div class="truncate">
                                                <h4 class="text-[11px] font-black text-slate-700 uppercase tracking-tight truncate">{{ $type }}</h4>
                                                <p class="text-[9px] font-bold {{ $uploaded ? 'text-emerald-600' : 'text-slate-400' }} uppercase">
                                                    {{ $uploaded ? 'Sudah Diunggah' : 'Belum Ada' }}
                                                </p>
                                            </div>
                                        </div>

                                        @if(!$uploaded)
                                            <div x-data="{ isUploading: false }">
                                                <input type="file" 
                                                       x-ref="fileInput_{{ $loop->index }}" 
                                                       class="hidden" 
                                                       @change="isUploading = true; $wire.set('jenisDokumen', '{{ $key }}'); $wire.upload('newFile', $event.target.files[0], () => { $wire.uploadFile(); isUploading = false; }, () => { isUploading = false; })">
                                                <button type="button" 
                                                        @click="$refs.fileInput_{{ $loop->index }}.click()"
                                                        :disabled="isUploading"
                                                        class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white font-black text-[9px] rounded-lg uppercase tracking-widest transition-all active:scale-95 flex items-center gap-1.5 shadow-md shadow-blue-100">
                                                    <svg x-show="!isUploading" class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                                    <div x-show="isUploading" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                                                    <span>Unggah</span>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            <!-- Custom Upload -->
                            <div class="pt-6 mt-6 border-t border-slate-200">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 ml-1">Unggah Berkas Lainnya</p>
                                <form wire:submit.prevent="uploadFile" class="space-y-4">
                                    <div class="space-y-1">
                                        <input type="text" wire:model="jenisDokumen" class="w-full px-4 py-3 bg-white border-2 border-slate-200 rounded-xl font-bold text-xs text-slate-700 focus:border-blue-500 transition-all" placeholder="Nama Berkas (Contoh: KIP, SKTM, dll)">
                                        @error('jenisDokumen') <p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="relative group">
                                        <input type="file" wire:model="newFile" class="hidden" id="custom-file">
                                        <label for="custom-file" class="w-full px-4 py-6 bg-white border-2 border-dashed border-slate-200 rounded-xl flex flex-col items-center justify-center cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition-all">
                                            @if($newFile)
                                                <span class="text-[10px] font-black text-emerald-600 truncate max-w-full px-2">{{ $newFile->getClientOriginalName() }}</span>
                                            @else
                                                <svg class="w-6 h-6 text-slate-300 mb-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z"/></svg>
                                                <span class="text-[9px] font-bold text-slate-400">Pilih Berkas</span>
                                            @endif
                                        </label>
                                    </div>
                                    <button type="submit" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white font-black text-[10px] rounded-xl uppercase tracking-widest transition-all">Unggah Lainnya</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Document List -->
                <div class="lg:col-span-2">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-lg font-black text-slate-900 uppercase tracking-tight">Daftar Berkas Terupload</h3>
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-[10px] font-black uppercase tracking-widest">{{ $documents->count() }} Berkas</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @forelse($documents as $doc)
                                @php
                                    $extension = strtolower(pathinfo($doc->file_path, PATHINFO_EXTENSION));
                                    $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                    $fileUrl = asset('storage/' . $doc->file_path);
                                @endphp
                                <div class="bg-white rounded-3xl border-2 border-slate-100 p-6 shadow-sm hover:shadow-xl hover:border-blue-100 transition-all group relative overflow-hidden flex flex-col h-full">
                                    <!-- Delete Button -->
                                    <div class="absolute top-0 right-0 p-4 opacity-0 group-hover:opacity-100 transition-opacity z-10">
                                        <button wire:click="deleteFile({{ $doc->id }})" wire:confirm="Apakah Anda yakin ingin menghapus berkas ini?" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>

                                    <div class="flex items-start gap-4 mb-4">
                                        <div class="w-12 h-12 rounded-2xl {{ $isImage ? 'bg-emerald-50 text-emerald-600' : 'bg-indigo-50 text-indigo-600' }} flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                                            @if($isImage)
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                                            @else
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                            @endif
                                        </div>
                                        <div class="min-w-0 flex-1 pr-6">
                                            @php
                                                $prettyName = $this->availableTypes[$doc->jenis_dokumen] ?? $doc->jenis_dokumen;
                                            @endphp
                                            <h4 class="text-sm font-black text-slate-900 group-hover:text-indigo-600 transition-colors truncate">{{ $prettyName }}</h4>
                                            <div class="flex items-center gap-2 mt-1">
                                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $doc->created_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}</p>
                                                <span class="text-[10px] text-slate-300">•</span>
                                                <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">{{ $this->getFileSize($doc->file_path) }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    @if($isImage)
                                        <div class="relative w-full aspect-video rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 mb-4 group/thumb cursor-pointer" @click="previewUrl = '{{ $fileUrl }}'; previewType = 'image'; showPreview = true">
                                            <img src="{{ $fileUrl }}" class="w-full h-full object-cover transition-transform duration-500 group-hover/thumb:scale-110">
                                            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover/thumb:opacity-100 transition-opacity flex items-center justify-center">
                                                <div class="w-10 h-10 rounded-full bg-white/30 backdrop-blur-md flex items-center justify-center text-white">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="mt-auto flex items-center gap-2 pt-2">
                                        <button type="button" 
                                                @click.prevent="previewUrl = '{{ $fileUrl }}'; previewType = '{{ $extension === 'pdf' ? 'pdf' : 'image' }}'; showPreview = true"
                                                class="flex-1 px-4 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-black text-[10px] rounded-xl uppercase tracking-widest transition-all text-center shadow-lg shadow-indigo-100">
                                            Buka Berkas
                                        </button>
                                        
                                        <a href="{{ $fileUrl }}" target="_blank" class="px-4 py-3 bg-white hover:bg-slate-50 text-slate-700 font-black text-[10px] rounded-xl uppercase tracking-widest transition-all text-center border border-slate-200 flex items-center justify-center gap-2 shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231a1.125 1.125 0 01-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.56 0V4.697c0-1.064-.781-1.97-1.837-2.113a48.553 48.553 0 00-7.36 0c-1.055.144-1.836 1.05-1.836 2.113V7.21m10.56 0c-1.752-.106-3.503-.16-5.28-.16-1.777 0-3.528.054-5.28.16"/></svg>
                                            <span>Cetak</span>
                                        </a>

                                        <!-- Replace Button -->
                                        <div x-data="{ isLoading: false }">
                                            <input type="file" 
                                                   x-ref="replaceInput_{{ $doc->id }}" 
                                                   class="hidden" 
                                                   @change="isLoading = true; $wire.set('replacingId', {{ $doc->id }}); $wire.upload('replacementFile', $event.target.files[0], () => { isLoading = false; }, () => { isLoading = false; })">
                                            
                                            <button type="button" 
                                                    @click="$refs.replaceInput_{{ $doc->id }}.click()"
                                                    :disabled="isLoading"
                                                    class="px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-black text-[10px] rounded-xl uppercase tracking-widest transition-all text-center border border-slate-200 flex items-center justify-center gap-2">
                                                <svg x-show="!isLoading" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                                                <div x-show="isLoading" class="w-3.5 h-3.5 border-2 border-slate-400 border-t-transparent rounded-full animate-spin"></div>
                                                <span>Ganti</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full py-20 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center text-center px-6">
                                    <div class="w-20 h-20 bg-white rounded-3xl shadow-lg flex items-center justify-center text-slate-200 mb-6">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    </div>
                                    <h4 class="text-lg font-black text-slate-900 mb-2">Belum Ada Berkas</h4>
                                    <p class="text-sm font-bold text-slate-500 max-w-xs">Peserta ini belum mengunggah dokumen apapun. Silakan unggah berkas menggunakan formulir di sebelah kiri.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div x-show="showPreview" 
         class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/90 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         @keydown.escape.window="showPreview = false"
         x-cloak>
        <div class="bg-white rounded-[2rem] shadow-2xl overflow-hidden flex flex-col relative" 
             style="width: 95vw; height: 95vh;"
             @click.away="showPreview = false">
            <!-- Modal Header -->
            <div class="p-4 sm:p-6 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">Pratinjau Dokumen</h3>
                        <p class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-widest">Gunakan scroll untuk melihat seluruh isi dokumen</p>
                    </div>
                </div>
                <button @click="showPreview = false" class="p-2 sm:p-3 bg-slate-100 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-2xl transition-all group">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="flex-1 overflow-hidden bg-slate-100 flex items-center justify-center p-2 sm:p-4">
                <template x-if="previewType === 'image'">
                    <div class="w-full h-full overflow-auto flex items-center justify-center">
                        <img :src="previewUrl" class="max-w-full max-h-full object-contain rounded-xl shadow-lg border border-slate-200">
                    </div>
                </template>
                <template x-if="previewType === 'pdf'">
                    <iframe :src="previewUrl" class="w-full h-full rounded-xl border border-slate-300 bg-white" frameborder="0"></iframe>
                </template>
            </div>

            <!-- Modal Footer -->
            <div class="p-4 sm:p-6 border-t border-slate-100 bg-white flex justify-end shrink-0">
                <button @click="showPreview = false" class="px-8 py-3 bg-slate-900 text-white font-black text-xs rounded-xl uppercase tracking-widest hover:bg-slate-800 transition-all">Tutup</button>
            </div>
        </div>
    </div>
    @endif
</div>
