<div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-6 flex items-start justify-between">
        <div>
            <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Periodik</h3>
            <p class="text-slate-500 font-medium mt-1">Periksa dan edit data periodik peserta.</p>
        </div>
        @if(!$isEditing)
            <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl border border-slate-200">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Mode Lihat
            </span>
        @endif
    </div>

    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Periodik</h3>
        <p class="text-slate-500 font-medium mt-1">Lengkapi data kesehatan dan informasi jarak tempat tinggal siswa.</p>
    </div>

    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Tinggi Badan (cm)</label>
                <input type="number" wire:model="periodicForm.tinggi_badan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 160" @disabled(!$isEditing)>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Berat Badan (kg)</label>
                <input type="number" wire:model="periodicForm.berat_badan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 50" @disabled(!$isEditing)>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Lingkar Kepala (cm)</label>
                <input type="number" wire:model="periodicForm.lingkar_kepala" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 55" @disabled(!$isEditing)>
            </div>
        </div>
        
        {{-- Input jarak disembunyikan agar tidak diisi sembarangan (Sudah terintegrasi di Step 1) --}}
        <input type="hidden" wire:model="periodicForm.jarak_sekolah_meter">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Waktu Tempuh (menit)</label>
                <input type="number" wire:model="periodicForm.waktu_tempuh_menit" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 15" @disabled(!$isEditing)>
            </div>
        </div>
    </div>
</div>
