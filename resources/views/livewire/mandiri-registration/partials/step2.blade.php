<!-- step2 -->
<div wire:key="step-2" class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Identitas Peserta</h3>
        <p class="text-slate-500 font-medium mt-1">Data harus sesuai dengan akta kelahiran atau ijazah asli.</p>
    </div>

    <div class="space-y-6">
        <div class="space-y-2">
            <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Lengkap (Sesuai Ijazah)</label>
            <input type="text" wire:model="nama_lengkap" class="w-full px-4 py-4 bg-white border-2 border-slate-300 rounded-xl font-extrabold text-lg text-slate-900 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('nama_lengkap') border-red-500 bg-red-50 @enderror" placeholder="Contoh: AHMAD SUBAGJO">
            @error('nama_lengkap') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">NISN (10 Digit) <span class="text-rose-500">*</span></label>
                <input type="text" wire:model="nisn" maxlength="10" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('nisn') border-red-500 bg-red-50 @enderror" placeholder="10 Digit NISN">
                @error('nisn') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">NIK (16 Digit) <span class="text-rose-500">*</span></label>
                <input type="text" wire:model="nik" maxlength="16" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('nik') border-red-500 bg-red-50 @enderror" placeholder="16 Digit NIK">
                @error('nik') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Nomor KK (Opsional)</label>
                <input type="text" wire:model="no_kk" maxlength="16" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('no_kk') border-red-500 bg-red-50 @enderror" placeholder="16 Digit No. KK">
                @error('no_kk') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Jenis Kelamin <span class="text-rose-500">*</span></label>
                <select wire:model="jenis_kelamin" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
                @error('jenis_kelamin') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Agama <span class="text-rose-500">*</span></label>
                <select wire:model="agama" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                    <option value="">Pilih Agama</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                    <option value="Khonghucu">Khonghucu</option>
                </select>
                @error('agama') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1 text-red-100">No. Akta Lahir</label>
                <input type="text" wire:model="no_reg_akta" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('no_reg_akta') border-red-500 @enderror" placeholder="No. Registrasi Akta">
                @error('no_reg_akta') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Tempat Lahir <span class="text-rose-500">*</span></label>
                <input type="text" wire:model="tempat_lahir" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('tempat_lahir') border-red-500 bg-red-50 @enderror">
                @error('tempat_lahir') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Tanggal Lahir <span class="text-rose-500">*</span></label>
                <input type="date" wire:model="tanggal_lahir" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('tanggal_lahir') border-red-500 bg-red-50 @enderror">
                @error('tanggal_lahir') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Jml Saudara Kandung</label>
                <input type="number" wire:model="jumlah_saudara_kandung" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('jumlah_saudara_kandung') border-red-500 bg-red-50 @enderror" placeholder="Contoh: 1">
                @error('jumlah_saudara_kandung') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Anak Ke- <span class="text-rose-500">*</span></label>
                <input type="number" wire:model="anak_ke" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('anak_ke') border-red-500 bg-red-50 @enderror">
                @error('anak_ke') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">No. HP / WhatsApp <span class="text-rose-500">*</span></label>
                <input type="text" wire:model="no_hp" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('no_hp') border-red-500 bg-red-50 @enderror" placeholder="08xxxxxxxx">
                @error('no_hp') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Email Siswa (Otomatis dari Login)</label>
                <input type="email" wire:model="email" disabled class="w-full px-4 py-3 bg-slate-100 border-2 border-slate-300 rounded-xl font-bold text-slate-500 cursor-not-allowed @error('email') border-red-500 @enderror" placeholder="Email Siswa (Otomatis)">
                @error('email') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>
</div>
