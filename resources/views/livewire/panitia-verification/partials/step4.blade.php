<div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-6 flex items-start justify-between">
        <div>
            <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Orang Tua / Wali</h3>
            <p class="text-slate-500 font-medium mt-1">Periksa dan edit data orang tua peserta.</p>
        </div>
        @if(!$isEditing)
            <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl border border-slate-200">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Mode Lihat
            </span>
        @endif
    </div>

    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Orang Tua / Wali</h3>
        <p class="text-slate-500 font-medium mt-1">Lengkapi data Ayah, Ibu, dan Wali (jika ada).</p>
    </div>

    <div class="space-y-12">
        {{-- Ayah --}}
        <section class="space-y-6">
            <h4 class="text-sm font-black text-blue-600 uppercase tracking-[0.2em] flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">1</span>
                Data Ayah Kandung
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Ayah <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="parentForm.nama_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.nama_ayah') border-red-500 bg-red-50 @enderror" @disabled(!$isEditing)>
                    @error('parentForm.nama_ayah') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">NIK Ayah</label>
                    <input type="text" wire:model="parentForm.nik_ayah" maxlength="16" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Tahun Lahir</label>
                    <input type="number" wire:model="parentForm.tahun_lahir_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pendidikan</label>
                    <select wire:model="parentForm.pendidikan_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.pendidikan_ayah') border-red-500 bg-red-50 @enderror" @disabled(!$isEditing)>
                        <option value="">Pilih</option>
                        @foreach(get_pendidikan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pekerjaan</label>
                    <select wire:model="parentForm.pekerjaan_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.pekerjaan_ayah') border-red-500 bg-red-50 @enderror" @disabled(!$isEditing)>
                        <option value="">Pilih</option>
                        @foreach(get_pekerjaan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan</label>
                    <select wire:model="parentForm.penghasilan_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.penghasilan_ayah') border-red-500 bg-red-50 @enderror" @disabled(!$isEditing)>
                        <option value="">Pilih</option>
                        @foreach(get_penghasilan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                    </select>
                </div>
            </div>
        </section>

        {{-- Ibu --}}
        <section class="space-y-6 pt-8 border-t border-slate-100">
            <h4 class="text-sm font-black text-rose-600 uppercase tracking-[0.2em] flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center">2</span>
                Data Ibu Kandung
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Ibu <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="parentForm.nama_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.nama_ibu') border-red-500 bg-red-50 @enderror" @disabled(!$isEditing)>
                    @error('parentForm.nama_ibu') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">NIK Ibu</label>
                    <input type="text" wire:model="parentForm.nik_ibu" maxlength="16" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Tahun Lahir</label>
                    <input type="number" wire:model="parentForm.tahun_lahir_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pendidikan</label>
                    <select wire:model="parentForm.pendidikan_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.pendidikan_ibu') border-red-500 bg-red-50 @enderror" @disabled(!$isEditing)>
                        <option value="">Pilih</option>
                        @foreach(get_pendidikan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pekerjaan</label>
                    <select wire:model="parentForm.pekerjaan_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.pekerjaan_ibu') border-red-500 bg-red-50 @enderror" @disabled(!$isEditing)>
                        <option value="">Pilih</option>
                        @foreach(get_pekerjaan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan</label>
                    <select wire:model="parentForm.penghasilan_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.penghasilan_ibu') border-red-500 bg-red-50 @enderror" @disabled(!$isEditing)>
                        <option value="">Pilih</option>
                        @foreach(get_penghasilan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                    </select>
                </div>
            </div>
        </section>

        {{-- Wali --}}
        <section class="space-y-6 pt-8 border-t border-slate-100">
            <div class="flex items-center justify-between">
                <h4 class="text-sm font-black text-slate-600 uppercase tracking-[0.2em] flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center">3</span>
                    Data Wali (Opsional)
                </h4>
                <div class="flex items-center gap-2">
                    <button type="button" wire:click="copyParentToWali('ayah')" class="text-[10px] font-black text-blue-600 bg-blue-50 px-3 py-1.5 rounded-lg hover:bg-blue-100 transition-all uppercase tracking-wider">Sama dengan Ayah</button>
                    <button type="button" wire:click="copyParentToWali('ibu')" class="text-[10px] font-black text-rose-600 bg-rose-50 px-3 py-1.5 rounded-lg hover:bg-rose-100 transition-all uppercase tracking-wider">Sama dengan Ibu</button>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Wali</label>
                    <input type="text" wire:model="parentForm.nama_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">NIK Wali</label>
                    <input type="text" wire:model="parentForm.nik_wali" maxlength="16" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Tahun Lahir</label>
                    <input type="number" wire:model="parentForm.tahun_lahir_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pendidikan</label>
                    <select wire:model="parentForm.pendidikan_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                        <option value="">Pilih</option>
                        @foreach(get_pendidikan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pekerjaan</label>
                    <select wire:model="parentForm.pekerjaan_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                        <option value="">Pilih</option>
                        @foreach(get_pekerjaan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan</label>
                    <select wire:model="parentForm.penghasilan_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                        <option value="">Pilih</option>
                        @foreach(get_penghasilan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                    </select>
                </div>
            </div>
        </section>
    </div>
</div>
