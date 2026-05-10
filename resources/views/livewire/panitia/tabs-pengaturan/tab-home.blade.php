<div class="p-8 space-y-8" wire:key="tab-home">
    <div class="space-y-6">
        <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
            <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
            Running Text (Marquee)
        </h4>
        <textarea wire:model="home_marquee_text" rows="3" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all" placeholder="Teks yang berjalan di halaman depan..."></textarea>
    </div>

    <div class="space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
            <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                Slider Hero
            </h4>
            <button wire:click="addSlide" class="px-4 py-2 bg-blue-50 text-blue-600 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-blue-100 transition-all">+ Tambah Slide</button>
        </div>
        
        <div class="space-y-6">
            @foreach($home_hero_slides as $index => $slide)
            <div class="bg-slate-50 p-6 rounded-3xl border-2 border-slate-200 relative group" wire:key="slide-{{ $index }}">
                <button wire:click="removeSlide({{ $index }})" class="absolute -top-3 -right-3 w-8 h-8 bg-rose-500 text-white rounded-full flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-all z-10">×</button>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="space-y-4">
                        <div class="w-full aspect-video bg-white rounded-2xl overflow-hidden border-2 border-slate-200 shadow-inner relative">
                            @if(isset($temp_slide_images[$index]))
                                <img src="{{ $temp_slide_images[$index]->temporaryUrl() }}" class="w-full h-full object-cover">
                            @elseif($slide['image'])
                                <img src="{{ asset('storage/' . $slide['image']) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300 font-black text-[10px] uppercase">No Image</div>
                            @endif
                        </div>
                        <input type="file" wire:model="temp_slide_images.{{ $index }}" class="block w-full text-[9px] text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[9px] file:font-black file:uppercase file:bg-blue-50 file:text-blue-700">
                    </div>
                    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Welcome Text</label>
                            <input type="text" wire:model="home_hero_slides.{{ $index }}.welcome_text" class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">School Name</label>
                            <input type="text" wire:model="home_hero_slides.{{ $index }}.school_name" class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                        </div>
                        <div class="md:col-span-2 space-y-1">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Main Title</label>
                            <input type="text" wire:model="home_hero_slides.{{ $index }}.main_title" class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                        </div>
                        <div class="md:col-span-2 space-y-1">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Subtitle</label>
                            <input type="text" wire:model="home_hero_slides.{{ $index }}.subtitle" class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6 border-t border-slate-100">
        <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200 space-y-4">
            <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-2">Konfigurasi Tombol Hero 1</p>
            <div class="space-y-3">
                <input type="text" wire:model="home_hero_btn1_text" placeholder="Teks Tombol" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                <input type="text" wire:model="home_hero_btn1_link" placeholder="Link (misal: /informasi)" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
            </div>
        </div>
        <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200 space-y-4">
            <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-2">Konfigurasi Tombol Hero 2</p>
            <div class="space-y-3">
                <input type="text" wire:model="home_hero_btn2_text" placeholder="Teks Tombol" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
                <input type="text" wire:model="home_hero_btn2_link" placeholder="Link" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs">
            </div>
        </div>
    </div>

    <div class="pt-6">
        <button wire:click="saveHome" class="w-full sm:w-auto px-10 py-4 bg-[#0f5bd7] text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-200 active:scale-95 transition-all">
            Simpan Perubahan Tampilan
        </button>
    </div>
</div>
