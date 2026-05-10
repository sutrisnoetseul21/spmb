<div class="p-8 space-y-6" wire:key="tab-akun">
    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
            <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
            Manajemen Akun Panitia
        </h4>
        <button wire:click="openUserModal" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-200 hover:bg-blue-700 active:scale-95 transition-all">Tambah Akun</button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Nama Panitia</th>
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">NIP / Identitas</th>
                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Email Login</th>
                    <th class="px-4 py-4 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($inputers as $user)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-4 py-4 font-bold text-slate-700 text-sm">{{ $user->name }}</td>
                    <td class="px-4 py-4 font-bold text-slate-500 text-xs">{{ $user->nip ?? '-' }}</td>
                    <td class="px-4 py-4 font-bold text-blue-600 text-xs">{{ $user->email }}</td>
                    <td class="px-4 py-4 text-right flex items-center justify-end gap-2">
                        <button wire:click="openPermissionModal({{ $user->id }})" class="p-2 text-slate-400 hover:bg-slate-100 rounded-lg transition-all" title="Izin Akses Menu">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </button>
                        <button wire:click="openUserModal({{ $user->id }})" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Edit Akun">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                        <button onclick="confirm('Hapus akun ini?') || event.stopImmediatePropagation()" wire:click="deleteUser({{ $user->id }})" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-all" title="Hapus Akun">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="pt-4">
        {{ $inputers->links() }}
    </div>
</div>
