@props([
    'model',
    'id' => null,
    'accept' => '.jpg,.jpeg,.png,.pdf',
    'maxSizeMb' => 'null',
    'class' => 'w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-600 hover:file:text-white transition-all cursor-pointer'
])

<div x-data="clientUploader({ model: '{{ $model }}', maxSizeMb: {{ $maxSizeMb }} })">
    <input type="file" 
        @change="handleFileChange($event)" 
        @if($id) id="{{ $id }}" @endif
        accept="{{ $accept }}"
        class="{{ $class }}">
    <div x-show="isCompressing" class="mt-2 text-[10px] font-bold text-amber-500 flex items-center gap-1" x-cloak>
        <svg class="animate-spin w-3 h-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
        Mengompresi (<span x-text="compressionProgress"></span>%)...
    </div>
    <div x-show="isUploading" class="mt-2 text-[10px] font-bold text-blue-500 flex items-center gap-1" x-cloak>
        <svg class="animate-spin w-3 h-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
        Mengunggah (<span x-text="uploadProgress"></span>%)...
    </div>
    <div x-show="errorMsg" class="mt-1 text-[10px] font-bold text-rose-500" x-cloak><span x-text="errorMsg"></span></div>
</div>
