<div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-6 flex items-start justify-between">
        <div>
            <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Berkas & Kesejahteraan</h3>
            <p class="text-slate-500 font-medium mt-1">Periksa dan edit berkas dokumen peserta.</p>
        </div>
        @if(!$isEditing)
            <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl border border-slate-200">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Mode Lihat
            </span>
        @endif
    </div>

    <div class="mb-8 text-center sm:text-left">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Unggah Berkas & Bantuan</h3>
        <p class="text-slate-500 font-medium mt-1">Unggah dokumen pendukung dan data bantuan sosial.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Dokumen -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-2 border-slate-300 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="text-sm font-extrabold text-slate-900 uppercase tracking-widest">Berkas Dokumen Pendukung</h4>
                    <button type="button" wire:click="addLainnya" class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-black hover:bg-blue-600 hover:text-white transition-all uppercase tracking-wider">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                        Tambah Berkas Lain
                    </button>
                </div>

                <div class="space-y-4">
                    @foreach($docForm->documents_data as $index => $doc)
                        <div class="p-5 bg-slate-50 rounded-2xl border-2 border-slate-100 flex flex-col sm:flex-row items-start sm:items-center gap-6 relative animate-in slide-in-from-right-4 duration-300">
                            <div class="w-full sm:w-1/3">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Jenis Dokumen</p>
                                <div class="text-sm font-black text-slate-700">
                                    @php
                                        $label = match($doc['jenis_dokumen']) {
                                            'KK' => 'Kartu Keluarga (KK)',
                                            'Akta' => 'Akta Kelahiran',
                                            'Ijazah' => 'Ijazah / SKL',
                                            'KIP' => 'Kartu PIP/KIP',
                                            'Pas Foto' => 'Pas Foto 3x4',
                                            default => $doc['jenis_dokumen']
                                        };
                                        $isImageOnly = $doc['jenis_dokumen'] === 'Pas Foto';
                                    @endphp
                                    {{ $label }}
                                    @if(in_array($doc['jenis_dokumen'], ['KK', 'Akta', 'Ijazah', 'Pas Foto']))
                                        <span class="ml-1.5 px-1.5 py-0.5 bg-slate-100 text-slate-400 text-[9px] font-black rounded uppercase tracking-wider">Opsional</span>
                                    @endif
                                    @if($isImageOnly)
                                        <div class="mt-1 text-[9px] font-bold text-amber-600">📷 Format: JPG/PNG saja</div>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-1 w-full">
                                {{-- Existing file from DB --}}
                                @if(!empty($doc['file_path']) && !$uploadedFiles[$index])
                                    @php
                                        $fileUrl  = \Illuminate\Support\Facades\Storage::url($doc['file_path']);
                                        $ext      = strtolower(pathinfo($doc['file_path'], PATHINFO_EXTENSION));
                                        $isImg    = in_array($ext, ['jpg','jpeg','png','webp']);
                                        $alpType  = $isImg ? 'image' : 'pdf';
                                        $docId    = $doc['doc_id'] ?? null;
                                    @endphp
                                    <div class="flex items-center justify-between gap-3 p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
                                        <div class="flex items-center gap-2 overflow-hidden flex-1 cursor-pointer"
                                             @click="showPreview=true; previewUrl='{{ $fileUrl }}'; previewType='{{ $alpType }}'">
                                            @if($isImg)
                                                <div class="w-10 h-10 rounded-lg overflow-hidden border border-emerald-100 bg-white flex-shrink-0">
                                                    <img src="{{ $fileUrl }}" class="w-full h-full object-cover">
                                                </div>
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center text-blue-500 flex-shrink-0">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                                </div>
                                            @endif
                                            <div class="overflow-hidden">
                                                <p class="text-xs font-black text-slate-800 truncate max-w-[140px]">{{ basename($doc['file_path']) }}</p>
                                                <span class="text-[9px] font-black text-emerald-600 uppercase tracking-wider">Tersimpan</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1 flex-shrink-0">
                                            <button type="button"
                                                @click="showPreview=true; previewUrl='{{ $fileUrl }}'; previewType='{{ $alpType }}'"
                                                class="p-1.5 bg-blue-50 hover:bg-blue-600 text-blue-500 hover:text-white rounded-lg transition-all" title="Lihat">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            </button>
                                            @if($isEditing && $docId)
                                            <button type="button" wire:click="deleteStudentDoc({{ $docId }})"
                                                wire:confirm="Hapus berkas ini?"
                                                class="p-1.5 bg-rose-50 hover:bg-rose-600 text-rose-500 hover:text-white rounded-lg transition-all" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                            </button>
                                            {{-- Ganti --}}
                                            <div x-data="{showR:false}" class="relative">
                                                <button type="button" @click="showR=!showR"
                                                    class="p-1.5 bg-amber-50 hover:bg-amber-500 text-amber-500 hover:text-white rounded-lg transition-all" title="Ganti">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                                                </button>
                                                <div x-show="showR" x-cloak @click.away="showR=false"
                                                    class="absolute right-0 top-full mt-2 w-56 bg-white border-2 border-amber-100 rounded-2xl shadow-xl p-3 z-50 space-y-2">
                                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Ganti dengan file baru</p>
                                                    <input type="file" wire:model="replaceFile" accept=".jpg,.jpeg,.png,.pdf"
                                                        class="w-full text-[10px] text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[9px] file:font-black file:bg-amber-100 file:text-amber-700 hover:file:bg-amber-600 hover:file:text-white transition-all cursor-pointer">
                                                    <div wire:loading wire:target="replaceFile" class="text-[9px] font-bold text-blue-500">Mengunggah...</div>
                                                    @if($replaceFile)
                                                    <button type="button" wire:click="replaceStudentDoc({{ $docId }})" @click="showR=false"
                                                        class="w-full py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-[9px] font-black uppercase transition-all">
                                                        Simpan Pengganti
                                                    </button>
                                                    @endif
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                @elseif(isset($uploadedFiles[$index]) && $uploadedFiles[$index])
                                    <div class="p-3 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center justify-between animate-in fade-in duration-300">
                                        <div class="flex items-center gap-2 overflow-hidden">
                                            @if(in_array(strtolower($uploadedFiles[$index]->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp']))
                                                <div class="w-8 h-8 rounded border border-emerald-100 bg-white overflow-hidden flex-shrink-0">
                                                    <img src="{{ $uploadedFiles[$index]->temporaryUrl() }}" class="w-full h-full object-cover">
                                                </div>
                                            @else
                                                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                            @endif
                                            <span class="text-xs font-bold text-slate-700 truncate max-w-[150px] sm:max-w-[200px]">{{ $uploadedFiles[$index]->getClientOriginalName() }}</span>
                                        </div>
                                        <button type="button" wire:click="removeFile('uploadedFiles', {{ $index }})" class="text-[10px] font-black text-rose-600 hover:text-rose-800 uppercase tracking-wider">Hapus</button>
                                    </div>
                                @else
                                    <input type="file"
                                        wire:model="uploadedFiles.{{ $index }}"
                                        id="upload_doc_{{ $index }}"
                                        accept="{{ $isImageOnly ? '.jpg,.jpeg,.png,.webp' : '.jpg,.jpeg,.png,.pdf' }}"
                                        class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-600 hover:file:text-white transition-all cursor-pointer" @disabled(!$isEditing)>
                                @endif
                                <div wire:loading wire:target="uploadedFiles.{{ $index }}" class="mt-1 text-[10px] font-bold text-blue-500 flex items-center gap-1">
                                    <svg class="animate-spin w-3 h-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                    Mengunggah...
                                </div>
                            </div>

                            @if(!in_array($doc['jenis_dokumen'], ['KK', 'Akta', 'Ijazah', 'KIP', 'Rapor', 'Hasil TKA', 'Pas Foto']))
                                <button type="button" wire:click="removeDocument({{ $index }})" class="sm:static absolute top-4 right-4 text-rose-400 hover:text-rose-600 p-2 rounded-xl transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            @endif
                        </div>
                    @endforeach


                    @if(empty($docForm->documents_data))
                        <div class="py-12 text-center border-2 border-dashed border-slate-200 rounded-2xl text-slate-400 text-sm font-bold">Belum ada berkas dokumen.</div>
                    @endif

                    {{-- Keterangan & Error --}}
                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-[10px] font-bold text-slate-400">Pengunggahan berkas oleh Panitia bersifat <strong class="text-slate-600">Opsional</strong>. Format: JPG, PNG, atau PDF, maksimal 2MB per file.</p>
                    </div>
                    @error('docForm.documents_data')
                        <div class="mt-3 p-4 bg-rose-50 border-2 border-rose-200 rounded-xl flex items-center gap-3">
                            <svg class="w-5 h-5 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <p class="text-xs font-bold text-rose-600">{{ $message }}</p>
                        </div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Bantuan -->
        <div class="space-y-6">
            <div class="bg-slate-900 rounded-2xl p-6 text-white">
                <h4 class="text-xs font-extrabold text-blue-400 uppercase tracking-widest mb-6">Status Bantuan</h4>
                <div class="flex gap-2 p-1 bg-white/10 rounded-xl mb-6">
                    <button type="button" wire:click="toggleKip(true)" class="flex-1 py-2 rounded-lg text-xs font-black transition-all {{ $docForm->punya_kip ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white' }}">PUNYA KIP</button>
                    <button type="button" wire:click="toggleKip(false)" class="flex-1 py-2 rounded-lg text-xs font-black transition-all {{ !$docForm->punya_kip ? 'bg-rose-600 text-white' : 'text-slate-400 hover:text-white' }}">TIDAK</button>
                </div>

                @if($docForm->punya_kip)
                    <div class="space-y-4 animate-in slide-in-from-top-4 duration-300">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase">Nomor KIP</label>
                            <input type="text" wire:model="docForm.nomor_kip" class="w-full bg-white/5 border-white/10 rounded-xl px-4 py-3 text-sm font-bold focus:ring-blue-500 focus:border-blue-500" @disabled(!$isEditing)>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase">Status</label>
                            <select wire:model="docForm.penerima_kip" class="w-full bg-white/5 border-white/10 rounded-xl px-4 py-3 text-sm font-bold focus:ring-blue-500 focus:border-blue-500" @disabled(!$isEditing)>
                                <option value="1">Tetap Menerima</option>
                                <option value="0">Menolak</option>
                            </select>
                        </div>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-2 border-slate-300 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="text-sm font-extrabold text-slate-900 uppercase tracking-widest">Kartu Lain</h4>
                    <button type="button" wire:click="addWelfare" class="p-2 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-900 hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                    </button>
                </div>
                <div class="space-y-3">
                    @foreach($docForm->welfares_data as $index => $welfare)
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 space-y-3 relative group">
                            <button type="button" wire:click="removeWelfare({{ $index }})" class="absolute top-2 right-2 text-slate-300 hover:text-rose-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <select wire:model="docForm.welfares_data.{{ $index }}.jenis" class="w-full bg-transparent border-none p-0 text-sm font-extrabold text-slate-800 focus:ring-0" @disabled(!$isEditing)>
                                <option value="01) PKH">PKH</option>
                                <option value="02) PIP">PIP/KIP</option>
                            </select>
                            <input type="text" wire:model="docForm.welfares_data.{{ $index }}.nomor_kartu" class="w-full bg-white border-2 border-slate-300 rounded-lg px-3 py-2 text-xs font-bold" placeholder="Nomor Kartu" @disabled(!$isEditing)>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
