@php
    $total = $schoolsOfOrigin->total();
    $firstItem = $schoolsOfOrigin->firstItem() ?? 0;
    $lastItem = $schoolsOfOrigin->lastItem() ?? 0;
    $pageStart = max(1, $schoolsOfOrigin->currentPage() - 1);
    $pageEnd = min($schoolsOfOrigin->lastPage(), $schoolsOfOrigin->currentPage() + 1);
@endphp
<div class="p-8 space-y-6" wire:key="tab-sekolah-asal">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-black text-slate-900">Database Sekolah Asal</h3>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">*Daftar sekolah pengumpan pendaftar</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative w-full max-w-xs">
                <input type="text" wire:model.live.debounce.300ms="searchSchool" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border-2 border-slate-300 rounded-xl font-bold text-xs focus:border-blue-500 transition-all" placeholder="Cari nama/NPSN...">
                <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            
            <!-- Export & Import Actions -->
            <div class="flex items-center gap-2 bg-slate-100 p-1 rounded-2xl border border-slate-200">
                <button wire:click="exportSchoolsOfOrigin" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-xl transition-all" title="Export Excel">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12l4.5 4.5m0 0l4.5-4.5m-4.5 4.5V3"/></svg>
                </button>
                
                <div class="relative">
                    <input type="file" wire:model="schoolImportFile" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" id="import-school-input" onchange="confirm('Impor data sekolah dari Excel?') || (this.value = '')" wire:loading.attr="disabled">
                    <button class="p-2 text-amber-600 hover:bg-amber-50 rounded-xl transition-all" title="Import Excel" wire:loading.class="animate-pulse">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                    </button>
                </div>

                <button wire:click="downloadImportFormat" class="p-2 text-slate-400 hover:bg-white rounded-xl transition-all" title="Download Format Excel">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                </button>
            </div>

            <button wire:click="openSchoolModal()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-100 active:scale-95 transition-all whitespace-nowrap">
                + Tambah Sekolah
            </button>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Sekolah</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">NPSN</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Wilayah</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($schoolsOfOrigin as $so)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-xs font-black text-slate-700">{{ $so->nama }}</div>
                                <div class="text-[9px] font-bold text-slate-400 italic truncate max-w-[200px]">{{ $so->alamat }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 bg-slate-100 rounded-lg text-[10px] font-black text-slate-500">{{ $so->npsn }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-[10px] font-black text-slate-500 uppercase tracking-tight">{{ $so->kecamatan ?? '-' }}</div>
                                <div class="text-[9px] font-bold text-slate-400 uppercase">{{ $so->kabupaten_kota ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button wire:click="openSchoolModal({{ $so->id }})" class="p-2 text-blue-500 hover:bg-blue-50 rounded-xl transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                    </button>
                                    <button onclick="confirm('Hapus sekolah ini?') || event.stopImmediatePropagation()" wire:click="deleteSchool({{ $so->id }})" class="p-2 text-rose-500 hover:bg-rose-50 rounded-xl transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center bg-slate-50/50">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 mb-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <h3 class="text-base font-extrabold text-slate-900 mb-1">Belum ada data sekolah asal</h3>
                                <p class="text-sm text-slate-500 max-w-xs mx-auto">Periksa kembali kata kunci pencarian Anda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="px-6 py-6 bg-slate-50 border-t border-slate-200 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-sm font-bold text-slate-600 text-center md:text-left">
                @if ($total > 0)
                    Menampilkan <span class="text-blue-600">{{ $firstItem }}</span> sampai <span class="text-blue-600">{{ $lastItem }}</span> dari <span class="text-blue-600">{{ $total }}</span> data
                @else
                    Tidak ada data
                @endif
            </div>

            <div class="flex items-center gap-2">
                @if ($schoolsOfOrigin->lastPage() > 1)
                    <button
                        type="button"
                        class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:border-blue-400 hover:text-blue-600 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm transition-all"
                        wire:click="previousPage"
                        @disabled($schoolsOfOrigin->onFirstPage())
                    >
                        Prev
                    </button>

                    @for ($page = $pageStart; $page <= $pageEnd; $page++)
                        <button
                            type="button"
                            class="w-10 h-10 flex items-center justify-center rounded-xl text-sm font-bold transition-all shadow-sm {{ $schoolsOfOrigin->currentPage() === $page ? 'bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] text-white shadow-blue-200' : 'bg-white border border-slate-200 text-slate-700 hover:border-blue-400' }}"
                            wire:click="gotoPage({{ $page }})"
                        >
                            {{ $page }}
                        </button>
                    @endfor

                    <button
                        type="button"
                        class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:border-blue-400 hover:text-blue-600 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm transition-all"
                        wire:click="nextPage"
                        @disabled(! $schoolsOfOrigin->hasMorePages())
                    >
                        Next
                    </button>
                @else
                    <span class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-bold text-slate-500">Halaman 1 dari 1</span>
                @endif
            </div>
        </div>
    </div>
</div>
