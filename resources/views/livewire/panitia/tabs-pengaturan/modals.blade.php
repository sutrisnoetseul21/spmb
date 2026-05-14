<div>
    <!-- Modals -->
    @if($showUserModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showUserModal', false)"></div>
        <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl relative z-10 p-8 animate-in fade-in zoom-in duration-300">
            <div class="mb-8 border-b border-slate-100 pb-4">
                <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest">{{ $userId ? 'Edit' : 'Tambah' }} Akun Panitia</h3>
            </div>
            <div class="space-y-5">
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                    <input type="text" wire:model="user_name" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm">
                    @error('user_name') <span class="text-[10px] text-rose-500 font-bold">{{ $message }}</span> @enderror
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">NIP / No. Identitas</label>
                    <input type="text" wire:model="user_nip" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm">
                    @error('user_nip') <span class="text-[10px] text-rose-500 font-bold">{{ $message }}</span> @enderror
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Email (Username)</label>
                    <input type="email" wire:model="user_email" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm">
                    @error('user_email') <span class="text-[10px] text-rose-500 font-bold">{{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Password</label>
                        <input type="password" wire:model="user_password" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm">
                        @error('user_password') <span class="text-[10px] text-rose-500 font-bold">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Konfirmasi</label>
                        <input type="password" wire:model="user_password_confirmation" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-2xl font-bold text-sm">
                    </div>
                </div>
            </div>
            <div class="mt-8 flex gap-3">
                <button wire:click="$set('showUserModal', false)" class="flex-1 py-4 bg-slate-100 rounded-2xl font-black text-xs uppercase tracking-widest">Batal</button>
                <button wire:click="saveUser" class="flex-[2] py-4 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-200">Simpan Akun</button>
            </div>
        </div>
    </div>
    @endif

    <!-- Permission Modal -->
    @if($showPermissionModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showPermissionModal', false)"></div>
        <div class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl relative z-10 p-10 animate-in fade-in zoom-in duration-300">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl shadow-inner">🔑</div>
                <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest">Izin Akses Menu</h3>
                <p class="text-xs font-bold text-slate-400 mt-1">Atur hak akses untuk: <span class="text-blue-600">{{ $user_name }}</span></p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 overflow-y-auto max-h-[50vh] p-1 custom-scrollbar">
                @php
                    $menus = [
                        'registrasi' => ['label' => 'Registrasi Siswa Baru', 'icon' => '📝'],
                        'daftar_peserta' => ['label' => 'Daftar Peserta (Data Siswa)', 'icon' => '👥'],
                        'pindah_jalur' => ['label' => 'Pindah Jalur', 'icon' => '🔄'],
                        'cabut_berkas' => ['label' => 'Cabut Berkas', 'icon' => '❌'],
                        'berkas_siswa' => ['label' => 'Verifikator(Edit, Verif,Hps Siswa)', 'icon' => '📁'],
                        'verifikasi' => ['label' => 'Verifikasi & Pengumuman', 'icon' => '✅'],
                        'ukur_jarak' => ['label' => 'Ukur Jarak', 'icon' => '📏'],
                        'rekap_laporan' => ['label' => 'Rekap & Laporan', 'icon' => '📊'],
                        'live_ranking' => ['label' => 'Live Ranking', 'icon' => '🏆'],
                        'cetak_berkas' => ['label' => 'Cetak Berkas', 'icon' => '🖨️'],
                        'pengaturan_spmb' => ['label' => 'Pengaturan SPMB', 'icon' => '⚙️'],
                    ];
                @endphp

                @foreach($menus as $key => $menu)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-2xl border border-slate-200 hover:border-blue-300 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-sm shadow-sm">{{ $menu['icon'] }}</div>
                        <span class="text-xs font-black text-slate-700 uppercase tracking-wide">{{ $menu['label'] }}</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="user_permissions.{{ $key }}" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 shadow-inner"></div>
                    </label>
                </div>
                @endforeach
            </div>

            <div class="mt-10 flex gap-3">
                <button wire:click="$set('showPermissionModal', false)" class="flex-1 py-4 bg-slate-100 rounded-2xl font-black text-xs uppercase tracking-widest">Batal</button>
                <button wire:click="savePermissions" class="flex-[2] py-4 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-200">Update Izin</button>
            </div>
        </div>
    </div>
    @endif
</div>
