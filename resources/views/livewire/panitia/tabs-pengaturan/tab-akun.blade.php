<div class="p-8 space-y-6" wire:key="tab-akun">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-6">
        <div>
            <h4 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-6 bg-blue-600 rounded-full"></span>
                Manajemen Akun Panitia
            </h4>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Total {{ $inputers->total() }} akun terdaftar dalam sistem.</p>
            <p class="text-[9px] text-blue-500 font-black uppercase tracking-widest mt-1">Default Password Impor: haflaitsolution</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button wire:click="exportUsers" class="px-5 py-3 bg-emerald-50 text-emerald-700 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-100 transition-all flex items-center gap-2">
                📥 Download Excel
            </button>
            
            <div class="relative group">
                <input type="file" wire:model="importFile" class="absolute inset-0 opacity-0 cursor-pointer z-10">
                <button class="px-5 py-3 bg-slate-100 text-slate-700 rounded-2xl font-black text-[10px] uppercase tracking-widest group-hover:bg-slate-200 transition-all flex items-center gap-2">
                    <span wire:loading.remove wire:target="importFile">📤 Upload Excel</span>
                    <span wire:loading wire:target="importFile">⏳ Uploading...</span>
                </button>
            </div>

            <button wire:click="openUserModal" class="group px-6 py-3 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-blue-200 hover:bg-blue-700 active:scale-95 transition-all flex items-center gap-3">
                <svg class="w-4 h-4 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                Tambah Akun Baru
            </button>
        </div>
    </div>

    <!-- Import Preview Section -->
    @if(count($importPreviewData) > 0)
    <div class="bg-amber-50 border-2 border-amber-200 rounded-[2rem] p-6 space-y-4 animate-in fade-in slide-in-from-top-4 duration-500">
        <div class="flex items-center justify-between">
            <h5 class="text-xs font-black text-amber-700 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 bg-amber-500 rounded-full"></span>
                Preview Data (10 Baris Pertama)
            </h5>
            <button wire:click="$set('importPreviewData', [])" class="text-amber-500 hover:text-amber-700 text-xs font-bold uppercase tracking-widest">Batal</button>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-amber-100 bg-white/50 backdrop-blur-sm">
            <table class="w-full text-left text-[10px]">
                <thead>
                    <tr class="border-b border-amber-100">
                        <th class="px-4 py-3 font-black text-amber-600 uppercase">Nama Lengkap</th>
                        <th class="px-4 py-3 font-black text-amber-600 uppercase">Email Login</th>
                        <th class="px-4 py-3 font-black text-amber-600 uppercase">NIP</th>
                        <th class="px-4 py-3 font-black text-amber-600 uppercase">Password</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-amber-50">
                    @foreach($importPreviewData as $row)
                    <tr>
                        <td class="px-4 py-2 font-bold text-slate-700">{{ $row['nama_lengkap'] ?? '-' }}</td>
                        <td class="px-4 py-2 font-bold text-blue-600">{{ $row['email_login'] ?? '-' }}</td>
                        <td class="px-4 py-2 text-slate-500">{{ $row['nip'] ?? '-' }}</td>
                        <td class="px-4 py-2 text-slate-400 italic">{{ !empty($row['password']) ? 'Custom' : 'haflaitsolution' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-[10px] text-amber-600 font-bold italic">* Akun baru tanpa kolom password akan otomatis menggunakan password default: <span class="underline">haflaitsolution</span></p>
        <div class="flex justify-end pt-2">
            <button wire:click="importUsers" class="px-8 py-3 bg-amber-600 text-white rounded-xl font-black text-xs uppercase tracking-widest shadow-lg shadow-amber-200 hover:bg-amber-700 transition-all flex items-center gap-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                Ya, Impor Data Ini Sekarang
            </button>
        </div>
    </div>
    @endif

    <!-- User List Table -->
    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Detail Panitia</th>
                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">NIP / Identitas</th>
                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Akses Login</th>
                    <th class="px-6 py-5 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Manajemen</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($inputers as $user)
                <tr class="group hover:bg-blue-50/30 transition-all duration-300">
                    <td class="px-6 py-5">
                        <div class="flex items-center gap-4">
                            <!-- Avatar Placeholder -->
                            <div class="w-11 h-11 bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl flex items-center justify-center text-blue-700 font-black text-sm shadow-inner group-hover:scale-110 transition-transform">
                                {{ strtoupper(substr($user->name, 0, 1)) }}{{ strtoupper(substr(strrchr($user->name, " "), 1, 1)) ?: '' }}
                            </div>
                            <div>
                                <p class="font-black text-slate-700 text-sm leading-none">{{ $user->name }}</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1.5">Panitia Pendaftaran</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5">
                        @if($user->nip)
                            <span class="inline-flex px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-black tracking-widest border border-slate-200">{{ $user->nip }}</span>
                        @else
                            <span class="text-slate-300 italic text-xs">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                            <span class="font-bold text-blue-600 text-xs">{{ $user->email }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex items-center justify-end gap-2">
                            <button wire:click="openPermissionModal({{ $user->id }})" class="p-2.5 text-slate-400 hover:text-blue-600 hover:bg-blue-100 rounded-xl transition-all" title="Izin Akses">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </button>
                            <button wire:click="openUserModal({{ $user->id }})" class="p-2.5 text-slate-400 hover:text-amber-600 hover:bg-amber-100 rounded-xl transition-all" title="Edit Akun">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <button onclick="confirm('Yakin ingin menghapus akun ini?') || event.stopImmediatePropagation()" wire:click="deleteUser({{ $user->id }})" class="p-2.5 text-slate-400 hover:text-rose-600 hover:bg-rose-100 rounded-xl transition-all" title="Hapus Akun">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pt-4">
        {{ $inputers->links() }}
    </div>
</div>
