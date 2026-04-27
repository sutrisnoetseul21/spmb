@php
    $user = auth()->user();
    $isSuperAdmin = $user->school_info_id === null;
    $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
@endphp

@if($isSuperAdmin)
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

<div style="min-width: 200px;">
    <x-filament::input.wrapper>
        <x-filament::input.select wire:model.live="tableFilters.admission_path_id.value">
            <option value="">Semua Jalur</option>
            @php
                $selectedSchoolId = $isSuperAdmin
                    ? ($this->tableFilters['school_info_id']['value'] ?? null)
                    : $user->school_info_id;

                $query = \App\Models\AdmissionPath::where('status', true);

                if ($selectedSchoolId) {
                    $query->where('school_info_id', $selectedSchoolId);
                }

                if ($activeYear) {
                    $query->where('academic_year_id', $activeYear->id);
                }

                $paths = $query->get();
            @endphp
            @foreach($paths as $path)
                <option value="{{ $path->id }}">{{ $path->nama }}</option>
            @endforeach
        </x-filament::input.select>
    </x-filament::input.wrapper>
</div>
