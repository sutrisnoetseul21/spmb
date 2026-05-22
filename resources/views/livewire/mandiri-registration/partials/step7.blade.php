<!-- step7 -->
<div wire:key="step-7" class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-8 text-center sm:text-left">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Unggah Berkas & Bantuan</h3>
        <p class="text-slate-500 font-medium mt-1">Unggah dokumen pendukung dan data bantuan sosial.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Dokumen -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border-2 border-slate-300 p-6 hidden">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="text-sm font-extrabold text-slate-900 uppercase tracking-widest">Berkas Dokumen Pendukung</h4>
                    @if(count($docForm->documents_data) < 10)
                        <button type="button" wire:click="addLainnya" class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-black hover:bg-blue-600 hover:text-white transition-all uppercase tracking-wider">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                            Tambah Berkas Lain
                        </button>
                    @endif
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
                                        $isWajib = in_array($doc['jenis_dokumen'], ['KK', 'Akta', 'Ijazah']);
                                        $isImageOnly = $doc['jenis_dokumen'] === 'Pas Foto';
                                    @endphp
                                    {{ $label }}
                                    @if($isWajib)
                                        <span class="text-rose-500 ml-0.5">*</span>
                                    @elseif($isImageOnly)
                                        <span class="ml-1.5 px-1.5 py-0.5 bg-slate-100 text-slate-400 text-[9px] font-black rounded uppercase tracking-wider">Opsional</span>
                                        <div class="mt-1 text-[9px] font-bold text-amber-600 flex items-center gap-1">
                                            <svg class="w-3 h-3 inline-block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"></path><path d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"></path></svg>
                                            Format: JPG/PNG saja
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-1 w-full">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 sm:hidden">Pilih File</p>
                                @if(isset($uploadedFiles[$index]) && $uploadedFiles[$index])
                                    <div class="p-3 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center justify-between animate-in fade-in duration-300">
                                        <div class="flex items-center gap-2 overflow-hidden">
                                            @if(in_array(strtolower($uploadedFiles[$index]->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp']))
                                                <div class="w-8 h-8 rounded border border-emerald-100 bg-white overflow-hidden flex-shrink-0">
                                                    <img src="{{ $uploadedFiles[$index]->temporaryUrl() }}" class="w-full h-full object-cover">
                                                </div>
                                            @else
                                                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                            @endif
                                            <span class="text-xs font-bold text-slate-700 truncate max-w-[150px] sm:max-w-[200px]" title="{{ $uploadedFiles[$index]->getClientOriginalName() }}">
                                                {{ $uploadedFiles[$index]->getClientOriginalName() }}
                                            </span>
                                        </div>
                                        <button type="button" wire:click="removeFile('uploadedFiles', {{ $index }})" class="text-[10px] font-black text-rose-600 hover:text-rose-800 uppercase tracking-wider">
                                            Hapus
                                        </button>
                                    </div>
                                @else
                                    <x-client-uploader 
                                        model="uploadedFiles.{{ $index }}" 
                                        id="upload_doc_{{ $index }}"
                                        maxSizeMb="7" 
                                        accept="{{ $isImageOnly ? '.jpg,.jpeg,.png,.webp' : '.jpg,.jpeg,.png,.pdf' }}" />
                                @endif
                            </div>
                            
                            @if(!in_array($doc['jenis_dokumen'], ['KK', 'Akta', 'Ijazah', 'KIP', 'Rapor', 'Hasil TKA', 'Pas Foto']))
                                <button type="button" wire:click="removeDocument({{ $index }})" class="sm:static absolute top-4 right-4 text-rose-400 hover:text-rose-600 p-2 rounded-xl transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            @endif
                        </div>
                    @endforeach

                    @if(empty($docForm->documents_data))
                        <div class="py-12 text-center border-2 border-dashed border-slate-200 rounded-2xl text-slate-400 text-sm font-bold">Belum ada berkas yang wajib diunggah</div>
                    @endif

                    {{-- Keterangan & Error --}}
                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center gap-2">
                        <span class="text-rose-500 font-black text-sm">*</span>
                        <p class="text-[10px] font-bold text-slate-400">Berkas bertanda <strong class="text-rose-500">*</strong> wajib diunggah. Format: JPG, PNG, atau PDF, maksimal 2MB per file.</p>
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
                            <input type="text" wire:model="docForm.nomor_kip" class="w-full bg-slate-800 border-2 border-slate-700 rounded-xl px-4 py-3 text-sm font-bold focus:ring-blue-500 focus:border-blue-500 text-white">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase">Status</label>
                            <select wire:model="docForm.penerima_kip" class="w-full bg-slate-800 border-2 border-slate-700 rounded-xl px-4 py-3 text-sm font-bold focus:ring-blue-500 focus:border-blue-500 text-white">
                                <option value="1">Tetap Menerima</option>
                                <option value="0">Menolak</option>
                            </select>
                        </div>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl border-2 border-slate-300 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="text-sm font-extrabold text-slate-900 uppercase tracking-widest">Kartu Lain</h4>
                    @if(count($docForm->welfares_data) < 5)
                        <button type="button" wire:click="addWelfare" class="p-2 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-900 hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                        </button>
                    @endif
                </div>
                <div class="space-y-3">
                    @forelse($docForm->welfares_data as $index => $welfare)
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 space-y-3 relative group">
                            <button type="button" wire:click="removeWelfare({{ $index }})" class="absolute top-2 right-2 text-slate-300 hover:text-rose-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <select wire:model="docForm.welfares_data.{{ $index }}.jenis" class="w-full bg-transparent border-none p-0 text-sm font-extrabold text-slate-800 focus:ring-0">
                                <option value="PKH">PKH</option>
                                <option value="PIP">PIP/KIP</option>
                            </select>
                            <input type="text" wire:model="docForm.welfares_data.{{ $index }}.nomor_kartu" class="w-full bg-white border-2 border-slate-300 rounded-lg px-3 py-2 text-xs font-bold" placeholder="Nomor Kartu">
                        </div>
                    @empty
                        <div class="py-6 text-center border-2 border-dashed border-slate-200 rounded-xl text-slate-400 text-xs font-bold">Belum ada kartu lain yang ditambahkan</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
