<div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Nilai & Akademik</h3>
        <p class="text-slate-500 font-medium mt-1">Input nilai rapor dan prestasi pendukung lainnya.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="p-6 bg-white border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Rata-rata Rapor</label>
            <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.rata_rata_rapor" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
        </div>
        <div class="p-6 bg-white border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA MTK</label>
            <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_mtk" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
        </div>
        <div class="p-6 bg-white border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA B.Indo</label>
            <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_bindo" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
        </div>
        <div class="p-6 bg-blue-600 border border-blue-500 rounded-2xl shadow-lg shadow-blue-100 space-y-3 text-white">
            <label class="text-[10px] font-extrabold text-blue-100 uppercase tracking-widest block">Total Skor Akhir</label>
            <div class="text-3xl font-black">{{ number_format($academicForm->grade_data['skor_akhir'], 2) }}</div>
        </div>
    </div>

    {{-- Tampilkan Info Jarak jika ada (Khusus Jalur Prestasi yang sudah ukur jarak) --}}
    @if($distance_measurement_id && $selected_measurement)
    <div class="mb-10 p-6 bg-emerald-50 border-2 border-emerald-100 rounded-2xl animate-in zoom-in-95 duration-300">
        <h4 class="text-xs font-black text-emerald-700 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Data Jarak Terintegrasi
        </h4>
        <div>
            <p class="text-2xl font-black text-slate-900">{{ number_format($selected_measurement->jarak_meter, 0, ',', '.') }} <span class="text-sm font-bold text-slate-400 uppercase">meter</span></p>
            <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest mt-1 italic text-xs">Data ini tersimpan sebagai cadangan validasi jika pendaftar melakukan pindah jalur.</p>
        </div>
    </div>
    @endif

    <div class="bg-slate-50 rounded-2xl border-2 border-slate-300 p-6 sm:p-8">
        <div class="flex items-center justify-between mb-8">
            <h4 class="text-lg font-extrabold text-slate-900 tracking-tight">Data Sertifikat / Prestasi</h4>
            <button type="button" wire:click="addAchievement" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-xl text-xs font-extrabold hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                TAMBAH PRESTASI
            </button>
        </div>

        <div class="space-y-4">
            @foreach($academicForm->achievements_data as $index => $achievement)
                <div class="bg-white p-6 rounded-2xl border-2 border-slate-300 shadow-sm relative group animate-in zoom-in-95 duration-300">
                    <button type="button" wire:click="removeAchievement({{ $index }})" class="absolute top-4 right-4 p-2 text-slate-300 hover:text-rose-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 pr-8">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Lomba / Prestasi</label>
                            <input type="text" wire:model="academicForm.achievements_data.{{ $index }}.nama_lomba" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: Juara 1 Karate">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Tingkat</label>
                            <select wire:model="academicForm.achievements_data.{{ $index }}.tingkat" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                <option value="Sekolah">Sekolah</option>
                                <option value="Kecamatan">Kecamatan</option>
                                <option value="Kabupaten">Kabupaten/Kota</option>
                                <option value="Provinsi">Provinsi</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Internasional">Internasional</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Tahun</label>
                            <input type="number" wire:model="academicForm.achievements_data.{{ $index }}.tahun" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Peringkat</label>
                            <select wire:model="academicForm.achievements_data.{{ $index }}.peringkat" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                <option value="Juara 1">Juara 1</option>
                                <option value="Juara 2">Juara 2</option>
                                <option value="Juara 3">Juara 3</option>
                                <option value="Harapan">Harapan</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Skor Tambahan</label>
                            <input type="number" wire:model.blur="academicForm.achievements_data.{{ $index }}.skor" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-blue-600 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
