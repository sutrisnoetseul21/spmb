<div x-data="{ activeTab: 'pendaftaran', showPreview: false, previewUrl: '', previewType: '' }" class="max-w-6xl mx-auto py-8 px-4">
    <!-- Quick Summary Header (Unified Single Box - Clean Version) -->
    @if($readonly && isset($student))
    <div class="mb-10 bg-gradient-to-r from-[#0f5bd7] via-[#1497de] to-[#14b8a6] rounded-[2.5rem] p-8 shadow-2xl shadow-blue-200 animate-in fade-in slide-in-from-top-4 duration-700 relative overflow-hidden">
        <!-- Abstract Decorations -->
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-48 h-48 bg-black/10 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-end justify-between gap-8">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/20 text-white rounded-lg text-[9px] font-black uppercase tracking-widest border border-white/30 backdrop-blur-sm">
                        <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
                        Mode View Data Peserta
                    </div>
                    @if($readonly && $student && $student->status_seleksi === 'draft' && get_setting('enable_pendaftaran_mandiri', true))
                        <a href="{{ route('pendaftaran-siswa.edit', $student->id) }}" class="px-4 py-2 bg-white/20 hover:bg-white text-white hover:text-blue-600 rounded-xl text-[10px] font-black uppercase tracking-widest border border-white/30 transition-all backdrop-blur-sm">
                            Edit Data
                        </a>
                    @endif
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
        <button @click="activeTab = 'alamat'" :class="activeTab === 'alamat' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'text-slate-500 border-transparent hover:bg-slate-50'" class="px-6 py-3 text-xs font-black uppercase tracking-widest rounded-xl border transition-all">
            3. Alamat
        </button>
        <button @click="activeTab = 'orangtua'" :class="activeTab === 'orangtua' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'text-slate-500 border-transparent hover:bg-slate-50'" class="px-6 py-3 text-xs font-black uppercase tracking-widest rounded-xl border transition-all">
            4. Orang Tua
        </button>
        <button @click="activeTab = 'periodik'" :class="activeTab === 'periodik' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'text-slate-500 border-transparent hover:bg-slate-50'" class="px-6 py-3 text-xs font-black uppercase tracking-widest rounded-xl border transition-all">
            5. Periodik
        </button>
        <button @click="activeTab = 'akademik'" :class="activeTab === 'akademik' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'text-slate-500 border-transparent hover:bg-slate-50'" class="px-6 py-3 text-xs font-black uppercase tracking-widest rounded-xl border transition-all">
            6. Akademik
        </button>
        <button @click="activeTab = 'berkas'" :class="activeTab === 'berkas' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'text-slate-500 border-transparent hover:bg-slate-50'" class="px-6 py-3 text-xs font-black uppercase tracking-widest rounded-xl border transition-all">
            7. Berkas
        </button>
    </div>

    <!-- Content Area -->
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                    <input type="text" wire:model="data.nama_lengkap" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Email Siswa</label>
                    <input type="email" wire:model="data.email" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">NISN</label>
                    <input type="text" wire:model="data.nisn" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">NIK</label>
                    <input type="text" wire:model="data.nik" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nomor KK</label>
                    <input type="text" wire:model="data.no_kk" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Jenis Kelamin</label>
                    <select wire:model="data.jenis_kelamin" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        <option value="">Pilih</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Agama</label>
                    <select wire:model="data.agama" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        <option value="">Pilih Agama</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Budha">Budha</option>
                        <option value="Khonghucu">Khonghucu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">No Akta Lahir</label>
                    <input type="text" wire:model="data.no_reg_akta" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Tempat Lahir</label>
                    <input type="text" wire:model="data.tempat_lahir" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Tanggal Lahir</label>
                    <input type="date" wire:model="data.tanggal_lahir" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Anak Ke-</label>
                    <input type="number" wire:model="data.anak_ke" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Jml Saudara</label>
                    <input type="number" wire:model="data.jumlah_saudara_kandung" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">No HP / WhatsApp</label>
                    <input type="text" wire:model="data.no_hp" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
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

        <!-- Tab 3: Alamat -->
        <div x-show="activeTab === 'alamat'" class="space-y-8 animate-in fade-in duration-500" style="display: none;">
            <div class="flex items-center gap-4 border-b border-slate-50 pb-6 mb-8">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-xl">📍</div>
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">Alamat & Kontak</h2>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Detail tempat tinggal domisili</p>
                </div>
            </div>

            <div class="space-y-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Alamat Jalan</label>
                    <input type="text" wire:model="data.alamat_jalan" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Dusun</label>
                        <input type="text" wire:model="data.dusun" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">RT</label>
                        <input type="text" wire:model="data.rt" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">RW</label>
                        <input type="text" wire:model="data.rw" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Desa / Kelurahan</label>
                        <input type="text" wire:model="data.desa_kelurahan" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Kecamatan</label>
                        <input type="text" wire:model="data.kecamatan" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Kabupaten / Kota</label>
                        <input type="text" wire:model="data.kabupaten_kota" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Provinsi</label>
                        <input type="text" wire:model="data.provinsi" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Kodepos</label>
                        <input type="text" wire:model="data.kodepos" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Tempat Tinggal</label>
                        <select wire:model="data.tempat_tinggal" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                            <option value="">Pilih</option>
                            <option value="01) Bersama orang tua">Bersama orang tua</option>
                            <option value="02) Wali">Wali</option>
                            <option value="03) Kos">Kos</option>
                            <option value="04) Asrama">Asrama</option>
                            <option value="05) Panti Asuhan">Panti Asuhan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Mode Transportasi</label>
                        <select wire:model="data.mode_transportasi" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                            <option value="">Pilih</option>
                            <option value="Bersepeda">Bersepeda</option>
                            <option value="Kendaraan Bermotor">Kendaraan Bermotor</option>
                            <option value="Mobil">Mobil</option>
                            <option value="Transportasi Umum">Transportasi Umum</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">No HP Ortu</label>
                        <input type="text" wire:model="data.no_hp_ortu" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">No Telp Rumah</label>
                        <input type="text" wire:model="data.no_telp_rumah" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                </div>
            </div>

            @if(!$readonly)
            <div class="flex justify-end pt-10 mt-10 border-t border-slate-50">
                <button wire:click="saveSection('alamat')" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-sm font-black uppercase tracking-widest shadow-xl shadow-indigo-200 transition-all active:scale-95">
                    Simpan Alamat
                </button>
            </div>
            @endif
        </div>

        <!-- Tab 4: Orang Tua -->
        <div x-show="activeTab === 'orangtua'" class="space-y-8 animate-in fade-in duration-500" style="display: none;">
            <div class="flex items-center gap-4 border-b border-slate-50 pb-6 mb-8">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-xl">👥</div>
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">Data Orang Tua</h2>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Informasi Ayah, Ibu, dan Wali</p>
                </div>
            </div>

            <div class="space-y-10">
                <!-- Ayah -->
                <div class="bg-blue-50/50 p-6 rounded-3xl border border-blue-100">
                    <h3 class="text-sm font-black text-blue-600 mb-6 uppercase tracking-widest">Ayah Kandung</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nama Ayah</label>
                            <input type="text" wire:model="data.parent_data.nama_ayah" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">NIK Ayah</label>
                            <input type="text" wire:model="data.parent_data.nik_ayah" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Tahun Lahir</label>
                            <input type="number" wire:model="data.parent_data.tahun_lahir_ayah" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Pendidikan</label>
                            <select wire:model="data.parent_data.pendidikan_ayah" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                <option value="">Pilih</option>
                                <option value="SD">SD</option><option value="SMP">SMP</option><option value="SMA">SMA</option><option value="S1">S1</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Penghasilan</label>
                            <select wire:model="data.parent_data.penghasilan_ayah" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                <option value="">Pilih</option>
                                <option value="<500k">< 500rb</option><option value="500k-1m">500rb - 1jt</option><option value="1m-2m">1jt - 2jt</option><option value=">2m">> 2jt</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Ibu -->
                <div class="bg-pink-50/50 p-6 rounded-3xl border border-pink-100">
                    <h3 class="text-sm font-black text-pink-600 mb-6 uppercase tracking-widest">Ibu Kandung</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nama Ibu</label>
                            <input type="text" wire:model="data.parent_data.nama_ibu" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">NIK Ibu</label>
                            <input type="text" wire:model="data.parent_data.nik_ibu" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Tahun Lahir</label>
                            <input type="number" wire:model="data.parent_data.tahun_lahir_ibu" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Pendidikan</label>
                            <select wire:model="data.parent_data.pendidikan_ibu" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                <option value="">Pilih</option>
                                <option value="SD">SD</option><option value="SMP">SMP</option><option value="SMA">SMA</option><option value="S1">S1</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Penghasilan</label>
                            <select wire:model="data.parent_data.penghasilan_ibu" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                <option value="">Pilih</option>
                                <option value="<500k">< 500rb</option><option value="500k-1m">500rb - 1jt</option><option value="1m-2m">1jt - 2jt</option><option value=">2m">> 2jt</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Wali -->
                <div class="bg-slate-50 p-6 rounded-3xl border-2 border-dashed border-slate-200">
                    <h3 class="text-sm font-black text-slate-600 mb-6 uppercase tracking-widest">Wali (Opsional)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nama Wali</label>
                            <input type="text" wire:model="data.parent_data.nama_wali" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">NIK Wali</label>
                            <input type="text" wire:model="data.parent_data.nik_wali" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Tahun Lahir</label>
                            <input type="number" wire:model="data.parent_data.tahun_lahir_wali" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Pendidikan</label>
                            <select wire:model="data.parent_data.pendidikan_wali" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                <option value="">Pilih</option>
                                <option value="SD">SD</option><option value="SMP">SMP</option><option value="SMA">SMA</option><option value="S1">S1</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Penghasilan</label>
                            <select wire:model="data.parent_data.penghasilan_wali" @disabled($readonly) class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                <option value="">Pilih</option>
                                <option value="<500k">< 500rb</option><option value="500k-1m">500rb - 1jt</option><option value="1m-2m">1jt - 2jt</option><option value=">2m">> 2jt</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            @if(!$readonly)
            <div class="flex justify-end pt-10 mt-10 border-t border-slate-50">
                <button wire:click="saveSection('orangtua')" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-sm font-black uppercase tracking-widest shadow-xl shadow-indigo-200 transition-all active:scale-95">
                    Simpan Orang Tua
                </button>
            </div>
            @endif
        </div>

        <!-- Tab 5: Periodik -->
        <div x-show="activeTab === 'periodik'" class="space-y-8 animate-in fade-in duration-500" style="display: none;">
            <div class="flex items-center gap-4 border-b border-slate-50 pb-6 mb-8">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-xl">⏱️</div>
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">Data Periodik</h2>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Detail antropometri dan jarak tempuh</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Tinggi Badan (cm)</label>
                    <input type="number" wire:model="data.tinggi_badan" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Berat Badan (kg)</label>
                    <input type="number" wire:model="data.berat_badan" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Lingkar Kepala (cm)</label>
                    <input type="number" wire:model="data.lingkar_kepala" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Jarak ke Sekolah (meter)</label>
                    <input type="number" wire:model="data.jarak_sekolah_meter" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Waktu Tempuh (menit)</label>
                    <input type="number" wire:model="data.waktu_tempuh_menit" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
            </div>

            @if(!$readonly)
            <div class="flex justify-end pt-10 mt-10 border-t border-slate-50">
                <button wire:click="saveSection('periodik')" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-sm font-black uppercase tracking-widest shadow-xl shadow-indigo-200 transition-all active:scale-95">
                    Simpan Periodik
                </button>
            </div>
            @endif
        </div>

        <!-- Tab 6: Akademik & Nilai -->
        <div x-show="activeTab === 'akademik'" class="space-y-8 animate-in fade-in duration-500" style="display: none;">
            <div class="flex items-center gap-4 border-b border-slate-50 pb-6 mb-8">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-xl">🎓</div>
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">Akademik & Nilai</h2>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Data nilai rapor dan prestasi</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Rata-rata Rapor</label>
                    <input type="number" step="0.01" wire:model="data.grade_data.rata_rata_rapor" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nilai TKA</label>
                    <input type="number" step="0.01" wire:model="data.grade_data.nilai_tka" @disabled($readonly) class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
            </div>

            <!-- Readonly Prestasi List -->
            @if(count($data['achievements_data'] ?? []) > 0)
            <div class="mt-8">
                <h3 class="text-sm font-black text-slate-600 mb-4 uppercase tracking-widest">Daftar Prestasi</h3>
                <div class="overflow-x-auto border-2 border-slate-100 rounded-3xl">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-[10px] uppercase tracking-widest font-black text-slate-400">
                                <th class="p-4 border-b-2 border-slate-100">Nama Lomba</th>
                                <th class="p-4 border-b-2 border-slate-100">Tingkat</th>
                                <th class="p-4 border-b-2 border-slate-100">Tahun</th>
                                <th class="p-4 border-b-2 border-slate-100">Peringkat</th>
                                <th class="p-4 border-b-2 border-slate-100 text-center">Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['achievements_data'] as $ach)
                            <tr class="text-sm font-bold text-slate-600 border-b border-slate-50">
                                <td class="p-4">{{ $ach['nama_lomba'] ?? '-' }}</td>
                                <td class="p-4">{{ $ach['tingkat'] ?? '-' }}</td>
                                <td class="p-4">{{ $ach['tahun'] ?? '-' }}</td>
                                <td class="p-4">{{ $ach['peringkat'] ?? '-' }}</td>
                                <td class="p-4 text-center">{{ $ach['skor'] ?? 0 }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            @if(!$readonly)
            <div class="flex justify-end pt-10 mt-10 border-t border-slate-50">
                <button wire:click="saveSection('akademik')" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-sm font-black uppercase tracking-widest shadow-xl shadow-indigo-200 transition-all active:scale-95">
                    Simpan Akademik
                </button>
            </div>
            @endif
        </div>

        <!-- Tab 7: Berkas -->
        <div x-show="activeTab === 'berkas'" class="space-y-8 animate-in fade-in duration-500" style="display: none;">
            <div class="flex items-center gap-4 border-b border-slate-50 pb-6 mb-8">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-xl">📁</div>
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">Berkas & Bantuan</h2>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kumpulan dokumen dan kesejahteraan peserta</p>
                </div>
            </div>

            <!-- Dokumen KIP/Bantuan (Readonly View Only) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                <div class="bg-emerald-50/50 p-6 rounded-3xl border border-emerald-100">
                    <h3 class="text-sm font-black text-emerald-600 mb-4 uppercase tracking-widest">Status PIP/KIP</h3>
                    <p class="text-sm font-bold text-slate-600 mb-2">Punya KIP: {{ ($data['punya_kip'] ?? false) ? 'Ya' : 'Tidak' }}</p>
                    @if($data['punya_kip'] ?? false)
                    <p class="text-sm font-bold text-slate-600">Nomor KIP: {{ $data['nomor_kip'] ?? '-' }}</p>
                    <p class="text-sm font-bold text-slate-600">Tetap Menerima: {{ ($data['penerima_kip'] ?? false) ? 'Ya' : 'Tidak' }}</p>
                    @endif
                </div>

                @if(count($data['welfares_data'] ?? []) > 0)
                <div class="bg-indigo-50/50 p-6 rounded-3xl border border-indigo-100">
                    <h3 class="text-sm font-black text-indigo-600 mb-4 uppercase tracking-widest">Kartu Kesejahteraan Lain</h3>
                    <ul class="space-y-2">
                        @foreach($data['welfares_data'] as $wel)
                        <li class="text-sm font-bold text-slate-600 flex items-center gap-2">
                            <span class="w-2 h-2 bg-indigo-400 rounded-full"></span>
                            {{ $wel['jenis'] ?? '' }} - {{ $wel['nomor_kartu'] ?? '-' }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>

            <h3 class="text-sm font-black text-slate-600 mb-4 uppercase tracking-widest border-t border-slate-50 pt-8">File Dokumen</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($data['documents_data'] ?? [] as $doc)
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
                        <a href="{{ Storage::url($doc['file_path'] ?? '#') }}" 
                           @click.prevent="previewUrl = '{{ Storage::url($doc['file_path'] ?? '#') }}'; previewType = '{{ str_ends_with(strtolower($doc['file_path'] ?? ''), '.pdf') ? 'pdf' : 'image' }}'; showPreview = true"
                           class="px-5 py-2.5 bg-white border border-slate-200 rounded-xl text-[10px] font-black text-slate-600 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition-all">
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

    <!-- Preview Modal -->
    <div x-show="showPreview" 
         class="fixed inset-0 z-[150] flex items-center justify-center p-4 bg-slate-900/90 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-cloak>
        <div class="bg-white w-full max-w-5xl h-[90vh] rounded-3xl shadow-2xl overflow-hidden flex flex-col relative" @click.away="showPreview = false">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight">Pratinjau Dokumen</h3>
                <button @click="showPreview = false" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 bg-slate-50 overflow-auto flex items-center justify-center p-4">
                <template x-if="previewType === 'image'">
                    <img :src="previewUrl" class="max-w-full max-h-full object-contain rounded-lg shadow-lg">
                </template>
                <template x-if="previewType === 'pdf'">
                    <iframe :src="previewUrl" class="w-full h-full rounded-lg border-0 bg-white" frameborder="0"></iframe>
                </template>
            </div>
            <div class="p-4 bg-white border-t border-slate-100 flex justify-end shrink-0">
                <a :href="previewUrl" target="_blank" class="px-6 py-2 bg-blue-600 text-white rounded-xl font-black text-xs uppercase tracking-widest hover:bg-blue-700 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Buka di Tab Baru
                </a>
            </div>
        </div>
    </div>
</div>