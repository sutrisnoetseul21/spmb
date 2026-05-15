<div class="p-8 space-y-8" wire:key="tab-informasi">
    <!-- Row 1: Basic Identity -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-3 flex items-center justify-between border-b border-slate-100 pb-2">
            <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                Identitas Sekolah & Tahun Pelajaran
            </h4>
        </div>
        
        <!-- Academic Year Section -->
        <div class="md:col-span-3 p-6 bg-amber-50/50 border-2 border-amber-100 rounded-3xl grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">
            <div>
                <label class="block text-[10px] font-black text-amber-600 uppercase tracking-widest mb-1.5 ml-1">Nama Tahun Pelajaran</label>
                <input type="text" wire:model="ay_nama" placeholder="Contoh: 2026/2027" class="w-full px-4 py-3 bg-white border-2 border-amber-200 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 rounded-2xl font-bold text-sm transition-all text-amber-900">
            </div>
            <div>
                <label class="block text-[10px] font-black text-amber-600 uppercase tracking-widest mb-1.5 ml-1">Tahun Mulai</label>
                <input type="number" wire:model="ay_tahun_mulai" placeholder="2026" class="w-full px-4 py-3 bg-white border-2 border-amber-200 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 rounded-2xl font-bold text-sm transition-all text-amber-900">
            </div>
            <div>
                <label class="block text-[10px] font-black text-amber-600 uppercase tracking-widest mb-1.5 ml-1">Tahun Selesai</label>
                <input type="number" wire:model="ay_tahun_selesai" placeholder="2027" class="w-full px-4 py-3 bg-white border-2 border-amber-200 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 rounded-2xl font-bold text-sm transition-all text-amber-900">
            </div>
        </div>

        <div class="md:col-span-2">
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Nama Sekolah Resmi</label>
            <input type="text" wire:model="nama_sekolah" {{ !auth()->user()->hasRole('superadmin') ? 'disabled' : '' }} class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all {{ !auth()->user()->hasRole('superadmin') ? 'opacity-60 cursor-not-allowed bg-slate-100' : '' }}">
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">NPSN</label>
            <input type="text" wire:model="npsn" {{ !auth()->user()->hasRole('superadmin') ? 'disabled' : '' }} class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all {{ !auth()->user()->hasRole('superadmin') ? 'opacity-60 cursor-not-allowed bg-slate-100' : '' }}">
        </div>
        <div class="md:col-span-2">
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Kepala Sekolah</label>
            <input type="text" wire:model="kepala_sekolah" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">NIP Kepala Sekolah</label>
            <input type="text" wire:model="nip_ks" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all" placeholder="NIP Kepala Sekolah">
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Total Daya Tampung (DT)</label>
            <input type="number" wire:model="daya_tampung" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Nama Ketua Panitia SPMB</label>
            <input type="text" wire:model="nama_ketua_panitia" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all" placeholder="Nama Ketua Panitia">
            <p class="text-[9px] text-slate-400 mt-1 ml-1">Digunakan di cetakan Laporan Harian & Bukti Pengukuran Jarak</p>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">NIP Ketua Panitia</label>
            <input type="text" wire:model="nip_ketua_panitia" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all" placeholder="NIP Ketua Panitia">
        </div>
    </div>

    <!-- Row 2: Location Detail -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="md:col-span-4">
            <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                Lokasi & Alamat
            </h4>
        </div>
        <div class="md:col-span-4">
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Alamat Jalan / Dusun</label>
            <textarea wire:model="alamat" rows="2" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all"></textarea>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Desa/Kelurahan</label>
            <input type="text" wire:model="kelurahan" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Kecamatan</label>
            <input type="text" wire:model="kecamatan" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Kabupaten/Kota</label>
            <input type="text" wire:model="kabupaten_kota" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Provinsi</label>
            <input type="text" wire:model="provinsi" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Kode Pos</label>
            <input type="text" wire:model="kode_pos" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all" placeholder="Contoh: 53263">
        </div>
    </div>

    <!-- Row 3: Contact & Branding -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-3">
            <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                Kontak & Branding
            </h4>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Telepon/WA</label>
            <input type="text" wire:model="telepon" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Email Sekolah</label>
            <input type="email" wire:model="email" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Website</label>
            <input type="text" wire:model="website" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Logo Kiri -->
        <div class="p-6 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="relative group">
                    <div class="w-24 h-24 bg-white rounded-2xl border-2 border-slate-200 flex items-center justify-center overflow-hidden shadow-inner">
                        @if ($logo)
                            <img src="{{ $logo->temporaryUrl() }}" class="w-full h-full object-contain p-2">
                        @elseif ($currentLogo)
                            <img src="{{ asset('storage/' . $currentLogo) }}" class="w-full h-full object-contain p-2">
                        @else
                            <div class="text-center p-4">
                                <svg class="w-10 h-10 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-[8px] font-black text-slate-400 uppercase block mt-2">No Logo</span>
                            </div>
                        @endif
                    </div>
                    <div wire:loading wire:target="logo" class="absolute inset-0 bg-white/80 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <div class="w-6 h-6 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                    </div>
                </div>
                
                <div class="flex-1 text-center md:text-left">
                    <h5 class="text-sm font-black text-slate-900 mb-1">Logo Sekolah (Kiri)</h5>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Format PNG/JPG, Maks 2MB.</p>
                    
                    <label class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border-2 border-slate-300 hover:border-blue-500 hover:text-blue-600 rounded-xl font-black text-[10px] uppercase tracking-widest cursor-pointer transition-all active:scale-95 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                        Pilih Logo
                        <input type="file" wire:model="logo" class="hidden">
                    </label>
                    @error('logo') <span class="block mt-2 text-[10px] font-bold text-rose-500 uppercase tracking-wider">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Logo Kanan -->
        <div class="p-6 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="relative group">
                    <div class="w-24 h-24 bg-white rounded-2xl border-2 border-slate-200 flex items-center justify-center overflow-hidden shadow-inner">
                        @if ($logo_kanan)
                            <img src="{{ $logo_kanan->temporaryUrl() }}" class="w-full h-full object-contain p-2">
                        @elseif ($currentLogoKanan)
                            <img src="{{ asset('storage/' . $currentLogoKanan) }}" class="w-full h-full object-contain p-2">
                        @else
                            <div class="text-center p-4">
                                <svg class="w-10 h-10 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-[8px] font-black text-slate-400 uppercase block mt-2">No Logo</span>
                            </div>
                        @endif
                    </div>
                    <div wire:loading wire:target="logo_kanan" class="absolute inset-0 bg-white/80 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <div class="w-6 h-6 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                    </div>
                </div>
                
                <div class="flex-1 text-center md:text-left">
                    <h5 class="text-sm font-black text-slate-900 mb-1">Logo Sekolah (Kanan)</h5>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Format PNG/JPG, Maks 2MB.</p>
                    
                    <label class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border-2 border-slate-300 hover:border-blue-500 hover:text-blue-600 rounded-xl font-black text-[10px] uppercase tracking-widest cursor-pointer transition-all active:scale-95 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                        Pilih Logo
                        <input type="file" wire:model="logo_kanan" class="hidden">
                    </label>
                    @error('logo_kanan') <span class="block mt-2 text-[10px] font-bold text-rose-500 uppercase tracking-wider">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>
    </div>
    
    <div class="flex justify-end pt-4">
        <button wire:click="saveSchoolInfo" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-blue-200 active:scale-95 transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
            Simpan Perubahan Profil
        </button>
    </div>
</div>
