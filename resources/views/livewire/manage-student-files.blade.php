<div>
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
                <!-- Left: Upload Form -->
                <div class="lg:col-span-1">
                    <div class="bg-slate-50 rounded-3xl border-2 border-slate-100 p-8 sticky top-8">
                        <h3 class="text-lg font-black text-slate-900 mb-6 flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            </span>
                            Unggah Berkas Baru
                        </h3>

                        <form wire:submit.prevent="uploadFile" class="space-y-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Jenis Dokumen</label>
                                <input type="text" wire:model="jenisDokumen" class="w-full px-5 py-4 bg-white border-2 border-slate-200 rounded-2xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all placeholder:text-slate-300" placeholder="Misal: Ijazah, Kartu Keluarga, dll">
                                @error('jenisDokumen') <p class="text-xs font-bold text-rose-500 mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Pilih File (Max 2MB)</label>
                                <div class="relative group">
                                    <input type="file" wire:model="newFile" class="hidden" id="file-upload">
                                    <label for="file-upload" class="w-full px-5 py-8 bg-white border-2 border-dashed border-slate-300 rounded-2xl flex flex-col items-center justify-center cursor-pointer group-hover:border-blue-400 group-hover:bg-blue-50 transition-all">
                                        @if($newFile)
                                            <svg class="w-10 h-10 text-emerald-500 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="text-xs font-black text-emerald-700 text-center">{{ $newFile->getClientOriginalName() }}</span>
                                        @else
                                            <svg class="w-10 h-10 text-slate-300 mb-2 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z"/></svg>
                                            <span class="text-xs font-bold text-slate-400 group-hover:text-blue-600 transition-colors">Klik untuk pilih file</span>
                                        @endif
                                    </label>
                                </div>
                                <div wire:loading wire:target="newFile" class="text-xs text-blue-600 font-black mt-2 text-center animate-pulse">Sedang Memproses File...</div>
                                @error('newFile') <p class="text-xs font-bold text-rose-500 mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs rounded-2xl uppercase tracking-widest shadow-xl shadow-indigo-100 transition-all transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                                Unggah Sekarang
                            </button>
                        </form>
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
                                <div class="bg-white rounded-3xl border-2 border-slate-100 p-6 shadow-sm hover:shadow-xl hover:border-blue-100 transition-all group relative overflow-hidden">
                                    <div class="absolute top-0 right-0 p-4 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button wire:click="deleteFile({{ $doc->id }})" wire:confirm="Apakah Anda yakin ingin menghapus berkas ini?" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-600 hover:text-white transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>

                                    <div class="flex items-start gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                        </div>
                                        <div class="min-w-0 flex-1 pr-6">
                                            <h4 class="text-sm font-black text-slate-900 group-hover:text-indigo-600 transition-colors truncate">{{ $doc->jenis_dokumen }}</h4>
                                            <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-widest">{{ $doc->created_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}</p>
                                        </div>
                                    </div>

                                    <div class="mt-6 flex items-center gap-3">
                                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="flex-1 px-4 py-3 bg-slate-50 hover:bg-indigo-50 text-indigo-600 font-black text-[10px] rounded-xl uppercase tracking-widest transition-all text-center border border-slate-100 hover:border-indigo-200">
                                            Buka Berkas
                                        </a>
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
</div>
