<div class="space-y-6">
    <!-- Tab Navigation -->
    <div class="bg-white p-2 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 flex flex-wrap gap-2 sticky top-20 z-40 backdrop-blur-md bg-white/90">
        @php
            $tabs = [
                ['id' => 'umum', 'label' => 'Umum', 'icon' => '⚙️'],
                ['id' => 'home', 'label' => 'Tampilan Home', 'icon' => '🏠'],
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

    <!-- Content Sections -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
        
        <!-- Tab 1: Umum -->
        @if($activeTab === 'umum')
        <div class="p-8 space-y-8" wire:key="tab-umum">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-3">
                    <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                        <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                        Konfigurasi Identitas Aplikasi
                    </h4>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Nama Aplikasi / Branding</label>
                    <input type="text" wire:model="site_name" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all" placeholder="Contoh: PORTAL SPMB">
                </div>

                <div class="md:col-span-3">
                    <div class="p-6 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                        <div class="flex flex-col md:flex-row items-center gap-8">
                            <div class="relative group">
                                <div class="w-32 h-32 bg-white rounded-2xl border-2 border-slate-200 flex items-center justify-center overflow-hidden shadow-inner">
                                    @if ($site_logo)
                                        <img src="{{ $site_logo->temporaryUrl() }}" class="w-full h-full object-contain p-2">
                                    @elseif ($current_logo)
                                        <img src="{{ asset('storage/' . $current_logo) }}" class="w-full h-full object-contain p-2">
                                    @else
                                        <div class="text-center p-4">
                                            <svg class="w-10 h-10 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                </div>
                                <div wire:loading wire:target="site_logo" class="absolute inset-0 bg-white/80 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                                    <div class="w-6 h-6 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                                </div>
                            </div>
                            
                            <div class="flex-1 text-center md:text-left">
                                <h5 class="text-sm font-black text-slate-900 mb-1">Logo Aplikasi Utama</h5>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Logo ini akan digunakan di header portal.</p>
                                <label class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border-2 border-slate-300 hover:border-blue-500 hover:text-blue-600 rounded-xl font-black text-[10px] uppercase tracking-widest cursor-pointer transition-all active:scale-95 shadow-sm">
                                    Pilih File Logo
                                    <input type="file" wire:model="site_logo" class="hidden">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button wire:click="saveUmum" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-blue-200 active:scale-95 transition-all">
                    Simpan Identitas Aplikasi
                </button>
            </div>
        </div>
        @endif

        <!-- Tab 2: Tampilan Home -->
        @if($activeTab === 'home')
        <div class="p-8 space-y-12" wire:key="tab-home">
            
            <!-- Marquee Info -->
            <div class="space-y-4">
                <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Informasi Berjalan (Marquee)
                </h4>
                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Teks Pengumuman Berjalan</label>
                    <textarea wire:model="home_marquee_text" rows="3" class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all"></textarea>
                </div>
            </div>

            <!-- Hero Buttons -->
            <div class="space-y-4">
                <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Tombol Aksi Utama (Hero)
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 space-y-4">
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest">Tombol Pertama</p>
                        <div>
                            <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Teks Tombol</label>
                            <input type="text" wire:model="home_hero_btn1_text" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                        </div>
                        <div>
                            <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Link Tujuan</label>
                            <input type="text" wire:model="home_hero_btn1_link" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                        </div>
                    </div>
                    <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 space-y-4">
                        <p class="text-[10px] font-black text-orange-500 uppercase tracking-widest">Tombol Kedua</p>
                        <div>
                            <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Teks Tombol</label>
                            <input type="text" wire:model="home_hero_btn2_text" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                        </div>
                        <div>
                            <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Link Tujuan</label>
                            <input type="text" wire:model="home_hero_btn2_link" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slider Hero -->
            <div class="space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                        Slider Gambar Hero
                    </h4>
                    <button wire:click="addSlide" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest transition-all flex items-center gap-2 shadow-lg shadow-emerald-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                        Tambah Slide
                    </button>
                </div>

                <div class="space-y-6">
                    @foreach($home_hero_slides as $index => $slide)
                    <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 relative group animate-in fade-in slide-in-from-bottom-4 duration-500" wire:key="slide-{{ $index }}">
                        <!-- Remove Button -->
                        <button wire:click="removeSlide({{ $index }})" class="absolute -top-3 -right-3 w-8 h-8 bg-white border-2 border-red-100 text-red-500 rounded-full flex items-center justify-center shadow-lg hover:bg-red-500 hover:text-white transition-all opacity-0 group-hover:opacity-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <!-- Slide Image -->
                            <div class="md:col-span-1">
                                <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Gambar Latar</label>
                                <div class="relative">
                                    <div class="aspect-video w-full bg-white rounded-2xl border-2 border-slate-200 overflow-hidden shadow-inner flex items-center justify-center">
                                        @if (isset($temp_slide_images[$index]))
                                            <img src="{{ $temp_slide_images[$index]->temporaryUrl() }}" class="w-full h-full object-cover">
                                        @elseif ($slide['image'])
                                            <img src="{{ asset('storage/' . $slide['image']) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-8 h-8 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        @endif
                                    </div>
                                    <label class="absolute inset-0 cursor-pointer group/upload">
                                        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm opacity-0 group-hover/upload:opacity-100 transition-all flex items-center justify-center">
                                            <span class="text-[9px] font-black text-white uppercase tracking-widest border border-white/50 px-3 py-1.5 rounded-lg">Ganti Gambar</span>
                                        </div>
                                        <input type="file" wire:model="temp_slide_images.{{ $index }}" class="hidden">
                                    </label>
                                </div>
                            </div>

                            <!-- Slide Content -->
                            <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Judul Utama</label>
                                    <input type="text" wire:model="home_hero_slides.{{ $index }}.main_title" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                                </div>
                                <div>
                                    <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Teks Kecil Atas</label>
                                    <input type="text" wire:model="home_hero_slides.{{ $index }}.welcome_text" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                                </div>
                                <div>
                                    <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Sub Judul (Tahun)</label>
                                    <input type="text" wire:model="home_hero_slides.{{ $index }}.subtitle" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Nama Sekolah</label>
                                    <input type="text" wire:model="home_hero_slides.{{ $index }}.school_name" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end pt-8 border-t border-slate-100">
                <button wire:click="saveHome" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-blue-200 active:scale-95 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                    Simpan Tampilan Home
                </button>
            </div>
        </div>
        @endif
    </div>
</div>
