<div x-data="{ activeTab: 'pendaftaran' }" class="max-w-6xl mx-auto py-8 px-4">
    <!-- Quick Summary Header (Unified Single Box - Clean Version) -->
    @if($readonly && isset($student))
    <div class="mb-10 bg-gradient-to-r from-[#0f5bd7] via-[#1497de] to-[#14b8a6] rounded-[2.5rem] p-8 shadow-2xl shadow-blue-200 animate-in fade-in slide-in-from-top-4 duration-700 relative overflow-hidden">
        <!-- Abstract Decorations -->
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-48 h-48 bg-black/10 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-end justify-between gap-8">
            <div class="space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/20 text-white rounded-lg text-[9px] font-black uppercase tracking-widest border border-white/30 backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
                    Mode View Data Peserta
                </div>
                <h1 class="text-4xl font-black text-white tracking-tight">{{ $student->nama_lengkap }}</h1>
                
                <div class="flex flex-wrap gap-3 pt-2">
                    <!-- Value Only Badges -->
                    <div class="px-5 py-3 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl flex items-center justify-center">
                        <span class="text-xs font-black text-white uppercase tracking-wider">{{ $student->no_pendaftaran ?? '-' }}</span>
                    </div>
                    <div class="px-5 py-3 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl flex items-center justify-center">
                        <span class="text-xs font-black text-white uppercase tracking-wider">{{ $student->admissionPath?->nama ?? '-' }}</span>
                    </div>
                    <div class="px-6 py-3 bg-white text-indigo-600 rounded-2xl shadow-lg shadow-black/10 flex items-center justify-center">
                        <span class="text-[10px] font-black uppercase tracking-[0.2em]">
                            {{ $student->status_seleksi == 'verified' ? 'TERVERIFIKASI' : strtoupper($student->status_seleksi ?? 'DRAFT') }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="flex flex-col items-end gap-2">
                <!-- Restored the "Bagus" Indigo Box -->
                <div class="w-20 h-20 bg-indigo-600 rounded-[2rem] flex items-center justify-center text-white text-4xl font-black shadow-xl shadow-indigo-900/20 border-4 border-white/20">
                    {{ substr($student->nama_lengkap, 0, 1) }}
                </div>
                <div class="text-right">
                    <p class="text-[9px] font-black text-white/60 uppercase tracking-widest">Tgl Daftar</p>
                    <p class="text-xs font-black text-white">
                        {{ ($student->tanggal_mendaftar ?? $student->created_at)?->isoFormat('D MMMM YYYY') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed right-6 top-6 z-[100] flex items-center gap-3 rounded-2xl bg-emerald-500 px-6 py-4 text-sm font-bold text-white shadow-2xl shadow-emerald-200 animate-in fade-in slide-in-from-right-10">
            <span class="text-xl">✅</span>
            {{ session('success') }}
        </div>
    @endif

    <!-- Tab Navigation -->
    <div class="flex flex-wrap items-center justify-center gap-2 mb-10 bg-white p-2 rounded-2xl border border-slate-100 shadow-sm">
        <button @click="activeTab = 'pendaftaran'" :class="activeTab === 'pendaftaran' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'text-slate-500 border-transparent hover:bg-slate-50'" class="px-6 py-3 text-xs font-black uppercase tracking-widest rounded-xl border transition-all">
            1. Pendaftaran
        </button>
        <button @click="activeTab = 'identitas'" :class="activeTab === 'identitas' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'text-slate-500 border-transparent hover:bg-slate-50'" class="px-6 py-3 text-xs font-black uppercase tracking-widest rounded-xl border transition-all">
            2. Identitas
        </button>
        <button @click="activeTab = 'keluarga'" :class="activeTab === 'keluarga' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'text-slate-500 border-transparent hover:bg-slate-50'" class="px-6 py-3 text-xs font-black uppercase tracking-widest rounded-xl border transition-all">
            3. Keluarga & Ortu
        </button>
        <button @click="activeTab = 'akademik'" :class="activeTab === 'akademik' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'text-slate-500 border-transparent hover:bg-slate-50'" class="px-6 py-3 text-xs font-black uppercase tracking-widest rounded-xl border transition-all">
            4. Akademik & Nilai
        </button>
        <button @click="activeTab = 'berkas'" :class="activeTab === 'berkas' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'text-slate-500 border-transparent hover:bg-slate-50'" class="px-6 py-3 text-xs font-black uppercase tracking-widest rounded-xl border transition-all">
            5. Berkas
        </button>
    </div>

    <!-- Content Area (Rest of the code) -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-2xl shadow-slate-200/50 p-8 md:p-12">
        
        <!-- Tab 1: Pendaftaran -->
        <div x-show="activeTab === 'pendaftaran'" class="space-y-8 animate-in fade-in duration-500">
            <div class="flex items-center gap-4 border-b border-slate-50 pb-6 mb-8">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-xl">📄</div>
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">Informasi Pendaftaran</h2>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Detail jalur dan waktu pendaftaran</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Sekolah Tujuan</label>
                    <input type="text" value="{{ $data['school_info_name_display'] ?? '-' }}" disabled class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold text-slate-400 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Tahun Pelajaran</label>
                    <input type="text" value="{{ $data['academic_year_name_display'] ?? '-' }}" disabled class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold text-slate-400 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Jalur Pendaftaran</label>
                    <select wire:model="data.admission_path_id" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        <option value="">Pilih Jalur</option>
                        @foreach($admissionPaths as $path)
                            <option value="{{ $path->id }}">{{ $path->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Sekolah Asal</label>
                    <select wire:model="data.school_of_origin_id" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        <option value="">Pilih Sekolah</option>
                        @foreach($schoolsOfOrigin as $school)
                            <option value="{{ $school->id }}">{{ $school->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">No Pendaftaran</label>
                    <input type="text" wire:model="data.no_pendaftaran" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Status Pendaftaran</label>
                    <select wire:model="data.status_seleksi" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        <option value="draft">Draft</option>
                        <option value="verified">Verifikasi</option>
                        <option value="accepted">Diterima</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>
            </div>

            @if(!$readonly)
            <div class="flex justify-end pt-10 mt-10 border-t border-slate-50">
                <button wire:click="saveSection('pendaftaran')" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-sm font-black uppercase tracking-widest shadow-xl shadow-indigo-200 transition-all active:scale-95">
                    Simpan Pendaftaran
                </button>
            </div>
            @endif
        </div>

        <!-- Tab 2: Identitas -->
        <div x-show="activeTab === 'identitas'" class="space-y-8 animate-in fade-in duration-500" style="display: none;">
            <div class="flex items-center gap-4 border-b border-slate-50 pb-6 mb-8">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-xl">👤</div>
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">Identitas Diri</h2>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Data pribadi lengkap peserta</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                    <input type="text" wire:model="data.nama_lengkap" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">NISN</label>
                    <input type="text" wire:model="data.nisn" @disabled($readonly) maxlength="10" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">NIK</label>
                    <input type="text" wire:model="data.nik" @disabled($readonly) maxlength="16" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Jenis Kelamin</label>
                    <select wire:model="data.jenis_kelamin" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        <option value="">Pilih</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Tempat Lahir</label>
                    <input type="text" wire:model="data.tempat_lahir" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Tanggal Lahir</label>
                    <input type="date" wire:model="data.tanggal_lahir" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
            </div>

            @if(!$readonly)
            <div class="flex justify-end pt-10 mt-10 border-t border-slate-50">
                <button wire:click="saveSection('identitas')" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-sm font-black uppercase tracking-widest shadow-xl shadow-indigo-200 transition-all active:scale-95">
                    Simpan Identitas
                </button>
            </div>
            @endif
        </div>

        <!-- Tab 3: Keluarga & Ortu -->
        <div x-show="activeTab === 'keluarga'" class="space-y-8 animate-in fade-in duration-500" style="display: none;">
            <div class="flex items-center gap-4 border-b border-slate-50 pb-6 mb-8">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-xl">🏠</div>
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">Keluarga & Ortu</h2>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Alamat rumah dan data orang tua</p>
                </div>
            </div>

            <div class="space-y-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Alamat Lengkap</label>
                        <input type="text" wire:model="data.alamat_jalan" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nama Ayah</label>
                        <input type="text" wire:model="data.parent_data.nama_ayah" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nama Ibu</label>
                        <input type="text" wire:model="data.parent_data.nama_ibu" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">No HP Ortu</label>
                        <input type="text" wire:model="data.no_hp_ortu" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                </div>
            </div>

            @if(!$readonly)
            <div class="flex justify-end pt-10 mt-10 border-t border-slate-50">
                <button wire:click="saveSection('keluarga')" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-sm font-black uppercase tracking-widest shadow-xl shadow-indigo-200 transition-all active:scale-95">
                    Simpan Keluarga
                </button>
            </div>
            @endif
        </div>

        <!-- Tab 4: Akademik & Nilai -->
        <div x-show="activeTab === 'akademik'" class="space-y-8 animate-in fade-in duration-500" style="display: none;">
            <div class="flex items-center gap-4 border-b border-slate-50 pb-6 mb-8">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-xl">🎓</div>
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">Akademik & Nilai</h2>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Data nilai rapor dan periodik</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Rata-rata Rapor</label>
                    <input type="number" step="0.01" wire:model="data.grade_data.rata_rata_rapor" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nilai TKA</label>
                    <input type="number" step="0.01" wire:model="data.grade_data.nilai_tka" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
            </div>

            @if(!$readonly)
            <div class="flex justify-end pt-10 mt-10 border-t border-slate-50">
                <button wire:click="saveSection('akademik')" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-sm font-black uppercase tracking-widest shadow-xl shadow-indigo-200 transition-all active:scale-95">
                    Simpan Akademik
                </button>
            </div>
            @endif
        </div>

        <!-- Tab 5: Berkas -->
        <div x-show="activeTab === 'berkas'" class="space-y-8 animate-in fade-in duration-500" style="display: none;">
            <div class="flex items-center gap-4 border-b border-slate-50 pb-6 mb-8">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-xl">📁</div>
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">Berkas Dokumen</h2>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kumpulan dokumen yang telah diupload</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($data['documents_data'] as $doc)
                <div class="group relative bg-slate-50 p-6 rounded-[2rem] border-2 border-slate-100 hover:border-indigo-200 transition-all">
                    <div class="flex flex-col items-center text-center space-y-4">
                        <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center text-3xl">
                            @php
                                $ext = pathinfo($doc['file_path'] ?? '', PATHINFO_EXTENSION);
                                $icon = in_array(strtolower($ext), ['jpg','jpeg','png']) ? '🖼️' : '📄';
                            @endphp
                            {{ $icon }}
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-900 uppercase tracking-widest">{{ $doc['jenis_dokumen'] ?? 'DOKUMEN' }}</h4>
                            <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-tight">Klik untuk mengunduh</p>
                        </div>
                        <a href="{{ Storage::url($doc['file_path'] ?? '#') }}" target="_blank" class="px-5 py-2.5 bg-white border border-slate-200 rounded-xl text-[10px] font-black text-slate-600 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition-all">
                            LIHAT BERKAS
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-12 text-center bg-slate-50 rounded-[2.5rem] border-2 border-dashed border-slate-200">
                    <p class="text-sm font-bold text-slate-400">Belum ada berkas yang diupload.</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
