<div class="p-8 space-y-8 animate-in fade-in duration-500" wire:key="tab-dashboard-siswa">
    <!-- Header -->
    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div class="space-y-1">
            <h4 class="text-xs font-black text-[#0f5bd7] uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 bg-[#0f5bd7] rounded-full"></span>
                Pengaturan Dashboard Siswa
            </h4>
            <p class="text-[11px] text-slate-500 font-bold">Kelola aksesibilitas dan alur pendaftaran mandiri yang dilakukan oleh calon siswa.</p>
        </div>
    </div>

    <!-- Settings Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Pendaftaran Mandiri Toggle Card -->
        <div class="bg-gradient-to-br from-white to-slate-50 p-6 rounded-3xl border-2 border-slate-200 flex flex-col justify-between hover:border-blue-200 transition-all duration-300 shadow-sm relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-[0.03] group-hover:opacity-[0.05] transition-opacity duration-300">
                <span class="text-8xl">📝</span>
            </div>
            
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl shadow-sm border border-blue-100/50">
                        📝
                    </div>
                    <div>
                        <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Pendaftaran Mandiri</h5>
                        <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mt-0.5">Status Registrasi Online</p>
                    </div>
                </div>
                
                <p class="text-[11px] font-bold text-slate-500 leading-relaxed">
                    Jika fitur ini **diaktifkan**, calon siswa dapat melakukan registrasi akun secara mandiri dan mengisi formulir pendaftaran secara online. 
                    Jika **dinonaktifkan**, registrasi ditutup dan seluruh data siswa baru harus diinput secara manual melalui Panitia Sekolah.
                </p>
            </div>

            <div class="mt-6 flex items-center justify-between bg-white px-5 py-4 rounded-2xl border border-slate-200 shadow-sm">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Akses Registrasi</span>
                    <p class="text-xs font-bold {{ $enable_pendaftaran_mandiri ? 'text-emerald-600' : 'text-rose-500' }}">
                        {{ $enable_pendaftaran_mandiri ? 'Terbuka Untuk Umum' : 'Ditutup (Hanya Panitia)' }}
                    </p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="enable_pendaftaran_mandiri" class="sr-only peer">
                    <div class="w-12 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0f5bd7] shadow-inner"></div>
                </label>
            </div>
        </div>

        <!-- Information & Documentation Card -->
        <div class="bg-gradient-to-br from-blue-50/20 to-indigo-50/10 p-6 rounded-3xl border border-slate-100 flex flex-col justify-between shadow-sm relative overflow-hidden group">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-2xl shadow-sm border border-indigo-100/50">
                        💡
                    </div>
                    <div>
                        <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Panduan Alur Siswa</h5>
                        <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mt-0.5">Informasi Integrasi</p>
                    </div>
                </div>
                
                <div class="space-y-2">
                    <p class="text-[11px] font-medium text-slate-500 leading-relaxed">
                        Perubahan pada pengaturan ini akan langsung berdampak pada halaman depan (welcome page) dan form registrasi akun calon siswa.
                    </p>
                    <ul class="space-y-1.5 pt-2">
                        <li class="flex items-start gap-2 text-[10px] font-bold text-slate-600">
                            <span class="text-blue-500 mt-0.5">•</span>
                            <span>Tombol "Daftar Sekarang" pada halaman utama otomatis disembunyikan bila ditutup.</span>
                        </li>
                        <li class="flex items-start gap-2 text-[10px] font-bold text-slate-600">
                            <span class="text-blue-500 mt-0.5">•</span>
                            <span>Siswa yang sudah memiliki akun tetap dapat login untuk memantau status seleksi.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-6 p-4 bg-indigo-50/40 rounded-2xl border border-indigo-100/50 flex items-center gap-3">
                <span class="text-lg">🛡️</span>
                <p class="text-[9px] font-bold text-indigo-800 leading-normal">
                    Pengamanan sistem bawaan akan menolak setiap percobaan pendaftaran melalui endpoint API/Web jika fitur ini dinonaktifkan.
                </p>
            </div>
        </div>
    </div>

    <!-- Custom Text Customization Form -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
        <div class="border-b border-slate-100 pb-3">
            <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Kustomisasi Teks Banner & Pengumuman</h5>
            <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mt-0.5">Teks Dinamis Portal Siswa</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Text settings when OPEN -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 text-[#0f5bd7]">
                    <span class="text-sm">🟢</span>
                    <h6 class="text-xs font-black uppercase tracking-wider">Ketika Pendaftaran dibuka</h6>
                </div>
                
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Judul Banner Terbuka</label>
                    <input type="text" wire:model="pendaftaran_mandiri_open_title" placeholder="Contoh: Pendaftaran Mandiri SPMB Telah Dibuka!" 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Deskripsi Banner Terbuka</label>
                    <textarea wire:model="pendaftaran_mandiri_open_desc" rows="3" placeholder="Contoh: Ayo, jangan lewatkan kesempatan ini! Segera daftarkan diri Anda." 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none resize-none"></textarea>
                </div>
            </div>

            <!-- Text settings when CLOSED -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 text-rose-500">
                    <span class="text-sm">🔴</span>
                    <h6 class="text-xs font-black uppercase tracking-wider">Ketika Pendaftaran ditutup</h6>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Judul Banner/Halaman Tertutup</label>
                    <input type="text" wire:model="pendaftaran_mandiri_closed_title" placeholder="Contoh: Pendaftaran Mandiri Ditutup" 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Deskripsi Banner/Halaman Tertutup</label>
                    <textarea wire:model="pendaftaran_mandiri_closed_desc" rows="3" placeholder="Contoh: Mohon maaf, pendaftaran mandiri saat ini sedang dinonaktifkan." 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none resize-none"></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Text Customization Form -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6 mt-6">
        <div class="border-b border-slate-100 pb-3">
            <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Kustomisasi Status Siswa</h5>
            <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mt-0.5">Teks Dinamis Berdasarkan Status Seleksi (Kosongkan untuk bawaan sistem)</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Text settings when DRAFT -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 text-amber-500">
                    <span class="text-sm">⏳</span>
                    <h6 class="text-xs font-black uppercase tracking-wider">Status: Menunggu Verifikasi (Draft)</h6>
                </div>
                
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Judul Banner Status Draft</label>
                    <input type="text" wire:model="pendaftaran_mandiri_draft_title" placeholder="Contoh: Pendaftaran Anda Berhasil!" 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Deskripsi Banner Status Draft</label>
                    <textarea wire:model="pendaftaran_mandiri_draft_desc" rows="3" placeholder="Contoh: Silakan serahkan Kode Pendaftaran di bawah ini kepada Panitia..." 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none resize-none"></textarea>
                </div>
            </div>

            <!-- Text settings when VERIFIED -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 text-emerald-500">
                    <span class="text-sm">✅</span>
                    <h6 class="text-xs font-black uppercase tracking-wider">Status: Terverifikasi</h6>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Judul Banner Status Terverifikasi</label>
                    <input type="text" wire:model="pendaftaran_mandiri_verified_title" placeholder="Contoh: Selamat! Pendaftaran Terverifikasi" 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Deskripsi Banner Status Terverifikasi</label>
                    <textarea wire:model="pendaftaran_mandiri_verified_desc" rows="3" placeholder="Contoh: Pendaftaran Anda sudah diverifikasi oleh Panitia..." 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none resize-none"></textarea>
                </div>
            </div>

            <!-- Text settings when ACCEPTED -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 text-emerald-600">
                    <span class="text-sm">🎉</span>
                    <h6 class="text-xs font-black uppercase tracking-wider">Status: Diterima (Lulus)</h6>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Judul Banner Status Diterima</label>
                    <input type="text" wire:model="pendaftaran_mandiri_accepted_title" placeholder="Contoh: Selamat! Anda Diterima" 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Deskripsi Banner Status Diterima</label>
                    <textarea wire:model="pendaftaran_mandiri_accepted_desc" rows="3" placeholder="Contoh: Anda dinyatakan lulus seleksi..." 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none resize-none"></textarea>
                </div>
            </div>

            <!-- Text settings when REJECTED -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 text-rose-600">
                    <span class="text-sm">❌</span>
                    <h6 class="text-xs font-black uppercase tracking-wider">Status: Ditolak (Tidak Lulus)</h6>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Judul Banner Status Ditolak</label>
                    <input type="text" wire:model="pendaftaran_mandiri_rejected_title" placeholder="Contoh: Status: Tidak Diterima" 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Deskripsi Banner Status Ditolak</label>
                    <textarea wire:model="pendaftaran_mandiri_rejected_desc" rows="3" placeholder="Contoh: Mohon maaf, Anda dinyatakan tidak lulus seleksi..." 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none resize-none"></textarea>
                </div>
            </div>

            <!-- Text settings when WITHDRAWN -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 text-slate-600">
                    <span class="text-sm">📁</span>
                    <h6 class="text-xs font-black uppercase tracking-wider">Status: Cabut Berkas</h6>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Judul Banner Status Cabut Berkas</label>
                    <input type="text" wire:model="pendaftaran_mandiri_withdrawn_title" placeholder="Contoh: Status: Berkas Dicabut" 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Deskripsi Banner Status Cabut Berkas</label>
                    <textarea wire:model="pendaftaran_mandiri_withdrawn_desc" rows="3" placeholder="Contoh: Anda telah mencabut berkas pendaftaran Anda." 
                        class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all outline-none resize-none"></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- MODE VERIFIKASI PENDAFTARAN                                   -->
    <!-- ============================================================ -->
    <div class="bg-white p-8 rounded-3xl border-2 {{ $enable_mode_verifikasi ? 'border-amber-400 shadow-amber-100' : 'border-slate-200' }} shadow-sm space-y-6 mt-6 transition-all duration-300">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
            <div>
                <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight flex items-center gap-2">
                    🔒 Mode Verifikasi Pendaftaran
                </h5>
                <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mt-0.5">Kontrol Tampilan Dashboard Siswa Secara Global</p>
            </div>
            @if($enable_mode_verifikasi)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-500 text-white rounded-xl text-[9px] font-black uppercase tracking-widest animate-pulse">
                    ⚠️ SEDANG AKTIF
                </span>
            @endif
        </div>

        <!-- Toggle Card -->
        <div class="bg-gradient-to-br from-amber-50/60 to-orange-50/40 p-6 rounded-3xl border-2 {{ $enable_mode_verifikasi ? 'border-amber-300' : 'border-slate-200' }} flex flex-col justify-between hover:border-amber-200 transition-all duration-300 shadow-sm relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-[0.04] group-hover:opacity-[0.07] transition-opacity duration-300">
                <span class="text-8xl">🔒</span>
            </div>

            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center text-2xl shadow-sm border border-amber-200/50">
                        🔒
                    </div>
                    <div>
                        <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Mode Verifikasi</h5>
                        <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mt-0.5">Tampilan Global Dashboard Siswa</p>
                    </div>
                </div>

                <p class="text-[11px] font-bold text-slate-500 leading-relaxed">
                    Ketika <strong class="text-amber-600">DIAKTIFKAN</strong>, semua siswa yang login akan melihat layar khusus "Pendaftaran Sedang dalam Tahap Verifikasi" — seluruh menu dashboard (Cek Data, Cek Status, dll) akan <strong>disembunyikan</strong> sampai mode ini dinonaktifkan.<br><br>
                    Gunakan fitur ini saat proses verifikasi berkas sedang berlangsung dan Anda tidak ingin siswa mengakses menu apapun.
                </p>

                <div class="p-3 bg-amber-50 rounded-2xl border border-amber-200 flex items-center gap-2">
                    <span class="text-base">⚠️</span>
                    <p class="text-[9px] font-bold text-amber-800 leading-normal">
                        Mode ini bersifat global dan akan berdampak pada <strong>semua</strong> siswa yang login, termasuk yang sudah terdaftar maupun yang baru login via Google.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-between bg-white px-5 py-4 rounded-2xl border {{ $enable_mode_verifikasi ? 'border-amber-300' : 'border-slate-200' }} shadow-sm">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Mode</span>
                    <p class="text-xs font-bold {{ $enable_mode_verifikasi ? 'text-amber-600' : 'text-emerald-600' }}">
                        {{ $enable_mode_verifikasi ? '🔒 Aktif — Dashboard siswa terkunci' : '✅ Tidak Aktif — Dashboard normal' }}
                    </p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model.live="enable_mode_verifikasi" class="sr-only peer">
                    <div class="w-12 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500 shadow-inner"></div>
                </label>
            </div>
        </div>

        <!-- Kustomisasi Teks Mode Verifikasi -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-1.5">
                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Judul Halaman Mode Verifikasi</label>
                <input type="text" wire:model="mode_verifikasi_title"
                    placeholder="Contoh: Pendaftaran Sedang dalam Tahap Verifikasi"
                    class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-amber-400 rounded-2xl font-bold text-xs transition-all outline-none">
                <p class="text-[9px] text-slate-400 font-bold">Kosongkan untuk menggunakan teks default sistem.</p>
            </div>
            <div class="space-y-1.5">
                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Deskripsi Halaman Mode Verifikasi</label>
                <textarea wire:model="mode_verifikasi_desc" rows="3"
                    placeholder="Contoh: Sistem pendaftaran saat ini sedang dalam proses verifikasi berkas oleh panitia. Silakan pantau kembali secara berkala."
                    class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-amber-400 rounded-2xl font-bold text-xs transition-all outline-none resize-none"></textarea>
            </div>
        </div>
    </div>

    <!-- Action Bar -->
    <div class="flex justify-end pt-8 border-t border-slate-100">
        <button 
            wire:click="saveFeatureConfig" 
            class="group flex items-center gap-3 px-8 py-3.5 bg-[#0f5bd7] hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:brightness-110 shadow-lg shadow-blue-200 transition-all active:scale-95 duration-300"
        >
            <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            Simpan Pengaturan Dashboard
        </button>
    </div>
</div>
