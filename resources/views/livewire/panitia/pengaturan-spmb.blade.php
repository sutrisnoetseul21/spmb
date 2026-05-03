<div class="space-y-6">
    <!-- Tab Navigation -->
    <div class="bg-white p-2 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 flex flex-wrap gap-2 sticky top-20 z-40 backdrop-blur-md bg-white/90">
        @php
            $tabs = [
                ['id' => 'informasi', 'label' => 'Profil Sekolah', 'icon' => '🏫'],
                ['id' => 'jadwal', 'label' => 'Jadwal SPMB', 'icon' => '📅'],
                ['id' => 'jalur', 'label' => 'Jalur & Kuota', 'icon' => '🎯'],
                ['id' => 'seleksi', 'label' => 'Konfig Seleksi', 'icon' => '⚙️'],
                ['id' => 'sekolah_asal', 'label' => 'Sekolah Asal', 'icon' => '🏢'],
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
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <span class="text-xs font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Content Sections -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
        
        <!-- Tab 1: Informasi Sekolah -->
        <div x-show="$wire.activeTab === 'informasi'" class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-200 pb-2">Identitas Dasar</h4>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Nama Sekolah</label>
                        <input type="text" wire:model="nama_sekolah" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">NPSN</label>
                        <input type="text" wire:model="npsn" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Alamat Lengkap</label>
                        <textarea wire:model="alamat_sekolah" rows="3" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all"></textarea>
                    </div>
                </div>
                <div class="space-y-4">
                    <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-200 pb-2">Kontak & Media</h4>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Telepon</label>
                        <input type="text" wire:model="telepon" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Email Resmi</label>
                        <input type="email" wire:model="email_sekolah" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Website</label>
                        <input type="text" wire:model="website" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all">
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-50">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Visi Sekolah</label>
                    <textarea wire:model="visi" rows="4" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all"></textarea>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Misi Sekolah</label>
                    <textarea wire:model="misi" rows="4" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all"></textarea>
                </div>
            </div>
            <div class="flex justify-end pt-4">
                <button wire:click="saveSchoolInfo" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-blue-200 active:scale-95 transition-all">
                    Simpan Profil Sekolah
                </button>
            </div>
        </div>

        <!-- Tab 2: Jadwal SPMB -->
        <div x-show="$wire.activeTab === 'jadwal'" class="p-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="space-y-4">
                    <h4 class="text-xs font-black text-amber-600 uppercase tracking-widest border-b border-slate-200 pb-2">Tahap Pendaftaran</h4>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Tanggal Buka</label>
                        <input type="date" wire:model="tgl_pendaftaran_1" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 rounded-2xl font-bold text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Tanggal Tutup</label>
                        <input type="date" wire:model="tgl_pendaftaran_3" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 rounded-2xl font-bold text-sm transition-all">
                    </div>
                </div>
                <div class="space-y-4">
                    <h4 class="text-xs font-black text-emerald-600 uppercase tracking-widest border-b border-slate-200 pb-2">Verifikasi & Pengumuman</h4>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Mulai Verifikasi</label>
                        <input type="date" wire:model="tgl_analisis_mulai" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 rounded-2xl font-bold text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Pengumuman Lolos</label>
                        <input type="date" wire:model="tgl_pengumuman" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 rounded-2xl font-bold text-sm transition-all">
                    </div>
                </div>
                <div class="space-y-4">
                    <h4 class="text-xs font-black text-purple-600 uppercase tracking-widest border-b border-slate-200 pb-2">Daftar Ulang</h4>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Mulai Daftar Ulang</label>
                        <input type="date" wire:model="tgl_daftar_ulang_1" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10 rounded-2xl font-bold text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Selesai Daftar Ulang</label>
                        <input type="date" wire:model="tgl_daftar_ulang_2" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10 rounded-2xl font-bold text-sm transition-all">
                    </div>
                </div>
            </div>
            <div class="flex justify-end pt-4 border-t border-slate-50">
                <button wire:click="saveSchedule" class="px-8 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-emerald-200 active:scale-95 transition-all">
                    Update Jadwal Pendaftaran
                </button>
            </div>
        </div>

        <!-- Tab 3: Jalur & Kuota -->
        <div x-show="$wire.activeTab === 'jalur'" class="p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-black text-slate-900">Manajemen Jalur Pendaftaran</h3>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Atur kapasitas dan metode seleksi</p>
                </div>
                <button wire:click="openPathModal()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-200 active:scale-95 transition-all">
                    + Tambah Jalur
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Jalur</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Kuota</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Metode Seleksi</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($paths as $path)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm font-black text-slate-700">{{ $path->nama }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-slate-600">{{ $path->kuota }} Kursi</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase border {{ $path->dasar_seleksi == 'nilai' ? 'bg-indigo-50 border-indigo-100 text-indigo-600' : 'bg-amber-50 border-amber-100 text-amber-600' }}">
                                        {{ $path->dasar_seleksi }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[9px] font-black uppercase {{ $path->status ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $path->status ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                        {{ $path->status ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button wire:click="openPathModal({{ $path->id }})" class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab 4: Konfigurasi Seleksi -->
        <div x-show="$wire.activeTab === 'seleksi'" class="p-8 space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Distance Ranges -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                        <h4 class="text-xs font-black text-amber-600 uppercase tracking-widest">Poin Jarak (Zonasi)</h4>
                    </div>
                    <div class="overflow-hidden rounded-2xl border border-slate-200">
                        <table class="w-full text-left text-[11px]">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 font-black text-slate-400 uppercase tracking-widest">Range (Meter)</th>
                                    <th class="px-4 py-3 font-black text-slate-400 uppercase tracking-widest text-center">Poin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($distanceRanges as $dr)
                                    <tr>
                                        <td class="px-4 py-3 font-bold text-slate-600">{{ $dr->min_distance }}m - {{ $dr->max_distance }}m</td>
                                        <td class="px-4 py-3 font-black text-amber-600 text-center">{{ $dr->point }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="text-[10px] text-slate-400 italic">* Hubungi Admin jika ingin mengubah range jarak permanen.</p>
                </div>

                <!-- Score Ranges -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                        <h4 class="text-xs font-black text-indigo-600 uppercase tracking-widest">Poin Prestasi</h4>
                    </div>
                    <div class="overflow-hidden rounded-2xl border border-slate-200">
                        <table class="w-full text-left text-[11px]">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 font-black text-slate-400 uppercase tracking-widest">Label / Tingkat</th>
                                    <th class="px-4 py-3 font-black text-slate-400 uppercase tracking-widest text-center">Poin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($scoreRanges as $sr)
                                    <tr>
                                        <td class="px-4 py-3 font-bold text-slate-600">{{ $sr->label }}</td>
                                        <td class="px-4 py-3 font-black text-indigo-600 text-center">{{ $sr->point }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 5: Asal Sekolah -->
        <div x-show="$wire.activeTab === 'sekolah_asal'" class="p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-black text-slate-900">Database Sekolah Asal (SD/MI)</h3>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Data sekolah pendaftar</p>
                </div>
                <div class="relative w-full max-w-xs">
                    <input type="text" wire:model.live.debounce.300ms="searchSchool" class="w-full pl-4 pr-4 py-2.5 bg-slate-50 border-2 border-slate-300 rounded-xl font-bold text-xs" placeholder="Cari nama/NPSN...">
                </div>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Sekolah</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">NPSN</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Kecamatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($schoolsOfOrigin as $so)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 text-xs font-black text-slate-700">{{ $so->nama }}</td>
                                <td class="px-6 py-4 text-xs font-bold text-slate-500">{{ $so->npsn }}</td>
                                <td class="px-6 py-4 text-xs font-medium text-slate-400 italic">{{ $so->kecamatan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pt-4">{{ $schoolsOfOrigin->links() }}</div>
        </div>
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
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Kuota (Siswa)</label>
                            <input type="number" wire:model="path_kuota" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Dasar Seleksi</label>
                            <select wire:model="path_dasar_seleksi" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm">
                                <option value="jarak">Jarak (Zonasi)</option>
                                <option value="nilai">Nilai (Prestasi)</option>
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
</div>
