<div class="space-y-6" x-data="{ activeTab: @entangle('activeTab') }">
    <!-- Navigation Tabs -->
    <div class="flex flex-wrap gap-3 mb-6 p-2 bg-white rounded-[2rem] border border-slate-100 shadow-sm shadow-slate-200/50">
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

    <!-- Alert Messages -->
    @if(session()->has('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500">
            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <span class="text-xs font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl flex items-center gap-3">
            <svg class="w-5 h-5 text-rose-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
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
                                <div class="absolute -bottom-2 -right-2 p-2 bg-blue-600 text-white rounded-xl shadow-lg opacity-0 group-hover:opacity-100 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><circle cx="12" cy="13" r="3"></circle></svg>
                                </div>
                            </div>
                            <div class="flex-1 space-y-3">
                                <h5 class="text-sm font-black text-slate-700 uppercase tracking-wide">Logo Aplikasi</h5>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest leading-relaxed">Format: PNG, JPG (Maks 2MB).<br>Direkomendasikan ukuran persegi (1:1) dengan latar transparan.</p>
                                <input type="file" wire:model="site_logo" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-3 pt-6 border-t border-slate-100">
                    <button wire:click="saveUmum" class="w-full sm:w-auto px-10 py-4 bg-[#0f5bd7] text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-200 active:scale-95 transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
        @endif

        <!-- Tab 2: Tampilan Home -->
        @if($activeTab === 'home')
        <div class="p-8 space-y-8" wire:key="tab-home">
            <div class="space-y-6">
                <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Running Text (Marquee)
                </h4>
                <textarea wire:model="home_marquee_text" rows="3" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all" placeholder="Teks yang berjalan di halaman depan..."></textarea>
            </div>

            <div class="space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                        Slider Hero
                    </h4>
                    <button wire:click="addSlide" class="px-4 py-2 bg-blue-50 text-blue-600 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-blue-100 transition-all">+ Tambah Slide</button>
                </div>
                
                <div class="space-y-6">
                    @foreach($home_hero_slides as $index => $slide)
                    <div class="bg-slate-50 p-6 rounded-3xl border-2 border-slate-200 relative group" wire:key="slide-{{ $index }}">
                        <button wire:click="removeSlide({{ $index }})" class="absolute -top-3 -right-3 w-8 h-8 bg-rose-500 text-white rounded-full flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-all z-10">×</button>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <div class="space-y-4">
                                <div class="w-full aspect-video bg-white rounded-2xl overflow-hidden border-2 border-slate-200 shadow-inner relative">
                                    @if(isset($temp_slide_images[$index]))
                                        <img src="{{ $temp_slide_images[$index]->temporaryUrl() }}" class="w-full h-full object-cover">
                                    @elseif($slide['image'])
                                        <img src="{{ asset('storage/' . $slide['image']) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-300 font-black text-[10px] uppercase">No Image</div>
                                    @endif
                                </div>
                                <input type="file" wire:model="temp_slide_images.{{ $index }}" class="block w-full text-[9px] text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[9px] file:font-black file:uppercase file:bg-blue-50 file:text-blue-700">
                            </div>
                            <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-1">
                                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Welcome Text</label>
                                    <input type="text" wire:model="home_hero_slides.{{ $index }}.welcome_text" class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                                </div>
                                <div class="space-y-1">
                                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">School Name</label>
                                    <input type="text" wire:model="home_hero_slides.{{ $index }}.school_name" class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                                </div>
                                <div class="md:col-span-2 space-y-1">
                                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Main Title</label>
                                    <input type="text" wire:model="home_hero_slides.{{ $index }}.main_title" class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                                </div>
                                <div class="md:col-span-2 space-y-1">
                                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Subtitle</label>
                                    <input type="text" wire:model="home_hero_slides.{{ $index }}.subtitle" class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6 border-t border-slate-100">
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200 space-y-4">
                    <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-2">Konfigurasi Tombol Hero 1</p>
                    <div class="space-y-3">
                        <input type="text" wire:model="home_hero_btn1_text" placeholder="Teks Tombol" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                        <input type="text" wire:model="home_hero_btn1_link" placeholder="Link (misal: /informasi)" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                    </div>
                </div>
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200 space-y-4">
                    <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-2">Konfigurasi Tombol Hero 2</p>
                    <div class="space-y-3">
                        <input type="text" wire:model="home_hero_btn2_text" placeholder="Teks Tombol" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                        <input type="text" wire:model="home_hero_btn2_link" placeholder="Link" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                    </div>
                </div>
            </div>

            <div class="pt-6">
                <button wire:click="saveHome" class="w-full sm:w-auto px-10 py-4 bg-[#0f5bd7] text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-200 active:scale-95 transition-all">
                    Simpan Perubahan Tampilan
                </button>
            </div>
        </div>
        @endif

        <!-- Tab 3: Halaman Informasi -->
        @if($activeTab === 'informasi')
        <div class="p-8 space-y-8" wire:key="tab-informasi">
            <div class="space-y-6">
                <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Pengaturan Halaman Informasi
                </h4>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Judul Halaman Informasi</label>
                        <input type="text" wire:model="informasi_judul" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                    </div>

                    <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest">Alur & Jadwal Pendaftaran</p>
                            <button wire:click="addJadwal" class="px-3 py-1.5 bg-blue-600 text-white rounded-xl font-black text-[9px] uppercase tracking-widest">Tambah Baris</button>
                        </div>
                        <div class="space-y-3">
                            @foreach($info_jadwal as $idx => $j)
                            <div class="grid grid-cols-1 md:grid-cols-7 gap-3" wire:key="jadwal-{{ $idx }}">
                                <div class="md:col-span-3">
                                    <input type="text" wire:model="info_jadwal.{{ $idx }}.kegiatan" placeholder="Kegiatan" class="w-full px-4 py-2 bg-white border border-slate-200 rounded-xl font-bold text-xs">
                                </div>
                                <div class="md:col-span-3">
                                    <input type="text" wire:model="info_jadwal.{{ $idx }}.tanggal" placeholder="Tanggal Pelaksanaan" class="w-full px-4 py-2 bg-white border border-slate-200 rounded-xl font-bold text-xs">
                                </div>
                                <div class="md:col-span-1 flex items-center">
                                    <button wire:click="removeJadwal({{ $idx }})" class="p-2 text-red-500 hover:bg-red-50 rounded-lg">×</button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Persyaratan Umum</label>
                            <div wire:ignore>
                                <input id="persyaratan" type="hidden" name="persyaratan" value="{{ $info_persyaratan }}">
                                <trix-editor input="persyaratan" class="trix-content bg-slate-50 border-2 border-slate-300 rounded-2xl p-4 min-h-[200px]" wire:model.defer="info_persyaratan"></trix-editor>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Jalur Pendaftaran</label>
                            <div wire:ignore>
                                <input id="jalur" type="hidden" name="jalur" value="{{ $info_jalur }}">
                                <trix-editor input="jalur" class="trix-content bg-slate-50 border-2 border-slate-300 rounded-2xl p-4 min-h-[200px]" wire:model.defer="info_jalur"></trix-editor>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Prosedur Pendaftaran</label>
                            <div wire:ignore>
                                <input id="prosedur" type="hidden" name="prosedur" value="{{ $info_prosedur }}">
                                <trix-editor input="prosedur" class="trix-content bg-slate-50 border-2 border-slate-300 rounded-2xl p-4 min-h-[200px]" wire:model.defer="info_prosedur"></trix-editor>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">📌 Catatan Penting</label>
                            <textarea wire:model="info_catatan" rows="4" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100">
                <button wire:click="saveInformasi" class="w-full sm:w-auto px-10 py-4 bg-[#0f5bd7] text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-200 active:scale-95 transition-all">
                    Simpan Perubahan Informasi
                </button>
            </div>
        </div>
        @endif

        <!-- Tab 4: Akun Panitia -->
        @if($activeTab === 'akun' && auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']))
        <div class="p-8 space-y-6" wire:key="tab-akun">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Manajemen Akun Panitia
                </h4>
                <button wire:click="openUserModal" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-200 hover:bg-blue-700 active:scale-95 transition-all">Tambah Akun</button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Nama Panitia</th>
                            <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">NIP / Identitas</th>
                            <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Email Login</th>
                            <th class="px-4 py-4 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($inputers as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-4 py-4 font-bold text-slate-700 text-sm">{{ $user->name }}</td>
                            <td class="px-4 py-4 font-bold text-slate-500 text-xs">{{ $user->nip ?? '-' }}</td>
                            <td class="px-4 py-4 font-bold text-blue-600 text-xs">{{ $user->email }}</td>
                            <td class="px-4 py-4 text-right flex items-center justify-end gap-2">
                                <button wire:click="openPermissionModal({{ $user->id }})" class="p-2 text-slate-400 hover:bg-slate-100 rounded-lg transition-all" title="Izin Akses Menu">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </button>
                                <button wire:click="openUserModal({{ $user->id }})" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Edit Akun">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button onclick="confirm('Hapus akun ini?') || event.stopImmediatePropagation()" wire:click="deleteUser({{ $user->id }})" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-all" title="Hapus Akun">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pt-4">
                {{ $inputers->links() }}
            </div>
        </div>
        @endif

        <!-- Tab 5: Backup & Restore -->
        @if($activeTab === 'backup' && auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']))
        <div class="p-8 space-y-12" wire:key="tab-backup">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Backup Options Cards -->
                <div class="bg-blue-50 p-8 rounded-[2.5rem] border border-blue-100 flex flex-col items-center text-center space-y-4">
                    <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-200">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7c0-2-1-3-3-3H7c-2 0-3 1-3 3zM12 11v4m-2-2h4"/></svg>
                    </div>
                    <h4 class="text-sm font-black text-blue-900 uppercase tracking-widest">Backup Database</h4>
                    <p class="text-[10px] text-blue-600 font-bold">Ekspor data database ke format SQL/ZIP.</p>
                    <button wire:click="runBackup('db')" wire:loading.attr="disabled" class="w-full py-3 bg-blue-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg active:scale-95 transition-all">
                        <span wire:loading.remove wire:target="runBackup('db')">Jalankan Backup DB</span>
                        <span wire:loading wire:target="runBackup('db')">Memproses...</span>
                    </button>
                </div>

                <div class="bg-emerald-50 p-8 rounded-[2.5rem] border border-emerald-100 flex flex-col items-center text-center space-y-4">
                    <div class="w-16 h-16 bg-emerald-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-200">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5M5 19v-2m14 2v-2"/></svg>
                    </div>
                    <h4 class="text-sm font-black text-emerald-900 uppercase tracking-widest">Backup Storage</h4>
                    <p class="text-[10px] text-emerald-600 font-bold">Ekspor semua file berkas dan foto siswa.</p>
                    <button wire:click="runBackup('files')" wire:loading.attr="disabled" class="w-full py-3 bg-emerald-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg active:scale-95 transition-all">
                        <span wire:loading.remove wire:target="runBackup('files')">Jalankan Backup Storage</span>
                        <span wire:loading wire:target="runBackup('files')">Memproses...</span>
                    </button>
                </div>

                <div class="bg-orange-50 p-8 rounded-[2.5rem] border border-orange-100 flex flex-col items-center text-center space-y-4">
                    <div class="w-16 h-16 bg-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-200">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h4 class="text-sm font-black text-orange-900 uppercase tracking-widest">Download Excel</h4>
                    <p class="text-[10px] text-orange-600 font-bold">Ekspor data peserta ke format Excel (.xlsx).</p>
                    <button wire:click="exportExcel" class="w-full py-3 bg-orange-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg active:scale-95 transition-all">Download Excel</button>
                </div>
            </div>

            <!-- Restore Section -->
            <div class="bg-slate-900 text-white p-8 rounded-[2.5rem] shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 p-8 opacity-10">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                </div>
                
                <div class="relative z-10 space-y-6">
                    <div>
                        <h4 class="text-lg font-black uppercase tracking-[0.2em] text-white">Restore System</h4>
                        <p class="text-xs text-rose-400 font-bold mt-2 uppercase tracking-widest">⚠️ PERINGATAN: RESTORE AKAN MENGHAPUS/MENIMPA DATA SAAT INI.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <label class="block text-[10px] font-black text-slate-300 uppercase tracking-widest ml-1">Pilih File Backup (.zip / .sql)</label>
                            <div class="relative">
                                <input type="file" wire:model="restoreFile" class="w-full px-5 py-4 bg-white/10 border-2 border-white/20 rounded-2xl font-bold text-xs text-white file:hidden cursor-pointer hover:border-blue-400 transition-all">
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                </div>
                            </div>
                            @error('restoreFile') <span class="text-[10px] text-rose-400 font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-4">
                            <label class="block text-[10px] font-black text-slate-300 uppercase tracking-widest ml-1">Konfirmasi Password Admin</label>
                            <input type="password" wire:model="confirmPassword" placeholder="Masukkan password Anda" class="w-full px-5 py-4 bg-white/10 border-2 border-white/20 rounded-2xl font-bold text-xs text-white focus:border-blue-400 transition-all outline-none placeholder:text-slate-500">
                            @error('confirmPassword') <span class="text-[10px] text-rose-400 font-bold">{{ $message }}</span> @enderror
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
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400 font-bold text-xs uppercase tracking-widest">Belum ada riwayat backup.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Modals -->
    @if($showUserModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showUserModal', false)"></div>
        <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl relative z-10 p-8 animate-in fade-in zoom-in duration-300">
            <div class="mb-8 border-b border-slate-100 pb-4">
                <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest">{{ $userId ? 'Edit' : 'Tambah' }} Akun Panitia</h3>
            </div>
            <div class="space-y-5">
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                    <input type="text" wire:model="user_name" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm">
                    @error('user_name') <span class="text-[10px] text-rose-500 font-bold">{{ $message }}</span> @enderror
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">NIP / No. Identitas</label>
                    <input type="text" wire:model="user_nip" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm">
                    @error('user_nip') <span class="text-[10px] text-rose-500 font-bold">{{ $message }}</span> @enderror
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Email (Username)</label>
                    <input type="email" wire:model="user_email" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm">
                    @error('user_email') <span class="text-[10px] text-rose-500 font-bold">{{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Password</label>
                        <input type="password" wire:model="user_password" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm">
                        @error('user_password') <span class="text-[10px] text-rose-500 font-bold">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Konfirmasi</label>
                        <input type="password" wire:model="user_password_confirmation" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm">
                    </div>
                </div>
            </div>
            <div class="mt-8 flex gap-3">
                <button wire:click="$set('showUserModal', false)" class="flex-1 py-4 bg-slate-100 rounded-2xl font-black text-xs uppercase tracking-widest">Batal</button>
                <button wire:click="saveUser" class="flex-[2] py-4 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-200">Simpan Akun</button>
            </div>
        </div>
    </div>
    @endif

    <!-- Permission Modal -->
    @if($showPermissionModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showPermissionModal', false)"></div>
        <div class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl relative z-10 p-10 animate-in fade-in zoom-in duration-300">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl shadow-inner">🔑</div>
                <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest">Izin Akses Menu</h3>
                <p class="text-xs font-bold text-slate-400 mt-1">Atur hak akses untuk: <span class="text-blue-600">{{ $user_name }}</span></p>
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
</div>
