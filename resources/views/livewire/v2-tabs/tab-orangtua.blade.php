@php
    $pendidikanOptions = [''=>'Pilih','Tidak Sekolah'=>'Tidak Sekolah','SD'=>'SD','SMP'=>'SMP','SMA'=>'SMA','D1'=>'D1','D2'=>'D2','D3'=>'D3','S1'=>'S1','S2'=>'S2','S3'=>'S3'];
    $penghasilanOptions = [''=>'Pilih','<500k'=>'< 500rb','500k-1m'=>'500rb-1jt','1m-2m'=>'1jt-2jt','>2m'=>'> 2jt'];
@endphp
<div x-cloak x-show="activeTab === 'orangtua'" x-transition.opacity.duration.250ms class="space-y-8">
    <div class="rounded-[1.6rem] border border-slate-200 bg-slate-50/60 p-5">
        <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-400">Section 04</div>
        <h3 class="mt-2 text-2xl font-black tracking-tight text-slate-950">Data Orang Tua & Wali</h3>
    </div>

    {{-- AYAH --}}
    <div class="p-5 bg-blue-50/50 rounded-[1.5rem] border border-blue-100">
        <h4 class="text-xs font-extrabold text-blue-600 uppercase tracking-widest mb-5 flex items-center gap-2">
            <span class="w-2 h-2 bg-blue-600 rounded-full"></span> Ayah Kandung
        </h4>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="{{ $fs }}"><label class="{{ $lb }}">Nama Ayah</label><input type="text" wire:model="data.parent_data.nama_ayah" @disabled($readonly) class="{{ $ic }}"></div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">NIK Ayah</label><input type="text" wire:model="data.parent_data.nik_ayah" @disabled($readonly) class="{{ $ic }}"></div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">Tahun Lahir</label><input type="number" wire:model="data.parent_data.tahun_lahir_ayah" @disabled($readonly) class="{{ $ic }}"></div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">Pendidikan</label>
                <select wire:model="data.parent_data.pendidikan_ayah" @disabled($readonly) class="{{ $ic }}">@foreach($pendidikanOptions as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select>
            </div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">Pekerjaan</label><input type="text" wire:model="data.parent_data.pekerjaan_ayah" @disabled($readonly) class="{{ $ic }}"></div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">Penghasilan</label>
                <select wire:model="data.parent_data.penghasilan_ayah" @disabled($readonly) class="{{ $ic }}">@foreach($penghasilanOptions as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select>
            </div>
        </div>
    </div>

    {{-- IBU --}}
    <div class="p-5 bg-pink-50/50 rounded-[1.5rem] border border-pink-100">
        <h4 class="text-xs font-extrabold text-pink-600 uppercase tracking-widest mb-5 flex items-center gap-2">
            <span class="w-2 h-2 bg-pink-600 rounded-full"></span> Ibu Kandung
        </h4>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="{{ $fs }}"><label class="{{ $lb }}">Nama Ibu</label><input type="text" wire:model="data.parent_data.nama_ibu" @disabled($readonly) class="{{ $ic }}"></div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">NIK Ibu</label><input type="text" wire:model="data.parent_data.nik_ibu" @disabled($readonly) class="{{ $ic }}"></div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">Tahun Lahir</label><input type="number" wire:model="data.parent_data.tahun_lahir_ibu" @disabled($readonly) class="{{ $ic }}"></div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">Pendidikan</label>
                <select wire:model="data.parent_data.pendidikan_ibu" @disabled($readonly) class="{{ $ic }}">@foreach($pendidikanOptions as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select>
            </div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">Pekerjaan</label><input type="text" wire:model="data.parent_data.pekerjaan_ibu" @disabled($readonly) class="{{ $ic }}"></div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">Penghasilan</label>
                <select wire:model="data.parent_data.penghasilan_ibu" @disabled($readonly) class="{{ $ic }}">@foreach($penghasilanOptions as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select>
            </div>
        </div>
    </div>

    {{-- WALI --}}
    <div class="p-5 bg-slate-50 rounded-[1.5rem] border-2 border-dashed border-slate-300">
        <h4 class="text-xs font-extrabold text-slate-500 uppercase tracking-widest mb-5 flex items-center gap-2">
            <span class="w-2 h-2 bg-slate-400 rounded-full"></span> Data Wali (Opsional)
        </h4>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="{{ $fs }}"><label class="{{ $lb }}">Nama Wali</label><input type="text" wire:model="data.parent_data.nama_wali" @disabled($readonly) class="{{ $ic }}"></div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">NIK Wali</label><input type="text" wire:model="data.parent_data.nik_wali" @disabled($readonly) class="{{ $ic }}"></div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">Tahun Lahir</label><input type="number" wire:model="data.parent_data.tahun_lahir_wali" @disabled($readonly) class="{{ $ic }}"></div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">Pendidikan</label>
                <select wire:model="data.parent_data.pendidikan_wali" @disabled($readonly) class="{{ $ic }}">@foreach($pendidikanOptions as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select>
            </div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">Pekerjaan</label><input type="text" wire:model="data.parent_data.pekerjaan_wali" @disabled($readonly) class="{{ $ic }}"></div>
            <div class="{{ $fs }}"><label class="{{ $lb }}">Penghasilan</label>
                <select wire:model="data.parent_data.penghasilan_wali" @disabled($readonly) class="{{ $ic }}">@foreach($penghasilanOptions as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select>
            </div>
        </div>
    </div>

    @if(!$readonly)
        <div class="flex justify-end border-t border-slate-100 pt-6">
            <button wire:click="saveSection('orangtua')" class="{{ $sb }}">Simpan Orang Tua</button>
        </div>
    @endif
</div>
