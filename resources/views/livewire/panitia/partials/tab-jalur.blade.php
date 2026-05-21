<div class="p-8 space-y-8" wire:key="tab-jalur">
    <!-- Quota Summary Dashboard -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="p-6 bg-blue-600 rounded-3xl text-white shadow-lg shadow-blue-200">
            <p class="text-[10px] font-black uppercase tracking-widest opacity-80 mb-1">Total Daya Tampung</p>
            <div class="flex items-end gap-2">
                <span class="text-3xl font-black">{{ $daya_tampung ?? 0 }}</span>
                <span class="text-xs font-bold mb-1.5 opacity-80 uppercase">Kursi Total</span>
            </div>
        </div>
        <div class="p-6 bg-white rounded-3xl border-2 border-slate-100 shadow-xl shadow-slate-200/50">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Alokasi Jalur</p>
            <div class="flex items-end gap-2 text-slate-900">
                <span class="text-3xl font-black">{{ $paths->sum('kuota') }}</span>
                <span class="text-xs font-bold mb-1.5 text-slate-400 uppercase">Kursi Terbagi</span>
            </div>
        </div>
        <div class="p-6 {{ $daya_tampung - $paths->sum('kuota') < 0 ? 'bg-rose-50 border-rose-200 text-rose-600' : 'bg-emerald-50 border-emerald-200 text-emerald-600' }} rounded-3xl border-2 shadow-xl shadow-slate-200/50">
            <p class="text-[10px] font-black uppercase tracking-widest mb-1 opacity-80">Sisa Kuota Belum Terbagi</p>
            <div class="flex items-end gap-2">
                <span class="text-3xl font-black">{{ $daya_tampung - $paths->sum('kuota') }}</span>
                <span class="text-xs font-bold mb-1.5 opacity-80 uppercase">Kursi Sisa</span>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between mb-2">
        <div>
            <h3 class="text-lg font-black text-slate-900">Daftar Jalur Pendaftaran</h3>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">*Data ini sinkron dengan Master Jalur Admin</p>
        </div>
        <button wire:click="openPathModal()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-200 active:scale-95 transition-all">
            + Tambah Jalur
        </button>
    </div>

    <div class="overflow-x-auto rounded-3xl border border-slate-200 shadow-sm">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest w-20 text-center">Urutan</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Jalur</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Kuota (Kursi)</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Target (%)</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pendaftar</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @foreach($paths as $path)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-slate-100 text-slate-800 text-[10px] font-black">
                                {{ $path->urutan ?? 1 }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-black text-slate-700">{{ $path->nama }}</td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-black text-blue-600">{{ $path->kuota }}</span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase ml-1">Siswa</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-12 bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-blue-500 h-full" style="width: {{ $path->kuota_persen }}%"></div>
                                </div>
                                <span class="text-xs font-black text-slate-600">{{ $path->kuota_persen }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-black {{ $path->students()->count() > 0 ? 'text-amber-600' : 'text-slate-400' }}">
                                {{ $path->students()->count() }}
                            </span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase ml-1">Siswa</span>
                        </td>
                        <td class="px-6 py-4">
                            <button
                                wire:click="togglePathStatus({{ $path->id }})"
                                wire:loading.attr="disabled"
                                wire:target="togglePathStatus({{ $path->id }})"
                                title="{{ $path->status ? 'Klik untuk menonaktifkan jalur ini' : 'Klik untuk mengaktifkan jalur ini' }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[9px] font-black uppercase transition-all active:scale-95 cursor-pointer select-none
                                    {{ $path->status
                                        ? 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-200'
                                        : 'bg-red-50 text-red-500 hover:bg-red-100 border border-red-200' }}"
                            >
                                <span class="w-1.5 h-1.5 rounded-full {{ $path->status ? 'bg-emerald-500 animate-pulse' : 'bg-red-400' }}"></span>
                                {{ $path->status ? 'Aktif' : 'Nonaktif' }}
                                <svg class="w-3 h-3 opacity-50" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"/>
                                </svg>
                            </button>
                        </td>
                        <td class="px-6 py-4 text-right flex items-center justify-end gap-1">
                            <button wire:click="openPathModal({{ $path->id }})" class="p-2 text-blue-500 hover:bg-blue-50 rounded-xl transition-all active:scale-90" title="Edit Jalur">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                            </button>
                            <button 
                                @if($path->students()->count() == 0)
                                    wire:click="deletePath({{ $path->id }})" 
                                    wire:confirm="Apakah Anda yakin ingin menghapus jalur '{{ $path->nama }}'? Tindakan ini tidak dapat dibatalkan."
                                @endif
                                class="p-2 rounded-xl transition-all active:scale-90 {{ $path->students()->count() > 0 ? 'text-slate-300 cursor-not-allowed' : 'text-rose-500 hover:bg-rose-50' }}" 
                                title="{{ $path->students()->count() > 0 ? 'Jalur tidak bisa dihapus karena sudah ada pendaftar' : 'Hapus Jalur' }}"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
