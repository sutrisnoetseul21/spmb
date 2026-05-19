{{--
  Reusable file card for existing (saved) documents in Verification mode.
  Required variables:
    $docRecord  - StudentDocument model instance
    $label      - Human-readable label (string)
    $isEditing  - bool, whether edit mode is active
--}}
@php
    $fileUrl   = $docRecord ? \Illuminate\Support\Facades\Storage::url($docRecord->file_path) : null;
    $ext       = $docRecord ? strtolower(pathinfo($docRecord->file_path, PATHINFO_EXTENSION)) : null;
    $isImage   = in_array($ext, ['jpg', 'jpeg', 'png', 'webp']);
    $isPdf     = $ext === 'pdf';
    $alpineType = $isImage ? 'image' : 'pdf';
    $filename  = $docRecord ? basename($docRecord->file_path) : null;
    $docId     = $docRecord?->id;
@endphp

<div class="p-4 bg-slate-50 border-2 border-slate-200 rounded-2xl space-y-3">
    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $label }}</p>

    @if($docRecord)
        <div class="flex items-center justify-between gap-3">
            {{-- Thumbnail / Icon --}}
            <div class="flex items-center gap-3 overflow-hidden flex-1 cursor-pointer"
                 @click="showPreview=true; previewUrl='{{ $fileUrl }}'; previewType='{{ $alpineType }}'">
                @if($isImage)
                    <div class="w-14 h-14 rounded-xl overflow-hidden border-2 border-slate-200 bg-white flex-shrink-0 shadow-sm">
                        <img src="{{ $fileUrl }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="w-14 h-14 rounded-xl bg-blue-50 border-2 border-blue-100 flex items-center justify-center flex-shrink-0 text-blue-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    </div>
                @endif
                <div class="overflow-hidden">
                    <p class="text-xs font-black text-slate-800 truncate max-w-[160px]" title="{{ $filename }}">{{ $filename }}</p>
                    <span class="inline-flex items-center gap-1 mt-0.5 text-[9px] font-black text-emerald-600 uppercase tracking-wider">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                        Tersimpan
                    </span>
                </div>
            </div>
            {{-- Action buttons --}}
            <div class="flex items-center gap-1.5 flex-shrink-0">
                {{-- Lihat --}}
                <button type="button"
                    @click="showPreview=true; previewUrl='{{ $fileUrl }}'; previewType='{{ $alpineType }}'"
                    class="p-2 bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white rounded-xl transition-all" title="Lihat">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </button>
                @if($isEditing)
                    {{-- Hapus --}}
                    <button type="button" wire:click="deleteStudentDoc({{ $docId }})"
                        wire:confirm="Yakin hapus berkas ini? Tindakan ini tidak dapat dibatalkan."
                        class="p-2 bg-rose-50 hover:bg-rose-600 text-rose-500 hover:text-white rounded-xl transition-all" title="Hapus">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                    </button>
                @endif
            </div>
        </div>
        {{-- Replace file input (edit mode) --}}
        @if($isEditing)
        <div x-data="{ showReplace: false }" class="border-t border-slate-100 pt-3">
            <button type="button" @click="showReplace=!showReplace"
                class="text-[10px] font-black text-blue-600 hover:text-blue-800 uppercase tracking-widest flex items-center gap-1 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                Ganti File
            </button>
            <div x-show="showReplace" x-transition class="mt-2 space-y-2">
                <input type="file" wire:model="replaceFile" accept=".jpg,.jpeg,.png,.pdf"
                    class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-[10px] file:font-black file:bg-amber-100 file:text-amber-700 hover:file:bg-amber-600 hover:file:text-white transition-all cursor-pointer">
                <div wire:loading wire:target="replaceFile" class="text-[10px] font-bold text-blue-500 flex items-center gap-1">
                    <svg class="animate-spin w-3 h-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    Mengunggah...
                </div>
                @if($replaceFile)
                <button type="button" wire:click="replaceStudentDoc({{ $docId }})"
                    class="w-full py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                    ✓ Simpan Pengganti
                </button>
                @endif
                @error('replaceFile') <p class="text-[10px] font-bold text-rose-500">{{ $message }}</p> @enderror
            </div>
        </div>
        @endif
    @else
        <div class="py-4 text-center text-xs font-bold text-slate-400 border-2 border-dashed border-slate-200 rounded-xl">
            Belum ada berkas yang diupload
        </div>
    @endif
</div>
