<div class="relative min-h-[600px]">
    @if(!$hasPermission)
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden p-12 text-center space-y-8 animate-in fade-in zoom-in duration-500">
            <div class="relative inline-block">
                <div class="w-32 h-32 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto shadow-inner border-4 border-white ring-8 ring-rose-50/50">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                </div>
                <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-amber-400 rounded-full border-4 border-white flex items-center justify-center text-slate-900 font-black animate-bounce">
                    !
                </div>
            </div>
            
            <div class="max-w-md mx-auto">
                <h3 class="text-2xl font-black text-slate-900 mb-3 tracking-tight uppercase">Akses Tidak Diizinkan</h3>
                <p class="text-slate-500 font-medium leading-relaxed">
                    Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Cabut Berkas</span>. 
                    Silakan hubungi Administrator untuk mendapatkan akses.
                </p>
            </div>
            
            <div class="pt-6 flex justify-center gap-4">
                <a href="{{ route('dashboard-panitia') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-slate-900 text-white rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-slate-800 transition-all active:scale-95 shadow-xl shadow-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    @else
<div class="bg-white rounded-2xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden" x-data="{ withdrawModal: @entangle('showWithdrawModal'), restoreModal: @entangle('showRestoreModal') }">
    <!-- Header Section -->
    <div class="bg-gradient-to-br from-[#0f5bd7] via-[#1497de] to-[#14b8a6] p-6 sm:p-8 text-white">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-xl sm:text-2xl font-extrabold mb-2 tracking-tight">
                Pencabutan Berkas Pendaftaran
            </h2>
            <p class="text-blue-100 text-sm mb-8 max-w-lg mx-auto font-medium">Proses penarikan berkas pendaftaran dan pembatalan status peserta secara resmi.</p>
            
            <!-- View Mode Switcher -->
            <div class="inline-flex p-1.5 bg-white/10 backdrop-blur-md rounded-2xl mb-8 border border-white/20">
                <button 
                    wire:click="$set('viewMode', 'active')"
                    class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ $viewMode === 'active' ? 'bg-white text-blue-700 shadow-lg' : 'text-white hover:bg-white/10' }}"
                >
                    Siswa Aktif
                </button>
                <button 
                    wire:click="$set('viewMode', 'withdrawn')"
                    class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ $viewMode === 'withdrawn' ? 'bg-rose-500 text-white shadow-lg' : 'text-white hover:bg-white/10' }}"
                >
                    Daftar Cabut Berkas
                </button>
            </div>

            <!-- Search -->
            <div class="relative w-full max-w-lg mx-auto group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-blue-300 group-focus-within:text-blue-500">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    class="w-full pl-11 pr-4 py-3.5 bg-white text-slate-900 border-2 border-transparent focus:border-amber-400 focus:ring-4 focus:ring-amber-400/20 rounded-xl font-bold text-sm placeholder:text-slate-400 transition-all shadow-xl"
                    placeholder="Cari nama, NISN, atau nomor pendaftaran..."
                >
            </div>
        </div>
    </div>

    <!-- Notifications -->
    @if(session()->has('success'))
        <div class="m-6 p-4 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center gap-3 text-emerald-700 animate-in slide-in-from-top-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-sm font-bold">{{ session('success') }}</p>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="m-6 p-4 bg-rose-50 border border-rose-100 rounded-xl flex items-center gap-3 text-rose-700 animate-in slide-in-from-top-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
            <p class="text-sm font-bold">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Identitas Siswa</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Jalur</th>
                    @if($viewMode === 'active')
                        <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center">Status</th>
                        <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center">Tindakan</th>
                    @else
                        <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Alasan Cabut Berkas</th>
                        <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center">Opsi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($students as $student)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-black text-slate-900">{{ $student->nama_lengkap }}</div>
                            <div class="text-[10px] text-slate-400 font-bold tracking-wider mt-0.5">{{ $student->no_pendaftaran }} • NISN: {{ $student->nisn }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2.5 py-1 rounded-lg text-[10px] font-black bg-slate-100 text-slate-600 border border-slate-200 uppercase tracking-tighter">
                                {{ $student->admissionPath?->nama ?? '-' }}
                            </span>
                        </td>
                        
                        @if($viewMode === 'active')
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-extrabold border bg-blue-50 text-blue-700 border-blue-100 uppercase tracking-tight">
                                    {{ $student->status_seleksi }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <button 
                                    wire:click="openWithdrawModal({{ $student->id }})"
                                    class="inline-flex items-center gap-2 px-4 py-2 bg-white border-2 border-rose-100 text-rose-600 hover:bg-rose-600 hover:text-white hover:border-rose-600 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all transform hover:-translate-y-0.5 active:scale-95"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Cabut Berkas
                                </button>
                            </td>
                        @else
                            <td class="px-6 py-4">
                                <p class="text-xs font-bold text-slate-600 max-w-xs truncate" title="{{ $student->alasan_cabut_berkas }}">
                                    {{ $student->alasan_cabut_berkas }}
                                </p>
                                <div class="text-[9px] text-slate-400 font-bold mt-1 uppercase tracking-widest italic">Dicabut pada: {{ $student->updated_at->format('d M Y H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a
                                        href="{{ route('admin.cabut-berkas.print', $student->id) }}"
                                        target="_blank"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-[10px] font-black uppercase tracking-wider shadow-sm transition-all"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.75 19.77m10.56-5.941l-.72 5.882M10.5 18.796h3M11.25 16.5h1.5M9.75 21h4.5M3 16.5h18M6.375 4.5h11.25a2.25 2.25 0 012.25 2.25v8.25a2.25 2.25 0 01-2.25 2.25H6.375A2.25 2.25 0 014.125 15V6.75a2.25 2.25 0 012.25-2.25z"/></svg>
                                        Cetak Surat
                                    </a>
                                    <button 
                                        wire:click="openRestoreModal({{ $student->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-500 text-white hover:bg-emerald-600 rounded-xl text-[10px] font-black uppercase tracking-wider transition-all shadow-md shadow-emerald-100"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>
                                        Pulihkan
                                    </button>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center bg-slate-50/50">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white shadow-sm border border-slate-200 text-slate-300 mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <h3 class="text-base font-extrabold text-slate-900 mb-1">Tidak ada data ditemukan</h3>
                            <p class="text-sm text-slate-500">Gunakan kolom pencarian untuk menemukan data siswa.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="px-6 py-6 border-t border-slate-200 bg-slate-50">
        {{ $students->links() }}
    </div>

    <!-- Modal Withdrawal (Danger) -->
    <div x-show="withdrawModal" x-cloak class="fixed inset-0 z-[100] overflow-y-auto" role="dialog">
        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
            <div x-show="withdrawModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="withdrawModal = false"></div>
            
            <div x-show="withdrawModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" class="inline-block align-middle bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-lg sm:w-full border-t-8 border-rose-600">
                @if($this->selectedStudent)
                <div class="bg-white px-6 pt-8 pb-6 sm:px-8">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-slate-900">Konfirmasi Cabut Berkas</h3>
                            <p class="text-slate-500 text-sm font-bold">Siswa: {{ $this->selectedStudent->nama_lengkap }}</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="p-4 bg-rose-50 rounded-2xl border border-rose-100 text-rose-800 text-xs font-bold leading-relaxed">
                            <span class="block text-rose-600 uppercase tracking-widest text-[10px] mb-1 font-black">Peringatan Penting</span>
                            Pencabutan berkas akan membatalkan status pendaftaran siswa ini secara permanen dari daftar aktif. Pastikan tindakan ini sudah disetujui.
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-700 ml-1">Alasan Pencabutan Berkas</label>
                            <textarea wire:model="reason" class="w-full px-4 py-3 bg-slate-50 border-slate-200 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-rose-100 focus:border-rose-500 transition-all" rows="3" placeholder="Contoh: Mengundurkan diri karena diterima di sekolah lain..."></textarea>
                            @error('reason') <p class="text-[10px] font-bold text-rose-500 mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>

                        <label class="flex items-start gap-3 p-4 bg-slate-50 rounded-2xl border border-slate-200 cursor-pointer hover:bg-slate-100 transition-all">
                            <input type="checkbox" wire:model="confirmation" class="mt-1 w-5 h-5 text-rose-600 rounded border-slate-300 focus:ring-rose-500">
                            <span class="text-xs font-bold text-slate-600 leading-relaxed italic">Saya mengonfirmasi bahwa data ini telah divalidasi dan pencabutan dilakukan atas permintaan resmi pendaftar.</span>
                        </label>
                        @error('confirmation') <p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="bg-slate-50 px-6 py-6 sm:px-8 flex flex-col-reverse sm:flex-row gap-3">
                    <button @click="withdrawModal = false" class="flex-1 px-6 py-3 bg-white border border-slate-200 rounded-xl text-xs font-black text-slate-600 hover:bg-slate-100 transition-all uppercase tracking-widest">Batal</button>
                    <button wire:click="executeWithdrawal" class="flex-[2] px-6 py-3 bg-rose-600 text-white rounded-xl text-xs font-black shadow-xl shadow-rose-200 hover:bg-rose-700 transition-all uppercase tracking-widest">Cabut Berkas Sekarang</button>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Restoration (Success) -->
    <div x-show="restoreModal" x-cloak class="fixed inset-0 z-[100] overflow-y-auto" role="dialog">
        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
            <div x-show="restoreModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="restoreModal = false"></div>
            
            <div x-show="restoreModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="inline-block align-middle bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-md sm:w-full">
                @if($this->selectedStudent)
                <div class="px-6 pt-10 pb-6 text-center">
                    <div class="w-20 h-20 bg-emerald-50 rounded-3xl flex items-center justify-center text-emerald-500 mx-auto mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-2">Pulihkan Pendaftaran?</h3>
                    <p class="text-slate-500 text-sm font-bold px-4 leading-relaxed">Anda akan membatalkan pencabutan berkas untuk <span class="text-emerald-600">{{ $this->selectedStudent->nama_lengkap }}</span>. Siswa akan kembali ke status aktif.</p>
                </div>
                <div class="px-8 pb-10 flex gap-3">
                    <button @click="restoreModal = false" class="flex-1 px-6 py-3 bg-slate-100 rounded-xl text-xs font-black text-slate-600 hover:bg-slate-200 transition-all uppercase">Batal</button>
                    <button wire:click="executeRestoration" class="flex-1 px-6 py-3 bg-emerald-500 text-white rounded-xl text-xs font-black shadow-lg shadow-emerald-100 hover:bg-emerald-600 transition-all uppercase">Ya, Pulihkan</button>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Success Options Modal -->
    @if($showSuccessModal)
        <div class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300 border-t-8 border-emerald-500">
                <div class="p-8 text-center space-y-4">
                    <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto text-emerald-500 shadow-inner">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-black text-slate-900 mb-2">Pencabutan Berhasil!</h3>
                        <p class="text-sm font-medium text-slate-500 leading-relaxed px-4">Proses cabut berkas pendaftaran telah berhasil. Apa yang ingin Anda lakukan selanjutnya?</p>
                    </div>
                </div>
                
                <div class="p-6 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row gap-3 justify-center items-stretch">
                    <!-- Option 1: Ke Beranda -->
                    <button type="button" wire:click="resetCabutBerkas" class="flex-1 flex flex-col items-center justify-center gap-3 p-5 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white rounded-2xl hover:from-emerald-600 hover:to-emerald-700 transition-all shadow-lg shadow-emerald-200 hover:-translate-y-1 active:scale-95 group border border-emerald-400/50">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center group-hover:scale-110 group-hover:bg-white/30 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                        </div>
                        <span class="text-[11px] font-black uppercase tracking-widest text-center leading-tight">Ke<br>Beranda</span>
                    </button>

                    <!-- Option 2: Cetak Bukti Cabut Berkas -->
                    @if($savedStudentId)
                    <a href="{{ route('admin.cabut-berkas.print', $savedStudentId) }}" target="_blank" class="flex-1 flex flex-col items-center justify-center gap-3 p-5 bg-gradient-to-br from-orange-400 to-orange-500 text-white rounded-2xl hover:from-orange-500 hover:to-orange-600 transition-all shadow-lg shadow-orange-200 hover:-translate-y-1 active:scale-95 group border border-orange-300/50">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center group-hover:scale-110 group-hover:bg-white/30 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
                        </div>
                        <span class="text-[11px] font-black uppercase tracking-widest text-center leading-tight">Cetak Bukti<br>Cabut Berkas</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
