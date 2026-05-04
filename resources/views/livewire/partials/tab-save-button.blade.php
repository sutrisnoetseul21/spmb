@if(!$readonly)
<div class="flex justify-end mt-8 pt-6 border-t border-slate-100">
    <button 
        type="button"
        wire:click="saveSection('{{ $section }}')"
        wire:loading.attr="disabled"
        class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-black rounded-xl shadow-lg shadow-blue-200 transition-all active:scale-95 disabled:opacity-70 disabled:cursor-wait"
    >
        <span wire:loading.remove wire:target="saveSection('{{ $section }}')">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </span>
        <span wire:loading wire:target="saveSection('{{ $section }}')">
            <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        </span>
        SIMPAN BAGIAN {{ strtoupper(str_replace('_', ' ', $section)) }}
    </button>
</div>
@endif
