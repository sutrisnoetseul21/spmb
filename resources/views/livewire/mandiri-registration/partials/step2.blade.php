<!-- step2 -->
<div wire:key="step-2" class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Identitas Peserta</h3>
        <p class="text-slate-500 font-medium mt-1">Data harus sesuai dengan akta kelahiran atau ijazah asli.</p>
    </div>

    @if($distance_measurement_id && (empty($personalForm->nik) || empty($personalForm->nisn)))
        <div class="mb-6 p-4 bg-amber-50 border-2 border-amber-200 rounded-xl flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div>
                <p class="text-xs font-black text-amber-800">Data Ukur Jarak belum lengkap</p>
                <p class="text-[11px] font-bold text-amber-700 mt-1">Silakan lengkapi field yang bertanda <span class="text-amber-600">kuning</span> di bawah. Data akan otomatis disinkronkan ke database Ukur Jarak saat disimpan.</p>
            </div>
        </div>
    @endif

    <div class="space-y-6">
        <div class="space-y-2">
            <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Lengkap (Sesuai Ijazah)</label>
            <input type="text" wire:model="personalForm.nama_lengkap" 
                {{ $distance_measurement_id ? 'readonly' : '' }}
                class="w-full px-4 py-4 border-2 rounded-xl font-extrabold text-lg text-slate-900 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all {{ $distance_measurement_id ? 'bg-slate-100 border-slate-200 cursor-not-allowed' : 'bg-white border-slate-300' }} @error('personalForm.nama_lengkap') border-red-500 bg-red-50 @enderror" placeholder="Contoh: AHMAD SUBAGJO">
            @error('personalForm.nama_lengkap') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">NISN (10 Digit) <span class="text-rose-500">*</span></label>
                @php $nisnLocked = $distance_measurement_id && !empty($personalForm->nisn); @endphp
                <input type="text" wire:model="personalForm.nisn" maxlength="10" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" 
                    {{ $nisnLocked ? 'readonly' : '' }}
                    class="w-full px-4 py-3 border-2 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all {{ $nisnLocked ? 'bg-slate-100 border-slate-200 cursor-not-allowed' : ($distance_measurement_id && empty($personalForm->nisn) ? 'bg-amber-50 border-amber-300' : 'bg-white border-slate-300') }} @error('personalForm.nisn') border-red-500 bg-red-50 @enderror" placeholder="10 Digit NISN">
                @error('personalForm.nisn') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">NIK (16 Digit) <span class="text-rose-500">*</span></label>
                @php $nikLocked = $distance_measurement_id && !empty($personalForm->nik); @endphp
                <input type="text" wire:model="personalForm.nik" maxlength="16" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" 
                    {{ $nikLocked ? 'readonly' : '' }}
                    class="w-full px-4 py-3 border-2 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all {{ $nikLocked ? 'bg-slate-100 border-slate-200 cursor-not-allowed' : ($distance_measurement_id && empty($personalForm->nik) ? 'bg-amber-50 border-amber-300' : 'bg-white border-slate-300') }} @error('personalForm.nik') border-red-500 bg-red-50 @enderror" placeholder="16 Digit NIK">
                @error('personalForm.nik') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Nomor KK (Opsional)</label>
                <input type="text" wire:model="personalForm.no_kk" maxlength="16" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('personalForm.no_kk') border-red-500 bg-red-50 @enderror" placeholder="16 Digit No. KK">
                @error('personalForm.no_kk') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Jenis Kelamin <span class="text-rose-500">*</span></label>
                <select wire:model="personalForm.jenis_kelamin" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                    <option value="">-- Pilih --</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
                @error('personalForm.jenis_kelamin') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Agama <span class="text-rose-500">*</span></label>
                <select wire:model="personalForm.agama" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                    <option value="">Pilih Agama</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                    <option value="Khonghucu">Khonghucu</option>
                </select>
                @error('personalForm.agama') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1 text-red-100">No. Akta Lahir</label>
                <input type="text" wire:model="personalForm.no_reg_akta" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('personalForm.no_reg_akta') border-red-500 @enderror" placeholder="No. Registrasi Akta">
                @error('personalForm.no_reg_akta') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Tempat Lahir <span class="text-rose-500">*</span></label>
                <input type="text" wire:model="personalForm.tempat_lahir" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('personalForm.tempat_lahir') border-red-500 bg-red-50 @enderror">
                @error('personalForm.tempat_lahir') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Tanggal Lahir <span class="text-rose-500">*</span></label>
                <input type="date" wire:model="personalForm.tanggal_lahir" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('personalForm.tanggal_lahir') border-red-500 bg-red-50 @enderror">
                @error('personalForm.tanggal_lahir') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Jml Saudara Kandung</label>
                <input type="number" wire:model="personalForm.jumlah_saudara_kandung" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('personalForm.jumlah_saudara_kandung') border-red-500 bg-red-50 @enderror" placeholder="Contoh: 1">
                @error('personalForm.jumlah_saudara_kandung') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Anak Ke- <span class="text-rose-500">*</span></label>
                <input type="number" wire:model="personalForm.anak_ke" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('personalForm.anak_ke') border-red-500 bg-red-50 @enderror">
                @error('personalForm.anak_ke') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">No. HP / WhatsApp <span class="text-rose-500">*</span></label>
                <input type="text" wire:model="personalForm.no_hp" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('personalForm.no_hp') border-red-500 bg-red-50 @enderror" placeholder="08xxxxxxxx">
                @error('personalForm.no_hp') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Email Siswa (Otomatis dari Login)</label>
                <input type="email" wire:model="personalForm.email" disabled class="w-full px-4 py-3 bg-slate-100 border-2 border-slate-300 rounded-xl font-bold text-slate-500 cursor-not-allowed @error('personalForm.email') border-red-500 @enderror" placeholder="Email Siswa (Otomatis)">
                @error('personalForm.email') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>
</div>
