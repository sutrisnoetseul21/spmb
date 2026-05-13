<div class="relative min-h-[600px]">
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
                    Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Pengaturan SPMB</span>. 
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
<div class="space-y-6">
    <!-- Tab Navigation -->
    <div class="bg-white p-2 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 flex flex-wrap gap-2 sticky top-20 z-40 backdrop-blur-md bg-white/90">
        @php
            $tabs = [
                ['id' => 'informasi', 'label' => 'Profil Sekolah', 'icon' => '🏫'],
                ['id' => 'sistem', 'label' => 'Penomoran', 'icon' => '🛠️'],
                ['id' => 'jadwal', 'label' => 'Jadwal SPMB', 'icon' => '📅'],
                ['id' => 'jalur', 'label' => 'Jalur & Kuota', 'icon' => '🎯'],
                ['id' => 'seleksi', 'label' => 'Range dan Bobot', 'icon' => '⚙️'],
                ['id' => 'sekolah_asal', 'label' => 'Sekolah Asal', 'icon' => '🏢'],
                ['id' => 'pengumuman', 'label' => 'Pengumuman', 'icon' => '📢'],
                ['id' => 'tab_baru', 'label' => 'Fitur Baru', 'icon' => '🚀'],
            ];
        @endphp
        @foreach($tabs as $tab)
            <button 
                wire:click="setTab('{{ $tab['id'] }}')"
                class="flex-1 min-w-[120px] px-4 py-3 rounded-2xl transition-all flex items-center justify-center gap-2 {{ $activeTab == $tab['id'] ? 'bg-[#0f5bd7] text-white shadow-lg shadow-blue-200' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }}"
            >
                <span class="text-lg">{{ $tab['icon'] }}</span>
                <span class="text-xs font-black uppercase tracking-wider hidden sm:inline">{{ $tab['label'] }}</span>
            </button>
        @endforeach
    </div>

    <!-- Alert Success -->
    @if(session()->has('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <span class="text-xs font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <span class="text-xs font-bold">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Content Sections -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
        
        <!-- Tab 1: Informasi Sekolah -->
        @if($activeTab === 'informasi')
        <div class="p-8 space-y-8" wire:key="tab-informasi">
            <!-- Row 1: Basic Identity -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-3">
                    <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                        <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                        Identitas Sekolah
                    </h4>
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
        @endif

        <!-- Tab 2: Jadwal SPMB -->
        @if($activeTab === 'jadwal')
        <div class="p-8 space-y-8" wire:key="tab-jadwal">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Group 1: Pendaftaran -->
                <div class="p-6 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6">
                    <h4 class="text-xs font-black text-amber-600 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 bg-amber-600 rounded-full"></span>
                        Tahap Pendaftaran (4 Hari)
                    </h4>
                    <div class="grid grid-cols-4 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-1</label>
                            <input type="date" wire:model="tgl_pendaftaran_1" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-amber-500 rounded-2xl font-bold text-xs transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-2</label>
                            <input type="date" wire:model="tgl_pendaftaran_2" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-amber-500 rounded-2xl font-bold text-xs transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-3</label>
                            <input type="date" wire:model="tgl_pendaftaran_3" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-amber-500 rounded-2xl font-bold text-xs transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-4</label>
                            <input type="date" wire:model="tgl_pendaftaran_4" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-amber-500 rounded-2xl font-bold text-xs transition-all">
                        </div>
                    </div>
                </div>

                <!-- Group 1.5: Ukur Jarak -->
                <div class="p-6 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6">
                    <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                        Jadwal Ukur Jarak (2 Hari)
                    </h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-1</label>
                            <input type="date" wire:model="tgl_ukur_jarak_1" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-2</label>
                            <input type="date" wire:model="tgl_ukur_jarak_2" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all">
                        </div>
                    </div>
                </div>

                <!-- Group 2: Analisis & Pengumuman -->
                <div class="p-6 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6">
                    <h4 class="text-xs font-black text-emerald-600 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 bg-emerald-600 rounded-full"></span>
                        Verifikasi & Pengumuman
                    </h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Mulai Analisis</label>
                            <input type="date" wire:model="tgl_analisis_mulai" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-emerald-500 rounded-2xl font-bold text-xs transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Selesai Analisis</label>
                            <input type="date" wire:model="tgl_analisis_selesai" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-emerald-500 rounded-2xl font-bold text-xs transition-all">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Tanggal Pengumuman Lolos</label>
                        <input type="date" wire:model="tgl_pengumuman" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-emerald-500 rounded-2xl font-bold text-sm transition-all">
                    </div>
                </div>

                <!-- Group 3: Daftar Ulang -->
                <div class="p-6 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6">
                    <h4 class="text-xs font-black text-purple-600 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                        Tahap Daftar Ulang (2 Hari)
                    </h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-1</label>
                            <input type="date" wire:model="tgl_daftar_ulang_1" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-purple-500 rounded-2xl font-bold text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-2</label>
                            <input type="date" wire:model="tgl_daftar_ulang_2" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-purple-500 rounded-2xl font-bold text-sm transition-all">
                        </div>
                    </div>
                </div>

                <!-- Group 4: Awal Masuk Sekolah -->
                <div class="p-6 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6">
                    <h4 class="text-xs font-black text-slate-600 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 bg-slate-600 rounded-full"></span>
                        Awal Masuk Sekolah
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Awal Tahun Pelajaran</label>
                            <input type="date" wire:model="tgl_awal_tahun" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-slate-500 rounded-2xl font-bold text-sm transition-all">
                        </div>
                        <div class="flex items-end pb-3">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" wire:model="is_aktif_jadwal" class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-100 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </div>
                                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest group-hover:text-blue-600 transition-colors">Jadwal Aktif</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Keterangan / Catatan</label>
                        <textarea wire:model="keterangan_jadwal" rows="2" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all" placeholder="Catatan tambahan..."></textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-50">
                <button wire:click="saveSchedule" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-blue-200 active:scale-95 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan Jadwal
                </button>
            </div>
        </div>
        @endif

        <!-- Tab 3: Jalur & Kuota -->
        @if($activeTab === 'jalur')
        <div class="p-8 space-y-8" wire:key="tab-jalur">
            <!-- Quota Summary Dashboard -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 bg-blue-600 rounded-3xl text-white shadow-lg shadow-blue-200">
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-80 mb-1">Total Daya Tampung</p>
                    <div class="flex items-end gap-2">
                        <span class="text-3xl font-black">{{ $daya_tampung ?? 0 }}</span>
                        <span class="text-xs font-bold mb-1.5 opacity-80 uppercase">Kursi Total</span>
                    </div>
                </div>
                <div class="p-6 bg-white rounded-3xl border-2 border-slate-100 shadow-xl shadow-slate-200/50">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Alokasi Jalur</p>
                    <div class="flex items-end gap-2 text-slate-900">
                        <span class="text-3xl font-black">{{ $paths->sum('kuota') }}</span>
                        <span class="text-xs font-bold mb-1.5 text-slate-400 uppercase">Kursi Terbagi</span>
                    </div>
                </div>
                <div class="p-6 {{ $daya_tampung - $paths->sum('kuota') < 0 ? 'bg-rose-50 border-rose-200 text-rose-600' : 'bg-emerald-50 border-emerald-200 text-emerald-600' }} rounded-3xl border-2 shadow-xl shadow-slate-200/50">
                    <p class="text-[10px] font-black uppercase tracking-widest mb-1 opacity-80">Sisa Kuota Belum Terbagi</p>
                    <div class="flex items-end gap-2">
                        <span class="text-3xl font-black">{{ $daya_tampung - $paths->sum('kuota') }}</span>
                        <span class="text-xs font-bold mb-1.5 opacity-80 uppercase">Kursi Sisa</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between mb-2">
                <div>
                    <h3 class="text-lg font-black text-slate-900">Daftar Jalur Pendaftaran</h3>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">*Data ini sinkron dengan Master Jalur Admin</p>
                </div>
                <button wire:click="openPathModal()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-200 active:scale-95 transition-all">
                    + Tambah Jalur
                </button>
            </div>

            <div class="overflow-x-auto rounded-3xl border border-slate-200 shadow-sm">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Jalur</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Kuota (Kursi)</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Target (%)</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Metode Seleksi</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($paths as $path)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm font-black text-slate-700">{{ $path->nama }}</td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-black text-blue-600">{{ $path->kuota }}</span>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase ml-1">Siswa</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-12 bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                            <div class="bg-blue-500 h-full" style="width: {{ $path->kuota_persen }}%"></div>
                                        </div>
                                        <span class="text-xs font-black text-slate-600">{{ $path->kuota_persen }}%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase border {{ $path->dasar_seleksi == 'nilai' ? 'bg-indigo-50 border-indigo-100 text-indigo-600' : 'bg-amber-50 border-amber-100 text-amber-600' }}">
                                        {{ $path->dasar_seleksi == 'nilai' ? 'Prestasi' : 'Zonasi' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[9px] font-black uppercase {{ $path->status ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $path->status ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                        {{ $path->status ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button wire:click="openPathModal({{ $path->id }})" class="p-2 text-blue-500 hover:bg-blue-50 rounded-xl transition-all active:scale-90">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Tab 4: Konfigurasi Seleksi -->
        @if($activeTab === 'seleksi')
        <div class="p-8 space-y-10 animate-in fade-in slide-in-from-bottom-4 duration-500" wire:key="tab-seleksi">
            <!-- Part 1: Bobot Penilaian -->
            <div class="bg-slate-50 p-8 rounded-3xl border-2 border-slate-200 space-y-6">
                <div class="mb-2">
                    <h4 class="text-lg font-black text-slate-900 tracking-tight">Range dan Bobot</h4>
                    <p class="text-xs text-slate-500 font-bold mt-1">Tentukan persentase bobot penilaian untuk seleksi otomatis.</p>
                </div>
                <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                    <div>
                        <h4 class="text-sm font-black text-slate-900 uppercase tracking-widest flex items-center gap-2">
                            <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                            Perhitungan Nilai Prestasi (Bobot)
                        </h4>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Tentukan persentase penilaian seleksi jalur prestasi</p>
                    </div>
                    <div class="px-4 py-2 bg-white rounded-xl border border-slate-200 shadow-sm">
                        <span class="text-[10px] font-black text-slate-400 uppercase">Total: </span>
                        <span class="text-sm font-black {{ (int)$bobot_rapot + (int)$bobot_tka === 100 ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ (int)$bobot_rapot + (int)$bobot_tka }}%
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Bobot Nilai Rapot (%)</label>
                        <div class="relative">
                            <input type="number" wire:model.live="bobot_rapot" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-black text-slate-300">%</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Bobot Nilai TKA (%)</label>
                        <div class="relative">
                            <input type="number" wire:model.live="bobot_tka" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-black text-slate-300">%</span>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button wire:click="saveScoringConfig" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-100 active:scale-95 transition-all">
                        Simpan Bobot Penilaian
                    </button>
                </div>
            </div>

            <!-- Part 2: Range Jarak & Skor -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                <!-- Distance Ranges -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between border-b-2 border-amber-100 pb-3">
                        <h4 class="text-xs font-black text-amber-600 uppercase tracking-widest flex items-center gap-2">
                            <span class="w-3 h-3 bg-amber-500 rounded-lg"></span>
                            Range Jarak (Zonasi)
                        </h4>
                        <button wire:click="openRangeModal('distance')" class="p-2 bg-amber-50 text-amber-600 hover:bg-amber-100 rounded-lg transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white">
                        <table class="w-full text-left text-[11px]">
                            <thead class="bg-slate-50 border-b border-slate-200">
                                <tr>
                                    <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest">Nama / Label</th>
                                    <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest">Min (m)</th>
                                    <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($distanceRanges as $dr)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-4 py-4 font-black text-slate-700">{{ $dr->name }}</td>
                                        <td class="px-4 py-4 font-bold text-slate-500">{{ $dr->min_distance }}m - {{ $dr->max_distance }}m</td>
                                        <td class="px-4 py-4">
                                            <div class="flex items-center justify-center gap-2">
                                                <button wire:click="openRangeModal('distance', {{ $dr->id }})" class="p-1.5 text-blue-500 hover:bg-blue-50 rounded-lg transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                                </button>
                                                <button onclick="confirm('Hapus range ini?') || event.stopImmediatePropagation()" wire:click="deleteRange('distance', {{ $dr->id }})" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Score Ranges -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between border-b-2 border-indigo-100 pb-3">
                        <h4 class="text-xs font-black text-indigo-600 uppercase tracking-widest flex items-center gap-2">
                            <span class="w-3 h-3 bg-indigo-500 rounded-lg"></span>
                            Range Nilai (Prestasi)
                        </h4>
                        <button wire:click="openRangeModal('score')" class="p-2 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-lg transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white">
                        <table class="w-full text-left text-[11px]">
                            <thead class="bg-slate-50 border-b border-slate-200">
                                <tr>
                                    <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest">Nama / Label</th>
                                    <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest text-center">Range Nilai</th>
                                    <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($scoreRanges as $sr)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-4 py-4 font-black text-slate-700">{{ $sr->name }}</td>
                                        <td class="px-4 py-4 font-bold text-slate-500 text-center">{{ $sr->min_score }} - {{ $sr->max_score }}</td>
                                        <td class="px-4 py-4 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button wire:click="openRangeModal('score', {{ $sr->id }})" class="p-1.5 text-blue-500 hover:bg-blue-50 rounded-lg transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                                </button>
                                                <button onclick="confirm('Hapus range ini?') || event.stopImmediatePropagation()" wire:click="deleteRange('score', {{ $sr->id }})" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Tab 6: Penomoran -->
        @if($activeTab === 'sistem')
        <div class="p-8 space-y-10 animate-in fade-in slide-in-from-bottom-4 duration-500">
            <div class="max-w-4xl">
                <div class="mb-8">
                    <h3 class="text-2xl font-black text-slate-900 tracking-tight">Pengaturan Penomoran</h3>
                    <p class="text-slate-500 font-medium mt-1">Atur perilaku otomatisasi dan format penomoran pendaftaran.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Registraion Number Config: PANITIA -->
                    <div class="p-8 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6 relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-4 opacity-[0.03] group-hover:opacity-[0.05] transition-opacity">
                            <svg class="w-24 h-24 text-slate-900" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-black text-slate-900 uppercase tracking-widest">Penomoran Panitia</h4>
                                <p class="text-[10px] text-slate-500 font-bold mt-1">Generate No. Pendaftaran untuk input via Panitia.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" wire:model.live="reg_no_auto" class="sr-only peer">
                                <div class="w-12 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0f5bd7] shadow-inner"></div>
                            </label>
                        </div>

                        <div class="space-y-3 pt-4 border-t border-slate-200">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Prefix Panitia</label>
                            <input type="text" wire:model="reg_no_prefix" placeholder="Contoh: REG-" 
                                    class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-black text-sm transition-all">
                            <div class="mt-2 px-3 py-2 bg-blue-50 border border-blue-100 rounded-xl inline-flex items-center gap-2">
                                <span class="text-[9px] font-black text-blue-600 uppercase">Preview:</span>
                                <span class="text-[10px] font-black text-blue-800">{{ $reg_no_prefix ?: '...' }}{{ $reg_no_auto ? '001' : 'XXX' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Registraion Number Config: MANDIRI -->
                    <div class="p-8 bg-indigo-50/30 rounded-3xl border-2 border-indigo-100 space-y-6 relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-4 opacity-[0.03] group-hover:opacity-[0.05] transition-opacity">
                            <svg class="w-24 h-24 text-indigo-900" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/></svg>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-black text-indigo-900 uppercase tracking-widest">Penomoran Mandiri</h4>
                                <p class="text-[10px] text-slate-500 font-bold mt-1">Generate No. Pendaftaran untuk pendaftaran online.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" wire:model.live="reg_no_auto_mandiri" class="sr-only peer">
                                <div class="w-12 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600 shadow-inner"></div>
                            </label>
                        </div>

                        <div class="space-y-3 pt-4 border-t border-indigo-100">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Prefix Mandiri</label>
                            <input type="text" wire:model="reg_no_prefix_mandiri" placeholder="Contoh: ONLINE-" 
                                    class="w-full px-4 py-3 bg-white border-2 border-indigo-200 focus:border-indigo-500 rounded-2xl font-black text-sm transition-all">
                            <div class="mt-2 px-3 py-2 bg-indigo-50 border border-indigo-100 rounded-xl inline-flex items-center gap-2">
                                <span class="text-[9px] font-black text-indigo-600 uppercase">Preview:</span>
                                <span class="text-[10px] font-black text-indigo-800">{{ $reg_no_prefix_mandiri ?: '...' }}{{ $reg_no_auto_mandiri ? '001' : 'XXX' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end mt-10">
                    <button wire:click="saveSystemConfig" class="group flex items-center gap-3 px-10 py-4 bg-[#0f5bd7] text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:brightness-110 shadow-xl shadow-blue-200 transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Simpan Konfigurasi Penomoran
                    </button>
                </div>
            </div>
        </div>
        @endif

        <!-- Tab 5: Asal Sekolah -->
        @if($activeTab === 'sekolah_asal')
        <div class="p-8 space-y-6" wire:key="tab-sekolah-asal">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-black text-slate-900">Database Sekolah Asal</h3>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">*Daftar sekolah pengumpan pendaftar</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="relative w-full max-w-xs">
                        <input type="text" wire:model.live.debounce.300ms="searchSchool" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border-2 border-slate-300 rounded-xl font-bold text-xs focus:border-blue-500 transition-all" placeholder="Cari nama/NPSN...">
                        <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <button wire:click="openSchoolModal()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-100 active:scale-95 transition-all whitespace-nowrap">
                        + Tambah Sekolah
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto rounded-3xl border border-slate-200 bg-white">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Sekolah</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">NPSN</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Wilayah</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($schoolsOfOrigin as $so)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="text-xs font-black text-slate-700">{{ $so->nama }}</div>
                                    <div class="text-[9px] font-bold text-slate-400 italic truncate max-w-[200px]">{{ $so->alamat }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 bg-slate-100 rounded-lg text-[10px] font-black text-slate-500">{{ $so->npsn }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-[10px] font-black text-slate-500 uppercase tracking-tight">{{ $so->kecamatan ?? '-' }}</div>
                                    <div class="text-[9px] font-bold text-slate-400 uppercase">{{ $so->kabupaten_kota ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button wire:click="openSchoolModal({{ $so->id }})" class="p-2 text-blue-500 hover:bg-blue-50 rounded-xl transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                        </button>
                                        <button onclick="confirm('Hapus sekolah ini?') || event.stopImmediatePropagation()" wire:click="deleteSchool({{ $so->id }})" class="p-2 text-rose-500 hover:bg-rose-50 rounded-xl transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
        
        <!-- Tab 7: Pengumuman -->
        @if($activeTab === 'pengumuman')
        <div class="p-12 text-center space-y-4 animate-in fade-in zoom-in duration-500">
            <div class="text-6xl">📢</div>
            <h3 class="text-xl font-black text-slate-900">Pengaturan Pengumuman</h3>
            <p class="text-slate-500 max-w-sm mx-auto font-medium">Halaman konfigurasi pengumuman kelulusan dan hasil seleksi (Coming Soon).</p>
        </div>
        @endif

        <!-- Tab 8: Tab Baru -->
        @if($activeTab === 'tab_baru')
        <div class="p-8 space-y-8 animate-in fade-in duration-500" wire:key="tab-baru">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Pengaturan Fitur Tambahan
                </h4>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Fitur Peringkat -->
                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-xl shadow-sm">🏆</div>
                            <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Halaman Peringkat Publik</h5>
                        </div>
                        <p class="text-[11px] font-bold text-slate-500 leading-relaxed mb-6">
                            Jika diaktifkan, calon peserta dapat melihat posisi peringkat mereka secara realtime di halaman depan.
                        </p>
                    </div>
                    <div class="flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-slate-100 shadow-sm">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Fitur</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="enable_peringkat" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>

                <!-- Pendaftaran Mandiri -->
                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-xl shadow-sm">📝</div>
                            <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Pendaftaran Mandiri</h5>
                        </div>
                        <p class="text-[11px] font-bold text-slate-500 leading-relaxed mb-6">
                            Jika dinonaktifkan, siswa tidak bisa mendaftar sendiri. Harus melalui Panitia di sekolah.
                        </p>
                    </div>
                    <div class="flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-slate-100 shadow-sm">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Fitur</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="enable_pendaftaran_mandiri" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>

                <!-- Pendaftaran Panitia -->
                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-xl shadow-sm">👨‍🏫</div>
                            <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Pendaftaran Panitia</h5>
                        </div>
                        <p class="text-[11px] font-bold text-slate-500 leading-relaxed mb-6">
                            Jika dinonaktifkan, panitia tidak bisa menginput data siswa baru di luar jadwal yang ditentukan.
                        </p>
                    </div>
                    <div class="flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-slate-100 shadow-sm">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Fitur</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="enable_pendaftaran_panitia" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>

                <!-- Ukur Jarak -->
                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-xl shadow-sm">📏</div>
                            <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Fitur Ukur Jarak</h5>
                        </div>
                        <p class="text-[11px] font-bold text-slate-500 leading-relaxed mb-6">
                            Gunakan ini untuk menutup akses input pengukuran jarak oleh panitia jika masa pengukuran telah usai.
                        </p>
                    </div>
                    <div class="flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-slate-100 shadow-sm">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Fitur</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="enable_ukur_jarak" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>

                <!-- Pengumuman -->
                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-xl shadow-sm">📢</div>
                            <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Halaman Pengumuman</h5>
                        </div>
                        <p class="text-[11px] font-bold text-slate-500 leading-relaxed mb-6">
                            Jika diaktifkan, siswa/orang tua dapat mengecek hasil seleksi menggunakan nomor pendaftaran.
                        </p>
                    </div>
                    <div class="flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-slate-100 shadow-sm">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Fitur</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="enable_pengumuman" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-8 border-t border-slate-100">
                <button wire:click="saveFeatureConfig" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg active:scale-95 transition-all">Simpan Pengaturan Fitur</button>
            </div>
        </div>
        @endif
    </div>

    <!-- Modal Path -->
    @if($showPathModal)
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
                <div class="p-6 border-b border-slate-200 flex items-center justify-between bg-blue-50/30">
                    <h3 class="text-lg font-black text-slate-900">{{ $pathId ? 'Edit Jalur' : 'Tambah Jalur Baru' }}</h3>
                    <button wire:click="$set('showPathModal', false)" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-8 space-y-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Nama Jalur</label>
                        <input type="text" wire:model="path_nama" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Daya Tampung (Siswa)</label>
                            <input type="number" wire:model="path_kuota" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Target (%)</label>
                            <div class="relative">
                                <input type="number" wire:model="path_kuota_persen" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-black text-slate-400">%</span>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Dasar Seleksi Utama</label>
                            <select wire:model="path_dasar_seleksi" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm">
                                <option value="jarak">Jarak ke Sekolah (Zonasi)</option>
                                <option value="nilai">Total Nilai TKA (Prestasi)</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 pt-2">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="path_status" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                        <span class="text-xs font-black text-slate-700 uppercase tracking-widest">Status Jalur Aktif</span>
                    </div>
                </div>
                <div class="p-6 bg-slate-50 border-t border-slate-200 flex gap-3">
                    <button wire:click="$set('showPathModal', false)" class="flex-1 py-3.5 bg-white border border-slate-200 text-slate-500 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">Batal</button>
                    <button wire:click="savePath" class="flex-1 py-3.5 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-700 shadow-lg shadow-blue-200 active:scale-95 transition-all">Simpan Jalur</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Range (Distance/Score) -->
    @if($showRangeModal)
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
                <div class="p-6 border-b border-slate-200 flex items-center justify-between {{ $rangeType == 'distance' ? 'bg-amber-50/50' : 'bg-indigo-50/50' }}">
                    <h3 class="text-lg font-black text-slate-900">
                        {{ $rangeId ? 'Edit' : 'Tambah' }} {{ $rangeType == 'distance' ? 'Range Jarak' : 'Range Nilai' }}
                    </h3>
                    <button wire:click="$set('showRangeModal', false)" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-8 space-y-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Nama / Label Range</label>
                        <input type="text" wire:model="range_name" placeholder="{{ $rangeType == 'distance' ? 'Contoh: 0 - 500m' : 'Contoh: Sangat Baik' }}" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Minimal {{ $rangeType == 'distance' ? '(m)' : 'Nilai' }}</label>
                            <input type="number" wire:model="range_min" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Maksimal {{ $rangeType == 'distance' ? '(m)' : 'Nilai' }}</label>
                            <input type="number" wire:model="range_max" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                        </div>
                    </div>
                </div>
                <div class="p-6 bg-slate-50 border-t border-slate-200 flex gap-3">
                    <button wire:click="$set('showRangeModal', false)" class="flex-1 py-3.5 bg-white border border-slate-200 text-slate-500 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">Batal</button>
                    <button wire:click="saveRange" class="flex-1 py-3.5 {{ $rangeType == 'distance' ? 'bg-amber-600 shadow-amber-100' : 'bg-indigo-600 shadow-indigo-100' }} text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg active:scale-95 transition-all">Simpan Range</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal School -->
    @if($showSchoolModal)
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
                <div class="p-6 border-b border-slate-200 flex items-center justify-between bg-blue-50/30">
                    <h3 class="text-lg font-black text-slate-900">{{ $schoolId ? 'Edit Sekolah' : 'Tambah Sekolah Baru' }}</h3>
                    <button wire:click="$set('showSchoolModal', false)" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-8 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Nama Sekolah</label>
                            <input type="text" wire:model="school_nama" placeholder="Contoh: SMP Negeri 1 Jakarta" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">NPSN</label>
                            <input type="number" wire:model="school_npsn" placeholder="8 digit angka" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Kecamatan</label>
                            <input type="text" wire:model="school_kecamatan" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Kabupaten / Kota</label>
                            <input type="text" wire:model="school_kabupaten" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Alamat Lengkap</label>
                            <textarea wire:model="school_alamat" rows="2" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all" placeholder="Jl. Raya No..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="p-6 bg-slate-50 border-t border-slate-200 flex gap-3">
                    <button wire:click="$set('showSchoolModal', false)" class="flex-1 py-3.5 bg-white border border-slate-200 text-slate-500 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">Batal</button>
                    <button wire:click="saveSchool" class="flex-1 py-3.5 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-100 active:scale-95 transition-all">Simpan Sekolah</button>
                </div>
            </div>
        </div>
    @endif
    @endif
</div>
