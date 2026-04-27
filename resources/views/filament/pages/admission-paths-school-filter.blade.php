@if(auth()->user()->school_info_id === null)
<div style="min-width: 220px;">
    <x-filament::input.wrapper>
        <x-filament::input.select wire:model.live="tableFilters.school_info_id.value">
            <option value="">Semua Sekolah</option>
            @foreach(\App\Models\SchoolInfo::orderBy('nama_sekolah')->get() as $school)
                <option value="{{ $school->id }}">{{ $school->nama_sekolah }}</option>
            @endforeach
        </x-filament::input.select>
    </x-filament::input.wrapper>
</div>
@endif
