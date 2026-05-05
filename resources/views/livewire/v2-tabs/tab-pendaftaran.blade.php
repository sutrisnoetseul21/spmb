<div x-show="activeTab === 'pendaftaran'" x-transition.opacity.duration.250ms class="space-y-8">
    <div class="flex flex-col gap-4 rounded-[1.6rem] border border-slate-200 bg-slate-50/60 p-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-400">Section 01</div>
            <h3 class="mt-2 text-2xl font-black tracking-tight text-slate-950">Informasi Pendaftaran</h3>
        </div>
        <div class="rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600">
            Sekolah asal: <span class="font-black text-slate-900">{{ $selectedSchoolOrigin }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Sekolah Tujuan</label>
            <input type="text" value="{{ $data['school_info_name_display'] ?? '-' }}" disabled class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Tahun Pelajaran</label>
            <input type="text" value="{{ $data['academic_year_name_display'] ?? '-' }}" disabled class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Jalur Pendaftaran</label>
            <select wire:model="data.admission_path_id" @disabled($readonly) class="{{ $ic }}">
                <option value="">Pilih Jalur</option>
                @foreach($admissionPaths as $path)
                    <option value="{{ $path->id }}">{{ $path->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Sekolah Asal</label>
            <select wire:model="data.school_of_origin_id" @disabled($readonly) class="{{ $ic }}">
                <option value="">Pilih Sekolah</option>
                @foreach($schoolsOfOrigin as $school)
                    <option value="{{ $school->id }}">{{ $school->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">No Pendaftaran</label>
            <input type="text" wire:model="data.no_pendaftaran" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Tanggal Mendaftar</label>
            <input type="date" wire:model="data.tanggal_mendaftar" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Status Pendaftaran</label>
            <select wire:model="data.status_seleksi" @disabled($readonly) class="{{ $ic }}">
                <option value="draft">Draft</option>
                <option value="verified">Verifikasi</option>
                <option value="accepted">Diterima</option>
                <option value="rejected">Ditolak</option>
            </select>
        </div>
    </div>

    @if(!$readonly)
        <div class="flex justify-end border-t border-slate-100 pt-6">
            <button wire:click="saveSection('pendaftaran')" class="{{ $sb }}">Simpan Pendaftaran</button>
        </div>
    @endif
</div>
