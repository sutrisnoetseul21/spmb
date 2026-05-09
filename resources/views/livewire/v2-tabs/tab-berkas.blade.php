<div x-cloak x-show="activeTab === 'berkas'" x-transition.opacity.duration.250ms class="space-y-8">
    <div class="flex flex-col gap-4 rounded-[1.6rem] border border-amber-100 bg-amber-50/60 p-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <div class="text-[10px] font-black uppercase tracking-[0.22em] text-amber-400">Section 07</div>
            <h3 class="mt-2 text-2xl font-black tracking-tight text-amber-950">Berkas & Bantuan</h3>
        </div>
        <div class="rounded-full border border-amber-200 bg-white px-4 py-2.5 text-sm font-semibold text-amber-600">
            Total dokumen: <span class="font-black text-amber-900">{{ count($data['documents_data'] ?? []) }}</span>
        </div>
    </div>

    {{-- Dokumen --}}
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
                    <span class="rounded-full bg-white px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 border border-slate-200">{{ $ext ?: 'FILE' }}</span>
                </div>
                <div class="mt-5">
                    <h4 class="text-sm font-black tracking-tight text-slate-900">{{ $doc['jenis_dokumen'] ?? 'Dokumen' }}</h4>
                </div>
                <a href="{{ Storage::url($doc['file_path']) }}" 
                   @click.prevent="previewUrl = '{{ Storage::url($doc['file_path']) }}'; previewType = '{{ str_ends_with(strtolower($doc['file_path']), '.pdf') ? 'pdf' : 'image' }}'; showPreview = true"
                   class="mt-6 inline-flex w-full items-center justify-center rounded-[1.1rem] border border-slate-200 bg-white px-4 py-3 text-xs font-black uppercase tracking-[0.18em] text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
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

    {{-- KIP --}}
    <div class="rounded-[1.5rem] border border-blue-800/30 bg-blue-900 p-5 text-white">
        <h4 class="text-xs font-extrabold text-blue-300 uppercase tracking-widest mb-4">Status Bantuan (KIP)</h4>
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400">Punya KIP</label>
                <select wire:model="data.punya_kip" @disabled($readonly) class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold focus:ring-blue-500">
                    <option value="1">Ya</option>
                    <option value="0">Tidak</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400">Nomor KIP</label>
                <input type="text" wire:model="data.nomor_kip" @disabled($readonly) class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold focus:ring-blue-500">
            </div>
            <div>
                <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400">Penerima KIP</label>
                <select wire:model="data.penerima_kip" @disabled($readonly) class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold focus:ring-blue-500">
                    <option value="1">Tetap Menerima</option>
                    <option value="0">Menolak</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400">Alasan Menolak PIP</label>
                <input type="text" wire:model="data.alasan_menolak_pip" @disabled($readonly) class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold focus:ring-blue-500">
            </div>
        </div>
    </div>

    {{-- Welfare --}}
    @if(!empty($data['welfares_data']))
    <div class="rounded-[1.5rem] border border-slate-200 bg-slate-50/60 p-5">
        <h4 class="text-xs font-extrabold text-slate-500 uppercase tracking-widest mb-4">Kartu Bantuan Sosial ({{ count($data['welfares_data']) }})</h4>
        <div class="space-y-3">
            @foreach($data['welfares_data'] as $wel)
            <div class="flex items-center justify-between bg-white rounded-xl border border-slate-200 p-4">
                <div>
                    <p class="text-sm font-black text-slate-900">{{ $wel['jenis'] ?? '-' }}</p>
                    <p class="text-[10px] font-bold text-slate-400 mt-0.5">No: {{ $wel['nomor_kartu'] ?? '-' }} • {{ $wel['nama_di_kartu'] ?? '-' }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if(!$readonly)
        <div class="flex justify-end border-t border-slate-100 pt-6">
            <button wire:click="saveSection('kip')" class="{{ $sb }}">Simpan Bantuan</button>
        </div>
    @endif
</div>
