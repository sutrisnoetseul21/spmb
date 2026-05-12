<!-- step5 -->
<div wire:key="step-5" class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Periodik</h3>
        <p class="text-slate-500 font-medium mt-1">Lengkapi data kesehatan dan informasi jarak tempat tinggal siswa.</p>
    </div>

    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Tinggi Badan (cm)</label>
                <input type="number" wire:model="periodicForm.tinggi_badan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 160">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Berat Badan (kg)</label>
                <input type="number" wire:model="periodicForm.berat_badan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 50">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Lingkar Kepala (cm)</label>
                <input type="number" wire:model="periodicForm.lingkar_kepala" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 55">
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @if($selectedDasarSeleksi !== 'jarak')
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Jarak ke Sekolah (meter)</label>
                <input type="number" wire:model="periodicForm.jarak_sekolah_meter" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 1500 (untuk 1.5 km)">
            </div>
            @endif
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Waktu Tempuh (menit)</label>
                <input type="number" wire:model="periodicForm.waktu_tempuh_menit" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 15">
            </div>
        </div>
    </div>
</div>
