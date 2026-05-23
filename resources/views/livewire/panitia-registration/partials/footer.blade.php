<div class="px-6 py-8 sm:px-10 lg:px-12 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-4">
    @if($currentStep > 1)
        <button wire:click="prevStep" class="group flex items-center gap-3 px-6 py-3.5 bg-white border border-2 border-slate-300 rounded-2xl font-extrabold text-slate-600 hover:border-blue-400 hover:text-blue-600 shadow-sm transition-all active:scale-95">
            <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Sebelumnya
        </button>
    @else
        <div></div>
    @endif

    @if($currentStep < $totalSteps)
        <button wire:click="nextStep" 
                @if(
                    $currentStep == 1 && 
                    (
                        (
                            in_array($selectedDasarSeleksi, ['jarak', 'nilai']) && 
                            (
                                $has_measured_distance === null || 
                                ($has_measured_distance === true && !$distance_measurement_id) ||
                                ($has_measured_distance === false && $selectedDasarSeleksi === 'jarak' && !$temp_jarak_meter)
                            )
                        ) ||
                        (
                            $selectedDasarSeleksi === 'nilai' && 
                            (
                                empty($academicForm->grade_data['rata_rata_rapor']) || (float)$academicForm->grade_data['rata_rata_rapor'] <= 0 ||
                                empty($academicForm->grade_data['nilai_tka_mtk']) || (float)$academicForm->grade_data['nilai_tka_mtk'] <= 0 ||
                                empty($academicForm->grade_data['nilai_tka_bindo']) || (float)$academicForm->grade_data['nilai_tka_bindo'] <= 0
                            )
                        )
                    )
                ) 
                    disabled 
                @endif
                class="group flex items-center gap-3 px-8 py-3.5 bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] text-white rounded-2xl font-extrabold hover:brightness-110 shadow-xl shadow-blue-200 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
            Selanjutnya
            <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
    @else
        <button wire:click="confirmSave" wire:loading.attr="disabled" wire:target="confirmSave" class="group flex items-center gap-3 px-10 py-3.5 bg-emerald-500 text-white rounded-2xl font-black hover:bg-emerald-600 shadow-xl shadow-emerald-200 transition-all active:scale-95 disabled:opacity-50">
            <span wire:loading.remove wire:target="confirmSave">SIMPAN PENDAFTARAN</span>
            <span wire:loading wire:target="confirmSave" class="flex items-center gap-2">
                <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                MEMPROSES...
            </span>
        </button>
    @endif
</div>
