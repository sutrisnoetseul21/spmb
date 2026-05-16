<div class="p-8 space-y-12" wire:key="tab-backup">
    @if(!$dbDumpToolFound)
        <div class="p-6 bg-rose-50 border-2 border-rose-100 rounded-[2rem] flex items-start gap-4 animate-in fade-in slide-in-from-top-4 duration-700">
            <div class="w-12 h-12 bg-rose-500 rounded-2xl flex items-center justify-center shadow-lg shadow-rose-200 shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <h4 class="text-sm font-black text-rose-900 uppercase tracking-widest">Backup Database Bermasalah</h4>
                @php $dbConn = config('database.default'); @endphp
                <p class="text-xs text-rose-600 font-bold mt-1">Sistem tidak menemukan alat <code class="bg-rose-100 px-1 rounded">{{ $dbConn === 'pgsql' ? 'pg_dump' : 'mysqldump' }}</code>. Pastikan tool database client sudah terinstall di server agar backup bisa berjalan.</p>
                <div class="mt-4 p-4 bg-white/50 rounded-xl border border-rose-200">
                    <p class="text-[10px] font-black text-rose-800 uppercase tracking-widest mb-2">Solusi:</p>
                    <code class="text-[10px] font-mono text-rose-700 bg-rose-100/50 p-2 block rounded-lg"># Untuk {{ $dbConn === 'pgsql' ? 'PostgreSQL' : 'MySQL/MariaDB' }}<br>{{ $dbConn === 'pgsql' ? 'apt-get install -y postgresql-client' : 'apt-get install -y mariadb-client' }}</code>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Backup Options Cards -->
        <div class="bg-blue-50 p-8 rounded-[2.5rem] border border-blue-100 flex flex-col items-center text-center space-y-4">
            <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-200">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7c0-2-1-3-3-3H7c-2 0-3 1-3 3zM12 11v4m-2-2h4"/></svg>
            </div>
            <h4 class="text-sm font-black text-blue-900 uppercase tracking-widest">Backup Database</h4>
            <p class="text-[9px] text-blue-400 font-bold italic mt-1">(Maksimal 10 file terakhir disimpan)</p>
            <p class="text-[8px] text-blue-500 font-bold italic mt-1">(Jeda minimal 5 menit antar backup)</p>
            <button wire:click="runBackup('db')" wire:loading.attr="disabled" class="w-full mt-2 py-3 bg-blue-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg active:scale-95 transition-all">
                <span wire:loading.remove wire:target="runBackup('db')">Jalankan Backup DB</span>
                <span wire:loading wire:target="runBackup('db')">Memproses...</span>
            </button>
        </div>

        <div class="bg-emerald-50 p-8 rounded-[2.5rem] border border-emerald-100 flex flex-col items-center text-center space-y-4">
            <div class="w-16 h-16 bg-emerald-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-200">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5M5 19v-2m14 2v-2"/></svg>
            </div>
            <h4 class="text-sm font-black text-emerald-900 uppercase tracking-widest">Backup Storage</h4>
            <p class="text-[10px] text-emerald-600 font-bold">Ekspor semua file berkas dan foto siswa.</p>
            <button wire:click="runBackup('files')" wire:loading.attr="disabled" class="w-full py-3 bg-emerald-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg active:scale-95 transition-all">
                <span wire:loading.remove wire:target="runBackup('files')">Jalankan Backup Storage</span>
                <span wire:loading wire:target="runBackup('files')">Memproses...</span>
            </button>
            <p class="text-[9px] text-emerald-500 font-bold italic">* Dapat dilakukan jam 16:00 - 05:00 WIB</p>
            <p class="text-[8px] text-emerald-400 font-bold italic">(Jeda minimal 5 menit antar backup)</p>
        </div>

        <div class="bg-orange-50 p-8 rounded-[2.5rem] border border-orange-100 flex flex-col items-center text-center space-y-4">
            <div class="w-16 h-16 bg-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-200">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <p class="text-[10px] text-orange-600 font-bold">Ekspor data seluruh peserta ke format Excel (.xlsx).</p>
            <p class="text-[9px] text-orange-400 font-bold italic mt-1">* Berlaku jam 12:00 - 17:00 WIB</p>
            <button wire:click="exportExcel" wire:loading.attr="disabled" class="w-full mt-2 py-3 bg-orange-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg active:scale-95 transition-all">
                <span wire:loading.remove wire:target="exportExcel">Download Data Peserta</span>
                <span wire:loading wire:target="exportExcel">Memproses...</span>
            </button>
        </div>
    </div>

    <!-- Excel Configuration Backup & Restore -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-indigo-50 p-8 rounded-[2.5rem] border border-indigo-100 flex flex-col items-center text-center space-y-4">
            <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
            </div>
            <h4 class="text-sm font-black text-indigo-900 uppercase tracking-widest">Export Pengaturan (Excel)</h4>
            <p class="text-[10px] text-indigo-600 font-bold">Download seluruh konfigurasi sistem, profil sekolah, jalur, dan kriteria seleksi ke satu file Excel.</p>
            <p class="text-[8px] text-indigo-500 font-bold italic mt-1">(Jeda minimal 5 menit antar aksi)</p>
            <button wire:click="exportFullSettings" class="w-full mt-2 py-3 bg-indigo-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg active:scale-95 transition-all">
                Download Backup Pengaturan
            </button>
        </div>

        <div class="bg-violet-50 p-8 rounded-[2.5rem] border border-violet-100 flex flex-col items-center text-center space-y-4">
            <div class="w-16 h-16 bg-violet-600 rounded-2xl flex items-center justify-center shadow-lg shadow-violet-200">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 0l3-3m0 0l3 3m-3-3v-6m1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
            </div>
            <h4 class="text-sm font-black text-violet-900 uppercase tracking-widest">Import Pengaturan (Excel)</h4>
            <p class="text-[10px] text-violet-600 font-bold">Upload file Excel pengaturan untuk memulihkan konfigurasi sistem secara cepat.</p>
            <p class="text-[9px] text-violet-400 font-bold italic mt-1">* Berlaku jam 16:00 - 23:00 WIB</p>
            <div class="w-full space-y-3">
                <input type="file" wire:model="importFile" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100 transition-all">
                <button onclick="confirm('Peringatan: Import pengaturan akan menimpa konfigurasi saat ini. Lanjutkan?') || event.stopImmediatePropagation()" wire:click="importFullSettings" wire:loading.attr="disabled" class="w-full py-3 bg-violet-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg active:scale-95 transition-all">
                    <span wire:loading.remove wire:target="importFullSettings">Upload & Restore Pengaturan</span>
                    <span wire:loading wire:target="importFullSettings">Memproses...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Restore Section -->
    <div class="bg-slate-900 text-white p-8 rounded-[2.5rem] shadow-2xl relative overflow-hidden">
        <div class="absolute top-0 right-0 p-8 opacity-10">
            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
        </div>
        
        <div class="relative z-10 space-y-6">
            <div>
                <h3 class="text-xl font-black text-rose-400 uppercase tracking-tighter">Restore Database System</h3>
                <p class="text-xs text-rose-200 font-bold max-w-2xl mt-2">⚠️ PERINGATAN: RESTORE AKAN MENGHAPUS/MENIMPA DATA SAAT INI DENGAN DATA DARI FILE BACKUP DATABASE.</p>
                <p class="text-[9px] text-rose-300 font-bold italic mt-2">* Hanya aktif jam 16:00 - 05:00 WIB</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-4">
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-300 uppercase tracking-widest ml-1">Pilih File Backup Database (.zip / .sql)</label>
                    <div class="relative">
                        <input type="file" wire:model="restoreFile" class="w-full px-5 py-4 bg-white/10 border-2 border-white/20 rounded-2xl font-bold text-xs text-white file:hidden cursor-pointer hover:border-blue-400 transition-all">
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        </div>
                    </div>
                    @error('restoreFile') <span class="text-[10px] text-rose-400 font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-4">
                    <label class="block text-[10px] font-black text-slate-300 uppercase tracking-widest ml-1">Konfirmasi Password Admin</label>
                    <input type="password" wire:model="confirmPassword" placeholder="Masukkan password Anda" class="w-full px-5 py-4 bg-white/10 border-2 border-white/20 rounded-2xl font-bold text-xs text-white focus:border-blue-400 transition-all outline-none placeholder:text-slate-500">
                    @error('confirmPassword') <span class="text-[10px] text-rose-400 font-bold">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button onclick="confirm('Apakah Anda benar-benar yakin ingin menjalankan Restore? Data saat ini akan digantikan.') || event.stopImmediatePropagation()" wire:click="runRestore" wire:loading.attr="disabled" class="px-10 py-4 bg-rose-600 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-rose-900/40 hover:bg-rose-700 active:scale-95 transition-all">
                    <span wire:loading.remove wire:target="runRestore">Jalankan Restore Sekarang</span>
                    <span wire:loading wire:target="runRestore">Proses Restore Berjalan...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- History Section -->
    <div class="space-y-6">
        <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
            <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
            Riwayat Backup Tersedia
        </h4>
        
        <div class="overflow-hidden rounded-[2rem] border border-slate-200">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b">Nama File</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b">Ukuran</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b">Tanggal Dibuat</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($backups as $b)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="space-y-1">
                                <div class="font-bold text-sm text-slate-700 flex items-center gap-2">
                                    @if(Str::contains($b['name'], 'db')) 🗄️ @elseif(Str::contains($b['name'], 'storage')) 📁 @else 📄 @endif
                                    {{ $b['name'] }}
                                </div>
                                @if(dirname($b['path']) !== '.')
                                    <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 7v10c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2h-6l-2-2H5c-1.1 0-2 .9-2 2z"/></svg>
                                        {{ dirname($b['path']) }}
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-slate-500">
                            @if($b['size'] < 1024 * 100)
                                {{ round($b['size'] / 1024, 2) }} KB
                            @else
                                {{ round($b['size'] / 1024 / 1024, 2) }} MB
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-slate-400">{{ $b['date'] }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <!-- Improved Download Button -->
                                <a href="{{ route('backup.download', ['path' => $b['path']]) }}" class="inline-flex items-center gap-2 px-3 py-2 bg-blue-50 text-blue-700 rounded-xl hover:bg-blue-600 hover:text-white transition-all font-black text-[10px] uppercase tracking-widest group" title="Download Backup">
                                    <svg class="w-4 h-4 transition-transform group-hover:translate-y-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    <span>Download</span>
                                </a>
                                <button onclick="confirm('Hapus backup ini?') || event.stopImmediatePropagation()" wire:click="deleteBackup('{{ $b['path'] }}')" class="p-2 text-rose-500 hover:bg-rose-50 rounded-xl transition-all" title="Hapus">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-400 font-bold text-xs uppercase tracking-widest">Belum ada riwayat backup.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
