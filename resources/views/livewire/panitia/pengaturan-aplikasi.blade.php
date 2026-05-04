<div class="space-y-6">
    <!-- Tab Navigation -->
    <div class="bg-white p-2 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 flex flex-wrap gap-2 sticky top-20 z-40 backdrop-blur-md bg-white/90">
        @php
            $tabs = [
                ['id' => 'umum', 'label' => 'Umum', 'icon' => '⚙️'],
                ['id' => 'home', 'label' => 'Tampilan Home', 'icon' => '🏠'],
                ['id' => 'akun', 'label' => 'Akun Inputer', 'icon' => '👤'],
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
                        <button wire:click="removeSlide({{ $index }})" class="absolute -top-3 -right-3 w-8 h-8 bg-white border-2 border-red-100 text-red-500 rounded-full flex items-center justify-center shadow-lg hover:bg-red-500 hover:text-white transition-all opacity-0 group-hover:opacity-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div class="md:col-span-1">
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
                                    <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Sub Judul</label>
                                    <input type="text" wire:model="home_hero_slides.{{ $index }}.subtitle" class="w-full px-4 py-2 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-xl font-bold text-xs transition-all">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end pt-8 border-t border-slate-100">
                <button wire:click="saveHome" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-blue-200 active:scale-95 transition-all">
                    Simpan Tampilan Home
                </button>
            </div>
        </div>
        @endif

        <!-- Tab 3: Akun Input Peserta -->
        @if($activeTab === 'akun')
        <div class="p-8 space-y-6" wire:key="tab-akun">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                        Manajemen Akun Input Peserta
                    </h4>
                    <p class="text-[10px] font-bold text-slate-400 mt-1">Kelola petugas yang memiliki hak akses untuk menginput data pendaftar.</p>
                </div>
                <button wire:click="openUserModal" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all flex items-center gap-2 shadow-lg shadow-blue-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                    Tambah Akun Baru
                </button>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50">
                            <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-slate-200">Nama Lengkap</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-slate-200">Email Login</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-slate-200 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($inputers as $user)
                        <tr class="hover:bg-slate-50/50 transition-all">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-black text-xs">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <span class="font-bold text-sm text-slate-700">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs font-bold text-slate-500">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button wire:click="openUserModal({{ $user->id }})" class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button onclick="confirm('Hapus akun ini?') || event.stopImmediatePropagation()" wire:click="deleteUser({{ $user->id }})" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-slate-400 font-bold text-xs italic">Belum ada akun input peserta.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $inputers->links() }}
            </div>
        </div>
        @endif
    </div>

    <!-- Modal Form Akun User -->
    @if($showUserModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300" wire:click="$set('showUserModal', false)"></div>
        <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl relative z-10 overflow-hidden animate-in zoom-in-95 duration-300">
            <div class="p-8">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest flex items-center gap-3">
                        <div class="w-2 h-8 bg-blue-600 rounded-full"></div>
                        {{ $userId ? 'Edit Akun' : 'Tambah Akun' }}
                    </h3>
                    <button wire:click="$set('showUserModal', false)" class="text-slate-400 hover:text-slate-600 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Nama Lengkap</label>
                        <input type="text" wire:model="user_name" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all @error('user_name') border-red-300 @enderror">
                        @error('user_name') <span class="text-[10px] font-bold text-red-500 mt-1 ml-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Email Login</label>
                        <input type="email" wire:model="user_email" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all @error('user_email') border-red-300 @enderror">
                        @error('user_email') <span class="text-[10px] font-bold text-red-500 mt-1 ml-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Password</label>
                            <input type="password" wire:model="user_password" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all @error('user_password') border-red-300 @enderror" placeholder="{{ $userId ? 'Kosongkan jika tetap' : 'Min. 8 Karakter' }}">
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Konfirmasi</label>
                            <input type="password" wire:model="user_password_confirmation" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                        </div>
                        @error('user_password') <div class="col-span-2 text-[10px] font-bold text-red-500 mt-1 ml-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-10 flex gap-3">
                    <button wire:click="$set('showUserModal', false)" class="flex-1 py-4 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl font-black text-xs uppercase tracking-widest transition-all">Batal</button>
                    <button wire:click="saveUser" class="flex-[2] py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-lg shadow-blue-100 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                        Simpan Akun
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
