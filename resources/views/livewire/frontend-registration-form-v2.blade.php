@php
    $tabs = [
        ['key' => 'pendaftaran', 'step' => '01', 'label' => 'Pendaftaran'],
        ['key' => 'identitas', 'step' => '02', 'label' => 'Identitas'],
        ['key' => 'keluarga', 'step' => '03', 'label' => 'Keluarga'],
        ['key' => 'akademik', 'step' => '04', 'label' => 'Akademik'],
        ['key' => 'berkas', 'step' => '05', 'label' => 'Berkas'],
    ];

    $statusPalette = [
        'draft' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200',
        'verified' => 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
        'accepted' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200',
        'rejected' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-200',
    ];

    $statusLabel = [
        'draft' => 'Draft',
        'verified' => 'Terverifikasi',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
    ];

    $selectedPath = collect($admissionPaths)->firstWhere('id', $data['admission_path_id'] ?? null)?->nama ?? '-';
    $selectedSchoolOrigin = collect($schoolsOfOrigin)->firstWhere('id', $data['school_of_origin_id'] ?? null)?->nama ?? '-';
    $currentStatus = $data['status_seleksi'] ?? 'draft';

    $fieldShellClass = 'rounded-[1.5rem] border border-slate-200/80 bg-slate-50/80 p-4';
    $labelClass = 'mb-2 block text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400';
    $inputClass = 'w-full rounded-[1.1rem] border border-slate-200 bg-white px-4 py-3.5 text-sm font-semibold text-slate-800 transition duration-200 focus:border-slate-900 focus:outline-none focus:ring-4 focus:ring-slate-900/5 disabled:cursor-default disabled:border-slate-200 disabled:bg-white disabled:text-slate-800 disabled:opacity-100';
    $saveButtonClass = 'inline-flex items-center justify-center rounded-[1.15rem] bg-slate-950 px-6 py-3.5 text-sm font-black uppercase tracking-[0.18em] text-white transition hover:bg-slate-800 active:translate-y-0';
@endphp

<div x-data="{ activeTab: @entangle('activeTab') }" class="mx-auto max-w-6xl px-4 pb-8 sm:px-6 lg:px-0">
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed right-6 top-6 z-[100] flex items-center gap-3 rounded-[1.5rem] bg-emerald-500 px-5 py-4 text-sm font-bold text-white shadow-2xl shadow-emerald-300/40">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/20 text-xs font-black">OK</span>
            {{ session('success') }}
        </div>
    @endif

    <section class="relative mb-5 overflow-hidden rounded-[2rem] border border-white/20 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.18),transparent_32%),linear-gradient(135deg,#0f5bd7,#1497de_58%,#14b8a6)] p-4 text-white shadow-[0_35px_90px_-55px_rgba(20,151,222,0.65)] sm:p-5">
        <div class="relative z-10 grid gap-3 xl:grid-cols-[1.7fr_repeat(3,minmax(0,1fr))]">
            <div class="rounded-[1.5rem] border border-white/20 bg-white/[0.10] p-5 backdrop-blur-sm">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.14] px-3 py-1.5 text-[11px] font-black uppercase tracking-[0.28em] text-white">
                    {{ $readonly ? 'Mode View' : 'Mode Edit' }}
                </div>
                <h2 class="mt-4 text-2xl font-black tracking-tight text-white">{{ $data['nama_lengkap'] ?? 'Peserta Didik' }}</h2>
                <p class="mt-2 text-sm font-medium leading-7 text-blue-50/85">
                    Ringkasan singkat untuk membaca data peserta dengan lebih cepat.
                </p>
            </div>
            <div class="rounded-[1.5rem] border border-white/20 bg-white/[0.10] p-4 backdrop-blur-sm">
                <div class="text-[10px] font-black uppercase tracking-[0.24em] text-blue-100/75">No Pendaftaran</div>
                <div class="mt-3 text-sm font-extrabold text-white">{{ $data['no_pendaftaran'] ?? '-' }}</div>
            </div>
            <div class="rounded-[1.5rem] border border-white/20 bg-white/[0.10] p-4 backdrop-blur-sm">
                <div class="text-[10px] font-black uppercase tracking-[0.24em] text-blue-100/75">Jalur</div>
                <div class="mt-3 text-sm font-extrabold text-white">{{ $selectedPath }}</div>
            </div>
            <div class="rounded-[1.5rem] border border-white/20 bg-white/[0.10] p-4 backdrop-blur-sm">
                <div class="text-[10px] font-black uppercase tracking-[0.24em] text-blue-100/75">Status</div>
                <div class="mt-3">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-black uppercase tracking-[0.2em] {{ $statusPalette[$currentStatus] ?? $statusPalette['draft'] }}">
                        {{ $statusLabel[$currentStatus] ?? ucfirst($currentStatus) }}
                    </span>
                </div>
            </div>
        </div>
    </section>

    <section class="rounded-[1.75rem] border border-slate-200/80 bg-white/90 p-2.5 shadow-[0_24px_70px_-60px_rgba(15,23,42,0.55)] backdrop-blur sm:p-3">
        <div class="flex gap-3 overflow-x-auto pb-2">
            @foreach($tabs as $tab)
                <button
                    type="button"
                    @click="activeTab = '{{ $tab['key'] }}'"
                    :class="activeTab === '{{ $tab['key'] }}'
                        ? 'border-slate-950 bg-slate-950 text-white'
                        : 'border-transparent bg-transparent text-slate-500 hover:bg-slate-50 hover:text-slate-900'"
                    class="group min-w-[160px] flex-1 rounded-[1.25rem] border px-4 py-3.5 text-left transition duration-200"
                >
                    <div class="flex items-center gap-3">
                        <span
                            :class="activeTab === '{{ $tab['key'] }}' ? 'bg-white/10 text-white' : 'bg-slate-100 text-slate-500'"
                            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-[11px] font-black tracking-[0.18em]"
                        >
                            {{ $tab['step'] }}
                        </span>
                        <div class="min-w-0 text-sm font-black tracking-tight">{{ $tab['label'] }}</div>
                    </div>
                </button>
            @endforeach
        </div>
    </section>

    <section class="mt-6 rounded-[2rem] border border-slate-200/70 bg-white p-4 shadow-[0_26px_80px_-62px_rgba(15,23,42,0.45)] sm:p-6 lg:p-8">
        <div
            x-show="activeTab === 'pendaftaran'"
            x-transition.opacity.duration.250ms
            class="space-y-8"
        >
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
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Sekolah Tujuan</label>
                    <input type="text" value="{{ $data['school_info_name_display'] }}" disabled class="{{ $inputClass }}">
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Tahun Pelajaran</label>
                    <input type="text" value="{{ $data['academic_year_name_display'] }}" disabled class="{{ $inputClass }}">
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Jalur Pendaftaran</label>
                    <select wire:model="data.admission_path_id" @disabled($readonly) class="{{ $inputClass }}">
                        <option value="">Pilih Jalur</option>
                        @foreach($admissionPaths as $path)
                            <option value="{{ $path->id }}">{{ $path->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Sekolah Asal</label>
                    <select wire:model="data.school_of_origin_id" @disabled($readonly) class="{{ $inputClass }}">
                        <option value="">Pilih Sekolah</option>
                        @foreach($schoolsOfOrigin as $school)
                            <option value="{{ $school->id }}">{{ $school->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">No Pendaftaran</label>
                    <input type="text" wire:model="data.no_pendaftaran" @disabled($readonly) class="{{ $inputClass }}">
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Status Pendaftaran</label>
                    <select wire:model="data.status_seleksi" @disabled($readonly) class="{{ $inputClass }}">
                        <option value="draft">Draft</option>
                        <option value="verified">Verifikasi</option>
                        <option value="accepted">Diterima</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>
            </div>

            @if(!$readonly)
                <div class="flex justify-end border-t border-slate-100 pt-6">
                    <button wire:click="saveSection('pendaftaran')" class="{{ $saveButtonClass }}">
                        Simpan Pendaftaran
                    </button>
                </div>
            @endif
        </div>

        <div
            x-cloak
            x-show="activeTab === 'identitas'"
            x-transition.opacity.duration.250ms
            class="space-y-8"
        >
            <div class="flex flex-col gap-4 rounded-[1.6rem] border border-slate-200 bg-slate-50/60 p-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-400">Section 02</div>
                    <h3 class="mt-2 text-2xl font-black tracking-tight text-slate-950">Identitas Diri</h3>
                </div>
                <div class="rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600">
                    NISN: <span class="font-black text-slate-900">{{ $data['nisn'] ?? '-' }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Nama Lengkap</label>
                    <input type="text" wire:model="data.nama_lengkap" @disabled($readonly) class="{{ $inputClass }}">
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">NISN</label>
                    <input type="text" wire:model="data.nisn" @disabled($readonly) maxlength="10" class="{{ $inputClass }}">
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">NIK</label>
                    <input type="text" wire:model="data.nik" @disabled($readonly) maxlength="16" class="{{ $inputClass }}">
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Jenis Kelamin</label>
                    <select wire:model="data.jenis_kelamin" @disabled($readonly) class="{{ $inputClass }}">
                        <option value="">Pilih</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Tempat Lahir</label>
                    <input type="text" wire:model="data.tempat_lahir" @disabled($readonly) class="{{ $inputClass }}">
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Tanggal Lahir</label>
                    <input type="date" wire:model="data.tanggal_lahir" @disabled($readonly) class="{{ $inputClass }}">
                </div>
            </div>

            @if(!$readonly)
                <div class="flex justify-end border-t border-slate-100 pt-6">
                    <button wire:click="saveSection('identitas')" class="{{ $saveButtonClass }}">
                        Simpan Identitas
                    </button>
                </div>
            @endif
        </div>

        <div
            x-cloak
            x-show="activeTab === 'keluarga'"
            x-transition.opacity.duration.250ms
            class="space-y-8"
        >
            <div class="flex flex-col gap-4 rounded-[1.6rem] border border-slate-200 bg-slate-50/60 p-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-400">Section 03</div>
                    <h3 class="mt-2 text-2xl font-black tracking-tight text-slate-950">Keluarga dan Orang Tua</h3>
                </div>
                <div class="rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600">
                    Kontak ortu: <span class="font-black text-slate-900">{{ $data['no_hp_ortu'] ?? '-' }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="md:col-span-2 {{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Alamat Lengkap</label>
                    <input type="text" wire:model="data.alamat_jalan" @disabled($readonly) class="{{ $inputClass }}">
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Nama Ayah</label>
                    <input type="text" wire:model="data.parent_data.nama_ayah" @disabled($readonly) class="{{ $inputClass }}">
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Nama Ibu</label>
                    <input type="text" wire:model="data.parent_data.nama_ibu" @disabled($readonly) class="{{ $inputClass }}">
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">No HP Ortu</label>
                    <input type="text" wire:model="data.no_hp_ortu" @disabled($readonly) class="{{ $inputClass }}">
                </div>
            </div>

            @if(!$readonly)
                <div class="flex justify-end border-t border-slate-100 pt-6">
                    <button wire:click="saveSection('keluarga')" class="{{ $saveButtonClass }}">
                        Simpan Keluarga
                    </button>
                </div>
            @endif
        </div>

        <div
            x-cloak
            x-show="activeTab === 'akademik'"
            x-transition.opacity.duration.250ms
            class="space-y-8"
        >
            <div class="flex flex-col gap-4 rounded-[1.6rem] border border-slate-200 bg-slate-50/60 p-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-400">Section 04</div>
                    <h3 class="mt-2 text-2xl font-black tracking-tight text-slate-950">Akademik dan Nilai</h3>
                </div>
                <div class="rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600">
                    Rata-rata: <span class="font-black text-slate-900">{{ $data['grade_data']['rata_rata_rapor'] ?? '-' }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Rata-rata Rapor</label>
                    <input type="number" step="0.01" wire:model="data.grade_data.rata_rata_rapor" @disabled($readonly) class="{{ $inputClass }}">
                </div>
                <div class="{{ $fieldShellClass }}">
                    <label class="{{ $labelClass }}">Nilai TKA</label>
                    <input type="number" step="0.01" wire:model="data.grade_data.nilai_tka" @disabled($readonly) class="{{ $inputClass }}">
                </div>
            </div>

            @if(!$readonly)
                <div class="flex justify-end border-t border-slate-100 pt-6">
                    <button wire:click="saveSection('akademik')" class="{{ $saveButtonClass }}">
                        Simpan Akademik
                    </button>
                </div>
            @endif
        </div>

        <div
            x-cloak
            x-show="activeTab === 'berkas'"
            x-transition.opacity.duration.250ms
            class="space-y-8"
        >
            <div class="flex flex-col gap-4 rounded-[1.6rem] border border-slate-200 bg-slate-50/60 p-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-400">Section 05</div>
                    <h3 class="mt-2 text-2xl font-black tracking-tight text-slate-950">Berkas Dokumen</h3>
                </div>
                <div class="rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600">
                    Total dokumen: <span class="font-black text-slate-900">{{ count($data['documents_data'] ?? []) }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @forelse($data['documents_data'] ?? [] as $doc)
                    @php
                        $ext = strtolower(pathinfo($doc['file_path'] ?? '', PATHINFO_EXTENSION));
                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp']);
                    @endphp
                    <div class="group rounded-[1.5rem] border border-slate-200 bg-slate-50/70 p-5 transition duration-200 hover:border-slate-300 hover:bg-white">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $isImage ? 'bg-sky-50 text-sky-700' : 'bg-white text-slate-600 border border-slate-200' }}">
                                <span class="text-xs font-black uppercase">{{ $isImage ? 'IMG' : 'DOC' }}</span>
                            </div>
                            <span class="rounded-full bg-white px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 border border-slate-200">
                                {{ $ext ?: 'FILE' }}
                            </span>
                        </div>

                        <div class="mt-5">
                            <h4 class="text-sm font-black tracking-tight text-slate-900">{{ $doc['jenis_dokumen'] ?? 'Dokumen' }}</h4>
                        </div>

                        <a href="{{ Storage::url($doc['file_path']) }}" target="_blank" class="mt-6 inline-flex w-full items-center justify-center rounded-[1.1rem] border border-slate-200 bg-white px-4 py-3 text-xs font-black uppercase tracking-[0.18em] text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                            Lihat Berkas
                        </a>
                    </div>
                @empty
                    <div class="col-span-full rounded-[1.6rem] border border-dashed border-slate-300 bg-slate-50 px-6 py-14 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-slate-200 bg-white text-xs font-black uppercase tracking-[0.2em] text-slate-400">00</div>
                        <p class="mt-5 text-sm font-bold text-slate-500">Belum ada berkas yang diunggah.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
