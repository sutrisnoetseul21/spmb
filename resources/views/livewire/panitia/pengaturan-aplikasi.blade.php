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
                    Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Pengaturan Aplikasi</span>. 
                    Fitur ini hanya tersedia untuk Administrator Utama.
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
    <!-- Assets for Rich Editor -->
    <link rel="stylesheet" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <style>
        trix-editor { min-height: 200px !important; background: white; border-radius: 1rem; border: 2px solid #e2e8f0 !important; padding: 1rem !important; }
        trix-toolbar .trix-button-group { border: 2px solid #e2e8f0 !important; border-radius: 0.5rem; background: #f8fafc; }
    </style>

    <!-- Tab Navigation -->
    <div class="bg-white p-2 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 flex flex-wrap gap-2 sticky top-20 z-40 backdrop-blur-md bg-white/90">
        @php
            $tabs = [
                ['id' => 'umum', 'label' => 'Umum', 'icon' => '⚙️'],
                ['id' => 'home', 'label' => 'Tampilan Home', 'icon' => '🏠'],
                ['id' => 'informasi', 'label' => 'Hal. Informasi', 'icon' => '📄'],
            ];
            
            if (auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
                $tabs[] = ['id' => 'akun', 'label' => 'Akun Panitia', 'icon' => '👤'];
                $tabs[] = ['id' => 'backup', 'label' => 'Backup & Restore', 'icon' => '💾'];
            }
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
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <span class="text-xs font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Alert Error -->
    @if(session()->has('error'))
        <div class="p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <span class="text-xs font-bold">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Content Sections -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden min-h-[400px]">
        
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
                <div class="md:col-span-3">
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
                                    @endif
                                </div>
                            </div>
                            <div class="flex-1 text-center md:text-left">
                                <h5 class="text-sm font-black text-slate-900 mb-1">Logo Aplikasi Utama</h5>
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
                <button wire:click="saveUmum" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-blue-200 active:scale-95 transition-all">Simpan Identitas Aplikasi</button>
            </div>
        </div>
        @endif

        <!-- Tab 2: Tampilan Home -->
        @if($activeTab === 'home')
        <div class="p-8 space-y-12" wire:key="tab-home">
            <div class="space-y-4">
                <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Informasi Berjalan (Marquee)
                </h4>
                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200">
                    <textarea wire:model="home_marquee_text" rows="3" class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all"></textarea>
                </div>
            </div>
            <div class="space-y-4">
                <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Tombol Aksi Utama (Hero)
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 space-y-4">
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest">Tombol Pertama</p>
                        <input type="text" wire:model="home_hero_btn1_text" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                        <input type="text" wire:model="home_hero_btn1_link" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                    </div>
                    <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 space-y-4">
                        <p class="text-[10px] font-black text-orange-500 uppercase tracking-widest">Tombol Kedua</p>
                        <input type="text" wire:model="home_hero_btn2_text" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                        <input type="text" wire:model="home_hero_btn2_link" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                    </div>
                </div>
            </div>
            <div class="space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                        Slider Gambar Hero
                    </h4>
                    <button wire:click="addSlide" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest transition-all flex items-center gap-2">Tambah Slide</button>
                </div>
                <div class="space-y-6">
                    @foreach($home_hero_slides as $index => $slide)
                    <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 relative group" wire:key="slide-{{ $index }}">
                        <button wire:click="removeSlide({{ $index }})" class="absolute -top-3 -right-3 w-8 h-8 bg-white border-2 border-red-100 text-red-500 rounded-full flex items-center justify-center shadow-lg hover:bg-red-500 hover:text-white transition-all opacity-0 group-hover:opacity-100">×</button>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div class="md:col-span-1">
                                <div class="aspect-video w-full bg-white rounded-2xl border-2 border-slate-200 overflow-hidden relative">
                                    @if (isset($temp_slide_images[$index]))
                                        <img src="{{ $temp_slide_images[$index]->temporaryUrl() }}" class="w-full h-full object-cover">
                                    @elseif ($slide['image'])
                                        <img src="{{ asset('storage/' . $slide['image']) }}" class="w-full h-full object-cover">
                                    @endif
                                    <input type="file" wire:model="temp_slide_images.{{ $index }}" class="absolute inset-0 opacity-0 cursor-pointer">
                                </div>
                            </div>
                            <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2"><input type="text" wire:model="home_hero_slides.{{ $index }}.main_title" class="w-full px-4 py-2 bg-white border-2 border-slate-200 rounded-xl font-bold text-xs" placeholder="Judul Utama"></div>
                                <div><input type="text" wire:model="home_hero_slides.{{ $index }}.welcome_text" class="w-full px-4 py-2 bg-white border-2 border-slate-200 rounded-xl font-bold text-xs" placeholder="Welcome Text"></div>
                                <div><input type="text" wire:model="home_hero_slides.{{ $index }}.subtitle" class="w-full px-4 py-2 bg-white border-2 border-slate-200 rounded-xl font-bold text-xs" placeholder="Sub Judul"></div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="flex justify-end pt-8 border-t border-slate-100">
                <button wire:click="saveHome" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg active:scale-95 transition-all">Simpan Tampilan Home</button>
            </div>
        </div>
        @endif

        <!-- Tab 3: Halaman Informasi -->
        @if($activeTab === 'informasi')
        <div class="p-8 space-y-12" wire:key="tab-informasi">
            <div class="space-y-6">
                <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Konten Halaman Informasi
                </h4>
                
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Judul Halaman Informasi</label>
                    <input type="text" wire:model="informasi_judul" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                </div>

                <!-- Jadwal Tambahan -->
                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest">📅 Alur & Jadwal Pendaftaran (Tambahan)</p>
                        <button wire:click="addJadwal" class="px-3 py-1.5 bg-blue-600 text-white rounded-xl font-black text-[9px] uppercase tracking-widest">Tambah Baris</button>
                    </div>
                    <div class="space-y-3">
                        @foreach($info_jadwal as $idx => $j)
                        <div class="grid grid-cols-1 md:grid-cols-7 gap-3" wire:key="jadwal-{{ $idx }}">
                            <div class="md:col-span-3">
                                <input type="text" wire:model="info_jadwal.{{ $idx }}.kegiatan" placeholder="Kegiatan" class="w-full px-4 py-2 bg-white border-2 border-slate-200 rounded-xl font-bold text-xs">
                            </div>
                            <div class="md:col-span-3">
                                <input type="text" wire:model="info_jadwal.{{ $idx }}.tanggal" placeholder="Tanggal Pelaksanaan" class="w-full px-4 py-2 bg-white border-2 border-slate-200 rounded-xl font-bold text-xs">
                            </div>
                            <div class="md:col-span-1 flex items-center">
                                <button wire:click="removeJadwal({{ $idx }})" class="p-2 text-red-500 hover:bg-red-50 rounded-lg">×</button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Rich Editors -->
                <div class="space-y-8">
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Persyaratan Umum</label>
                        <div wire:ignore>
                            <input id="persyaratan" type="hidden" name="persyaratan" value="{{ $info_persyaratan }}">
                            <trix-editor 
                                input="persyaratan" 
                                class="trix-content"
                                x-data 
                                x-on:trix-change="$dispatch('input', { value: $event.target.value })"
                                wire:model.defer="info_persyaratan"
                            ></trix-editor>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Jalur Pendaftaran</label>
                        <div wire:ignore>
                            <input id="jalur" type="hidden" name="jalur" value="{{ $info_jalur }}">
                            <trix-editor 
                                input="jalur" 
                                class="trix-content"
                                x-data 
                                x-on:trix-change="$dispatch('input', { value: $event.target.value })"
                                wire:model.defer="info_jalur"
                            ></trix-editor>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Prosedur Pendaftaran</label>
                        <div wire:ignore>
                            <input id="prosedur" type="hidden" name="prosedur" value="{{ $info_prosedur }}">
                            <trix-editor 
                                input="prosedur" 
                                class="trix-content"
                                x-data 
                                x-on:trix-change="$dispatch('input', { value: $event.target.value })"
                                wire:model.defer="info_prosedur"
                            ></trix-editor>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">📌 Catatan Penting</label>
                        <textarea wire:model="info_catatan" rows="4" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all"></textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-8 border-t border-slate-100">
                <button wire:click="saveInformasi" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg active:scale-95 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                    Simpan Halaman Informasi
                </button>
            </div>
        </div>
        @endif

        <!-- Tab 4: Akun Panitia -->
        @if($activeTab === 'akun' && auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']))
        <div class="p-8 space-y-6" wire:key="tab-akun">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                        Manajemen Akun Panitia
                    </h4>
                </div>
                <button wire:click="openUserModal" class="px-5 py-2.5 bg-blue-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all shadow-lg">Tambah Akun</button>
            </div>
            <div class="overflow-hidden rounded-2xl border border-slate-200">
                <table class="w-full text-left border-collapse">
                    <thead><tr class="bg-slate-50"><th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b">Nama</th><th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b">Email</th><th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b text-right">Aksi</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($inputers as $user)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-bold text-sm text-slate-700">{{ $user->name }}</div>
                                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-0">NIP: {{ $user->nip ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs font-bold text-slate-500">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-4">
                                    <button wire:click="openPermissionModal({{ $user->id }})" class="text-emerald-600 font-black text-[10px] uppercase tracking-wider hover:text-emerald-700 transition-colors">Izin Akses</button>
                                    <button wire:click="openUserModal({{ $user->id }})" class="text-blue-600 font-black text-[10px] uppercase tracking-wider hover:text-blue-700 transition-colors">Edit</button>
                                    <button onclick="confirm('Hapus?') || event.stopImmediatePropagation()" wire:click="deleteUser({{ $user->id }})" class="text-rose-500 font-black text-[10px] uppercase tracking-wider hover:text-rose-600 transition-colors">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $inputers->links() }}
        </div>
        @endif

        <!-- Tab 5: Backup & Restore -->
        @if($activeTab === 'backup' && auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']))
        <div class="p-8 space-y-10" wire:key="tab-backup">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Action Cards -->
                <div class="bg-blue-50 p-6 rounded-3xl border border-blue-100 space-y-4">
                    <div class="w-12 h-12 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-xl shadow-lg">🗄️</div>
                    <div>
                        <h5 class="text-sm font-black text-blue-900 uppercase tracking-wider">Backup Database</h5>
                        <p class="text-[10px] font-bold text-blue-600/70 mt-1">Ekspor data database ke format SQL/ZIP.</p>
                    </div>
                    <button wire:click="runBackup('db')" wire:loading.attr="disabled" class="w-full py-3 bg-blue-600 text-white rounded-xl font-black text-[10px] uppercase tracking-[0.1em] hover:bg-blue-700 transition-all disabled:opacity-50">
                        <span wire:loading.remove wire:target="runBackup('db')">Jalankan Backup DB</span>
                        <span wire:loading wire:target="runBackup('db')">Memproses...</span>
                    </button>
                </div>

                <div class="bg-emerald-50 p-6 rounded-3xl border border-emerald-100 space-y-4">
                    <div class="w-12 h-12 bg-emerald-600 text-white rounded-2xl flex items-center justify-center text-xl shadow-lg">📁</div>
                    <div>
                        <h5 class="text-sm font-black text-emerald-900 uppercase tracking-wider">Backup Storage</h5>
                        <p class="text-[10px] font-bold text-emerald-600/70 mt-1">Ekspor semua file berkas dan foto siswa.</p>
                    </div>
                    <button wire:click="runBackup('files')" wire:loading.attr="disabled" class="w-full py-3 bg-emerald-600 text-white rounded-xl font-black text-[10px] uppercase tracking-[0.1em] hover:bg-emerald-700 transition-all disabled:opacity-50">
                        <span wire:loading.remove wire:target="runBackup('files')">Jalankan Backup Storage</span>
                        <span wire:loading wire:target="runBackup('files')">Memproses...</span>
                    </button>
                </div>

                <div class="bg-amber-50 p-6 rounded-3xl border border-amber-100 space-y-4">
                    <div class="w-12 h-12 bg-amber-600 text-white rounded-2xl flex items-center justify-center text-xl shadow-lg">📊</div>
                    <div>
                        <h5 class="text-sm font-black text-amber-900 uppercase tracking-wider">Download Excel</h5>
                        <p class="text-[10px] font-bold text-amber-600/70 mt-1">Ekspor data peserta ke format Excel (.xlsx).</p>
                    </div>
                    <button wire:click="exportExcel" wire:loading.attr="disabled" class="w-full py-3 bg-amber-600 text-white rounded-xl font-black text-[10px] uppercase tracking-[0.1em] hover:bg-amber-700 transition-all disabled:opacity-50">
                        <span wire:loading.remove wire:target="exportExcel">Download Excel</span>
                        <span wire:loading wire:target="exportExcel">Memproses...</span>
                    </button>
                </div>
            </div>

            <!-- Restore Section -->
            <div class="bg-slate-900 text-white p-8 rounded-[2.5rem] shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 p-8 opacity-10">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-3.5H8l4-4 4 4h-3v3.5h-2z"/></svg>
                </div>
                
                <div class="relative z-10 space-y-6">
                    <div>
                        <h4 class="text-lg font-black uppercase tracking-[0.2em]">Restore System</h4>
                        <p class="text-xs text-slate-400 font-bold mt-2 uppercase tracking-widest">⚠️ PERINGATAN: RESTORE AKAN MENGHAPUS/MENIMPA DATA SAAT INI.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Pilih File Backup (.zip / .sql)</label>
                            <div class="relative">
                                <input type="file" wire:model="restoreFile" class="w-full px-5 py-4 bg-white/5 border-2 border-white/10 rounded-2xl font-bold text-xs text-white file:hidden cursor-pointer hover:border-blue-500 transition-all">
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
                                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                </div>
                            </div>
                            @error('restoreFile') <span class="text-[10px] text-rose-500 font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-4">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Konfirmasi Password Admin</label>
                            <input type="password" wire:model="confirmPassword" placeholder="Masukkan password Anda" class="w-full px-5 py-4 bg-white/5 border-2 border-white/10 rounded-2xl font-bold text-xs text-white focus:border-blue-500 transition-all outline-none">
                            @error('confirmPassword') <span class="text-[10px] text-rose-500 font-bold">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button onclick="confirm('Apakah Anda benar-benar yakin ingin menjalankan Restore? Data saat ini akan digantikan.') || event.stopImmediatePropagation()" wire:click="runRestore" wire:loading.attr="disabled" class="px-10 py-4 bg-rose-600 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-rose-900/40 hover:bg-rose-700 active:scale-95 transition-all">
                            <span wire:loading.remove wire:target="runRestore">Jalankan Restore Sekarang</span>
                            <span wire:loading wire:target="runRestore">Proses Restore Berjalan...</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- History Section -->
            <div class="space-y-6">
                <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Riwayat Backup Tersedia
                </h4>
                
                <div class="overflow-hidden rounded-[2rem] border border-slate-200">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50">
                                <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b">Nama File</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b">Ukuran</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b">Tanggal Dibuat</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($backups as $b)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-sm text-slate-700 flex items-center gap-2">
                                        @if(Str::contains($b['name'], 'db')) 🗄️ @elseif(Str::contains($b['name'], 'storage')) 📁 @else 📄 @endif
                                        {{ $b['name'] }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs font-bold text-slate-500">{{ round($b['size'] / 1024 / 1024, 2) }} MB</td>
                                <td class="px-6 py-4 text-xs font-bold text-slate-400">{{ $b['date'] }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <button wire:click="downloadBackup('{{ $b['path'] }}')" class="p-2 text-blue-600 hover:bg-blue-50 rounded-xl transition-all" title="Download">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        </button>
                                        <button onclick="confirm('Hapus backup ini?') || event.stopImmediatePropagation()" wire:click="deleteBackup('{{ $b['path'] }}')" class="p-2 text-rose-500 hover:bg-rose-50 rounded-xl transition-all" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400 font-bold text-xs uppercase tracking-widest italic">Belum ada file backup tersedia.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Modal Form Akun User -->
    @if($showUserModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showUserModal', false)"></div>
        <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl relative z-10 p-8">
            <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest mb-8">{{ $userId ? 'Edit Akun' : 'Tambah Akun' }}</h3>
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 mb-1.5 uppercase tracking-widest">Nama</label>
                        <input type="text" wire:model="user_name" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm">
                        @error('user_name') <span class="text-[10px] text-red-500 font-bold">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 mb-1.5 uppercase tracking-widest">NIP (Opsional)</label>
                        <input type="text" wire:model="user_nip" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm" placeholder="Nomor Induk Pegawai">
                        @error('user_nip') <span class="text-[10px] text-red-500 font-bold">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div><label class="block text-[10px] font-black text-slate-400 mb-1.5 uppercase tracking-widest">Email</label><input type="email" wire:model="user_email" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm"> @error('user_email') <span class="text-[10px] text-red-500 font-bold">{{ $message }}</span> @enderror</div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-[10px] font-black text-slate-400 mb-1.5 uppercase tracking-widest">Pass</label><input type="password" wire:model="user_password" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm"></div>
                    <div><label class="block text-[10px] font-black text-slate-400 mb-1.5 uppercase tracking-widest">Konf</label><input type="password" wire:model="user_password_confirmation" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm"></div>
                </div>
            </div>
            <div class="mt-10 flex gap-3"><button wire:click="$set('showUserModal', false)" class="flex-1 py-4 bg-slate-100 rounded-2xl font-black text-xs uppercase tracking-widest">Batal</button><button wire:click="saveUser" class="flex-[2] py-4 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest">Simpan</button></div>
        </div>
    </div>
    @endif

    <!-- Modal Izin Akses -->
    @if($showPermissionModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showPermissionModal', false)"></div>
        <div class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl relative z-10 p-10">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl shadow-inner">🔑</div>
                <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest">Izin Akses Menu</h3>
                <p class="text-xs font-bold text-slate-400 mt-1">Atur hak akses untuk: <span class="text-blue-600">{{ $user_name }}</span></p>
            </div>
            
            <div class="mb-4">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Daftar Menu Dashboard</label>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 overflow-y-auto max-h-[50vh] p-1 custom-scrollbar">
                
                @php
                    $menus = [
                        'registrasi' => ['label' => 'Registrasi Siswa Baru', 'icon' => '📝'],
                        'daftar_peserta' => ['label' => 'Daftar Peserta (Data Siswa)', 'icon' => '👥'],
                        'pindah_jalur' => ['label' => 'Pindah Jalur', 'icon' => '🔄'],
                        'cabut_berkas' => ['label' => 'Cabut Berkas', 'icon' => '❌'],
                        'berkas_siswa' => ['label' => 'Verifikasi Berkas Siswa', 'icon' => '📁'],
                        'verifikasi' => ['label' => 'Verifikasi & Pengumuman', 'icon' => '✅'],
                        'ukur_jarak' => ['label' => 'Ukur Jarak', 'icon' => '📏'],
                        'rekap_laporan' => ['label' => 'Rekap & Laporan', 'icon' => '📊'],
                        'live_ranking' => ['label' => 'Live Ranking', 'icon' => '🏆'],
                        'cetak_berkas' => ['label' => 'Cetak Berkas', 'icon' => '🖨️'],
                        'pengaturan_spmb' => ['label' => 'Pengaturan SPMB', 'icon' => '⚙️'],
                    ];
                @endphp

                @foreach($menus as $key => $menu)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-2xl border border-slate-200 hover:border-blue-300 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-sm shadow-sm">{{ $menu['icon'] }}</div>
                        <span class="text-xs font-black text-slate-700 uppercase tracking-wide">{{ $menu['label'] }}</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="user_permissions.{{ $key }}" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 shadow-inner"></div>
                    </label>
                </div>
                @endforeach
            </div>

            <div class="mt-10 flex gap-3">
                <button wire:click="$set('showPermissionModal', false)" class="flex-1 py-4 bg-slate-100 rounded-2xl font-black text-xs uppercase tracking-widest">Batal</button>
                <button wire:click="savePermissions" class="flex-[2] py-4 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-200">Update Izin</button>
            </div>
        </div>
    </div>
    @endif

    @endif
</div>
