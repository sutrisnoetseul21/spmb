<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column: Profile Info -->
    <div class="lg:col-span-2 space-y-8">
        <section class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden transition-all hover:shadow-md">
            <div class="p-6 sm:p-8">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">Informasi Profil</h2>
                        <p class="text-sm text-slate-500">Perbarui informasi dasar akun Anda.</p>
                    </div>
                </div>

                @if (session()->has('profile_success'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-semibold">{{ session('profile_success') }}</span>
                    </div>
                @endif

                <form wire:submit.prevent="updateProfile" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="name" class="text-sm font-bold text-slate-700 ml-1">Nama Lengkap</label>
                            <input type="text" id="name" wire:model.defer="name" 
                                class="w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all placeholder:text-slate-400 font-medium"
                                placeholder="Masukkan nama lengkap">
                            @error('name') <span class="text-xs text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="nip" class="text-sm font-bold text-slate-700 ml-1">NIP / ID Panitia</label>
                            <input type="text" id="nip" wire:model.defer="nip" 
                                class="w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all placeholder:text-slate-400 font-medium"
                                placeholder="Masukkan NIP (Opsional)">
                            @error('nip') <span class="text-xs text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="email" class="text-sm font-bold text-slate-700 ml-1">Alamat Email</label>
                        <input type="email" id="email" wire:model.defer="email" 
                            class="w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all placeholder:text-slate-400 font-medium"
                            placeholder="nama@email.com">
                        @error('email') <span class="text-xs text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 space-y-3">
                        <div class="flex items-center gap-2 text-slate-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <span class="text-xs font-bold uppercase tracking-wider">Konfirmasi Perubahan</span>
                        </div>
                        <div class="space-y-2">
                            <input type="password" id="password_for_profile" wire:model.defer="password_for_profile" 
                                class="w-full px-4 py-3 rounded-xl border-slate-200 bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all placeholder:text-slate-400 font-medium text-sm"
                                placeholder="Masukkan password Anda untuk menyimpan">
                            @error('password_for_profile') <span class="text-xs text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                            class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl shadow-lg shadow-blue-500/25 transition-all active:scale-95 flex items-center gap-2">
                            <span wire:loading.remove wire:target="updateProfile">Simpan Perubahan</span>
                            <span wire:loading wire:target="updateProfile">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <section class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden transition-all hover:shadow-md">
            <div class="p-6 sm:p-8">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">Ganti Password</h2>
                        <p class="text-sm text-slate-500">Gunakan password yang kuat untuk keamanan akun Anda.</p>
                    </div>
                </div>

                @if (session()->has('password_success'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-semibold">{{ session('password_success') }}</span>
                    </div>
                @endif

                <form wire:submit.prevent="updatePassword" class="space-y-6">
                    <div class="space-y-2">
                        <label for="current_password" class="text-sm font-bold text-slate-700 ml-1">Password Saat Ini</label>
                        <input type="password" id="current_password" wire:model.defer="current_password" 
                            class="w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all placeholder:text-slate-400 font-medium"
                            placeholder="••••••••">
                        @error('current_password') <span class="text-xs text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="new_password" class="text-sm font-bold text-slate-700 ml-1">Password Baru</label>
                            <input type="password" id="new_password" wire:model.defer="new_password" 
                                class="w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all placeholder:text-slate-400 font-medium"
                                placeholder="Min. 8 karakter">
                            @error('new_password') <span class="text-xs text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="new_password_confirmation" class="text-sm font-bold text-slate-700 ml-1">Konfirmasi Password Baru</label>
                            <input type="password" id="new_password_confirmation" wire:model.defer="new_password_confirmation" 
                                class="w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all placeholder:text-slate-400 font-medium"
                                placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                            class="px-8 py-3 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-2xl shadow-lg shadow-slate-500/25 transition-all active:scale-95 flex items-center gap-2">
                            <span wire:loading.remove wire:target="updatePassword">Ubah Password</span>
                            <span wire:loading wire:target="updatePassword">Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <!-- Right Column: Sidebar info -->
    <div class="space-y-6">
        <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-3xl p-8 text-white shadow-xl shadow-blue-500/20 relative overflow-hidden">
            <div class="relative z-10">
                <div class="w-16 h-16 bg-white/20 rounded-2xl backdrop-blur-md flex items-center justify-center mb-6 border border-white/30">
                    <span class="text-3xl font-extrabold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                </div>
                <h3 class="text-xl font-extrabold mb-1 truncate">{{ Auth::user()->name }}</h3>
                <p class="text-blue-100 text-sm font-medium mb-6">{{ Auth::user()->roles->first()->name ?? 'Panitia' }}</p>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-3 text-sm font-medium py-3 px-4 bg-white/10 rounded-xl backdrop-blur-sm border border-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span class="truncate">{{ Auth::user()->email }}</span>
                    </div>
                    @if(Auth::user()->nip)
                    <div class="flex items-center gap-3 text-sm font-medium py-3 px-4 bg-white/10 rounded-xl backdrop-blur-sm border border-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                        <span>{{ Auth::user()->nip }}</span>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Abstract shapes for background -->
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-32 h-32 bg-indigo-400/20 rounded-full blur-2xl"></div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
            <h4 class="text-sm font-bold text-slate-800 mb-4 px-2 uppercase tracking-wider">Tips Keamanan</h4>
            <div class="space-y-4">
                <div class="flex gap-3 p-3 rounded-2xl bg-blue-50/50">
                    <div class="flex-shrink-0 w-6 h-6 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600">
                        <span class="text-xs font-bold">1</span>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">Gunakan kombinasi huruf besar, kecil, angka, dan simbol untuk password yang kuat.</p>
                </div>
                <div class="flex gap-3 p-3 rounded-2xl bg-amber-50/50">
                    <div class="flex-shrink-0 w-6 h-6 rounded-lg bg-amber-100 flex items-center justify-center text-amber-600">
                        <span class="text-xs font-bold">2</span>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">Jangan bagikan akun Anda kepada siapapun. Setiap panitia harus memiliki akun masing-masing.</p>
                </div>
                <div class="flex gap-3 p-3 rounded-2xl bg-indigo-50/50">
                    <div class="flex-shrink-0 w-6 h-6 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600">
                        <span class="text-xs font-bold">3</span>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">Selalu lakukan logout setelah selesai menggunakan sistem untuk mencegah akses tidak sah.</p>
                </div>
            </div>
        </div>
    </div>
</div>
