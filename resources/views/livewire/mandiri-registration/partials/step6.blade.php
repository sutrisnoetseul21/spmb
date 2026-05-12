<!-- step6 -->
<div wire:key="step-6" class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    @if($selectedDasarSeleksi !== 'nilai')
        <div class="mb-8">
            <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Nilai & Akademik</h3>
            <p class="text-slate-500 font-medium mt-1">Input nilai rapor dan prestasi pendukung lainnya.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="p-6 bg-white border border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Rata-rata Rapor</label>
                <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.rata_rata_rapor" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
            </div>
            <div class="p-6 bg-white border border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA MTK</label>
                <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_mtk" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
            </div>
            <div class="p-6 bg-white border border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA B.Indo</label>
                <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_bindo" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
            </div>
            <div class="p-6 bg-blue-600 border border-blue-500 rounded-2xl shadow-lg shadow-blue-100 space-y-3">
                <label class="text-[10px] font-extrabold text-blue-100 uppercase tracking-widest block">Total Skor Akhir</label>
                <div class="text-3xl font-black text-white">{{ number_format($academicForm->grade_data['skor_akhir'], 2) }}</div>
            </div>
        </div>

        <div class="bg-slate-50 rounded-2xl border border-2 border-slate-300 p-6 sm:p-8">
            <div class="flex items-center justify-between mb-8">
                <h4 class="text-lg font-extrabold text-slate-900 tracking-tight">Data Prestasi</h4>
                <button type="button" wire:click="addAchievement" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-xl text-xs font-extrabold hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    TAMBAH PRESTASI
                </button>
            </div>

            <div class="space-y-4">
                @foreach($academicForm->achievements_data as $index => $achievement)
                    <div class="bg-white p-6 rounded-2xl border border-2 border-slate-300 shadow-sm relative group animate-in zoom-in-95 duration-300">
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

                @if(empty($academicForm->achievements_data))
                    <div class="p-12 border-2 border-dashed border-2 border-slate-300 rounded-2xl text-center">
                        <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4 text-slate-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        </div>
                        <h5 class="text-slate-900 font-extrabold">Tidak ada data prestasi</h5>
                        <p class="text-slate-500 text-sm mt-1">Siswa tidak memiliki prestasi atau belum diinput.</p>
                    </div>
                @endif
            </div>
        </div>
    @else
        {{-- Fallback: jika jalur nilai --}}
        <div class="animate-in fade-in slide-in-from-bottom-4 duration-500 text-center py-16">
            <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h3 class="text-xl font-extrabold text-slate-900 mb-2">Data Nilai Sudah Diisi di Langkah 1</h3>
            <p class="text-slate-500 font-medium mb-6">Karena Anda memilih jalur Prestasi/Nilai, data akademik sudah dimasukkan pada langkah Jalur Pendaftaran.</p>
            <p class="text-sm font-bold text-emerald-600">Silakan klik <strong>Selanjutnya</strong> untuk melanjutkan ke Unggah Berkas.</p>
        </div>
    @endif
</div>
