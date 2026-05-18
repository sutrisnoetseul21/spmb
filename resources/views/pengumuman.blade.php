<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengumuman Hasil Seleksi - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/frontend-header.css') }}">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .mesh-gradient {
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(56, 189, 248, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(99, 102, 241, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(232, 121, 249, 0.15) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(56, 189, 248, 0.15) 0px, transparent 50%);
        }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .gradient-text {
            background: linear-gradient(to right, #2563eb, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
        }
    </style>
</head>
<body class="mesh-gradient text-slate-900 min-h-screen selection:bg-blue-500/30 theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    @include('frontend.partials.header')

    <main class="max-w-4xl mx-auto px-6 py-24 md:py-32">
        {{-- Hero Branding --}}
        <div class="flex flex-col md:flex-row items-center justify-between gap-8 mb-16">
            <div class="flex-1 text-center md:text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/50 border border-white rounded-full text-[10px] font-bold uppercase tracking-widest text-blue-600 mb-4 shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                    </span>
                    Update Realtime
                </div>
                <h1 class="text-3xl md:text-4xl font-black text-slate-900 leading-tight mb-4 uppercase">
                    PENGUMUMAN SELEKSI PENERIMAAN SISWA BARU <br><span class="gradient-text">{{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</span>
                </h1>
                <p class="text-slate-500 text-sm md:text-base max-w-md leading-relaxed">
                    Selamat datang di portal pengumuman resmi. Silakan periksa status pendaftaran Anda dengan memasukkan nomor pendaftaran di bawah ini.
                </p>
            </div>
            
            <div class="hidden md:flex flex-col items-end text-right">
                @if($currentSchool && $currentSchool->logo)
                    <img src="{{ asset('storage/' . $currentSchool->logo) }}" class="h-24 w-auto mb-4 drop-shadow-xl" alt="Logo">
                @endif
                <div class="text-sm font-bold text-slate-900">{{ $currentSchool->nama_sekolah ?? 'Portal SPMB' }}</div>
                <div class="text-[10px] text-slate-400 max-w-[200px] mt-1 uppercase tracking-tighter">{{ $currentSchool->alamat ?? '' }}</div>
            </div>
        </div>

        {{-- Search Section --}}
        <div class="glass rounded-3xl p-2 mb-12 shadow-2xl shadow-blue-500/10">
            <form class="flex flex-col md:flex-row gap-2" method="GET" action="{{ public_url('/pengumuman') }}">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="no_pendaftaran" 
                        class="w-full pl-12 pr-6 py-5 bg-white/50 border-transparent rounded-2xl text-sm font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none" 
                        placeholder="Masukkan Nomor Pendaftaran Anda..." 
                        value="{{ request('no_pendaftaran') }}">
                </div>
                <button type="submit" 
                    class="px-10 py-5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-sm font-extrabold rounded-2xl hover:shadow-xl hover:shadow-blue-500/20 hover:-translate-y-0.5 transition-all active:scale-95">
                    Cek Status Seleksi
                </button>
            </form>
        </div>

        {{-- Main Content Area --}}
        <div class="relative min-h-[400px]">
            @if(!$isEnabled)
                {{-- Waiting State --}}
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="relative mb-8">
                        <div class="absolute inset-0 bg-amber-400/20 blur-3xl rounded-full"></div>
                        <div class="relative w-24 h-24 bg-amber-50 text-amber-500 rounded-3xl flex items-center justify-center text-4xl shadow-inner border border-amber-100">
                            🔒
                        </div>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 mb-2">Pengumuman Belum Dibuka</h2>
                    <p class="text-slate-500 text-sm max-w-sm mx-auto mb-10 leading-relaxed">
                        Mohon maaf, pengumuman hasil seleksi belum dapat diakses saat ini.
                    </p>
                    
                    @if($tanggalPengumuman)
                    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm inline-block mb-10">
                        <div class="text-[10px] uppercase tracking-widest font-bold text-slate-400 mb-2">Pengumuman Pada Tanggal:</div>
                        <div class="text-xl font-black text-blue-600">
                            📆 {{ \Carbon\Carbon::parse($tanggalPengumuman)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                    @endif

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ public_url('/informasi') }}" class="px-8 py-3 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-slate-800 transition-all">Lihat Jadwal Lengkap</a>
                        <a href="{{ public_url('/') }}" class="px-8 py-3 bg-white text-slate-600 text-xs font-bold rounded-xl border border-slate-200 hover:bg-slate-50 transition-all">Kembali Beranda</a>
                    </div>
                </div>

            @elseif(request('no_pendaftaran'))
                @if($result)
                    {{-- Result Found --}}
                    @php
                        $status = $result['status'];
                        $isAccepted = in_array($status, ['accepted', 'diterima']);
                        $isReserve = in_array($status, ['reserve', 'cadangan']);
                        $isRejected = in_array($status, ['verified_tidak', 'tidak']);
                        
                        $theme = [
                            'accepted' => ['bg' => 'from-emerald-600 to-teal-600', 'light' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-100', 'icon' => '🎉', 'title' => 'SELAMAT!'],
                            'reserve' => ['bg' => 'from-blue-600 to-indigo-600', 'light' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-100', 'icon' => '📋', 'title' => 'CADANGAN'],
                            'rejected' => ['bg' => 'from-slate-700 to-slate-900', 'light' => 'bg-slate-50', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'icon' => '📭', 'title' => 'INFO SELEKSI'],
                        ];
                        
                        $currentTheme = $isAccepted ? $theme['accepted'] : ($isReserve ? $theme['reserve'] : $theme['rejected']);
                    @endphp

                    <div class="">
                        {{-- Result Header Card --}}
                        <div class="bg-gradient-to-br {{ $currentTheme['bg'] }} rounded-[2rem] p-8 md:p-12 text-white shadow-2xl relative overflow-hidden mb-8">
                            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-20 -mt-20 blur-3xl"></div>
                            <div class="absolute bottom-0 left-0 w-48 h-48 bg-black/10 rounded-full -ml-10 -mb-10 blur-2xl"></div>
                            
                            <div class="relative z-10 flex flex-col items-center text-center">
                                <div class="text-6xl mb-6 drop-shadow-lg">{{ $currentTheme['icon'] }}</div>
                                <h2 class="text-4xl font-black mb-2 tracking-tight">{{ $currentTheme['title'] }}</h2>
                                <p class="text-white/80 font-medium mb-8 max-w-md">
                                    @if($isAccepted)
                                        Anda dinyatakan <span class="text-white underline decoration-white/30 underline-offset-4">DITERIMA</span> sebagai peserta didik baru di {{ $result['school_name'] }}.
                                    @elseif($isReserve)
                                        Anda masuk dalam daftar <span class="text-white underline decoration-white/30 underline-offset-4">CADANGAN</span> (Waiting List).
                                    @else
                                        Terima kasih telah berpartisipasi. Saat ini status pendaftaran Anda: <span class="text-white font-bold uppercase">{{ str_replace('_', ' ', $status) }}</span>.
                                    @endif
                                </p>
                                
                                <div class="flex flex-wrap justify-center gap-4">
                                    @if($isAccepted)
                                        <a href="{{ public_url('/informasi') }}" class="px-8 py-3 bg-white text-emerald-600 text-xs font-black rounded-xl shadow-lg hover:scale-105 transition-all">PANDUAN DAFTAR ULANG</a>
                                    @elseif($isReserve)
                                        <a href="{{ public_url('/informasi') }}" class="px-8 py-3 bg-white text-blue-600 text-xs font-black rounded-xl shadow-lg hover:scale-105 transition-all">PANDUAN CADANGAN</a>
                                    @else
                                        <a href="{{ public_url('/peringkat') }}" class="px-8 py-3 bg-white text-slate-900 text-xs font-black rounded-xl shadow-lg hover:scale-105 transition-all">LIHAT PERINGKAT UMUM</a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Details Grid --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            {{-- Profile Info --}}
                            <div class="md:col-span-2 glass rounded-3xl p-8 border border-white">
                                <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-6 flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Informasi Pendaftar
                                </h3>
                                <div class="space-y-6">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <span class="text-slate-400 text-xs font-medium">Nama Lengkap</span>
                                        <span class="text-slate-900 font-extrabold text-sm sm:text-base">{{ $result['nama_lengkap'] }}</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <span class="text-slate-400 text-xs font-medium">Nomor Pendaftaran</span>
                                        <span class="px-3 py-1 bg-slate-100 rounded-lg text-slate-700 font-mono text-xs font-bold">{{ $result['no_pendaftaran'] }}</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <span class="text-slate-400 text-xs font-medium">Jalur Pendaftaran</span>
                                        <span class="text-slate-900 font-extrabold text-sm">{{ $result['path_name'] }}</span>
                                    </div>
                                    <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <span class="text-slate-400 text-xs font-medium">Sekolah Tujuan</span>
                                        <span class="text-blue-600 font-black text-sm uppercase">{{ $result['school_name'] }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Stats/Ranking --}}
                            <div class="glass rounded-3xl p-8 border border-white flex flex-col justify-center text-center">
                                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Peringkat Anda</div>
                                <div class="text-6xl font-black text-slate-900 mb-1 tracking-tighter">#{{ $result['ranking'] }}</div>
                                <div class="text-[10px] font-bold text-slate-400 mb-8 italic">Dari {{ $result['total_pendaftar'] }} Pendaftar</div>
                                
                                <div class="h-px bg-slate-100 w-full mb-6"></div>
                                
                                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ $result['dasar_seleksi'] === 'jarak' ? 'Jarak Tempuh' : 'Skor Akhir' }}</div>
                                <div class="text-xl font-extrabold text-blue-600">
                                    {{ $result['dasar_seleksi'] === 'jarak' ? number_format((float) $result['skor_raw']) . 'm' : $result['skor'] }}
                                </div>
                            </div>
                        </div>

                        @if($isReserve || $isRejected)
                        <div class="mt-8 p-6 bg-white/50 border border-white rounded-2xl flex items-start gap-4">
                            <div class="text-xl">💡</div>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                <strong>Catatan:</strong> Hasil seleksi ini bersifat final berdasarkan data yang diverifikasi oleh panitia. Jika terdapat pertanyaan lebih lanjut, silakan hubungi pusat bantuan atau kunjungi sekolah tujuan.
                            </p>
                        </div>
                        @endif
                    </div>

                @else
                    {{-- Not Found State --}}
                    <div class="flex flex-col items-center justify-center py-20 text-center">
                        <div class="w-20 h-20 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center text-3xl mb-6 shadow-sm border border-rose-100">
                            🔍
                        </div>
                        <h2 class="text-xl font-black text-slate-900 mb-2">Data Tidak Ditemukan</h2>
                        <p class="text-slate-500 text-sm max-w-xs mx-auto">
                            Nomor pendaftaran <span class="font-bold text-rose-600">"{{ request('no_pendaftaran') }}"</span> tidak terdaftar di sistem kami.
                        </p>
                        <div class="mt-8 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Periksa kembali penulisan nomor Anda</div>
                    </div>
                @endif

            @else
                {{-- Empty/Instructions State --}}
                <div class="flex flex-col items-center justify-center py-32 text-center opacity-50">
                    <div class="text-6xl mb-6 opacity-30">🔍</div>
                    <h3 class="text-lg font-black text-slate-900 mb-2 tracking-tight">Menunggu Input Anda</h3>
                    <p class="text-slate-500 text-xs">Silakan masukkan nomor pendaftaran di atas untuk memulai pencarian.</p>
                </div>
            @endif
        </div>

        {{-- Signature Section --}}
        <div class="mt-32 pt-16 border-t border-slate-200/50 flex flex-col md:flex-row justify-between items-end gap-12">
            <div class="max-w-xs text-center md:text-left">
                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-4">Verifikasi Digital</div>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white rounded-lg border border-slate-100 flex items-center justify-center text-xl shadow-sm">🛡️</div>
                    <div class="text-[10px] text-slate-500 leading-tight">
                        Dokumen ini diterbitkan secara elektronik oleh sistem SPMB Terpusat dan merupakan data resmi yang valid.
                    </div>
                </div>
            </div>

            <div class="text-center w-full md:w-64">
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-12">
                    {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->kelurahan ?? 'Kelurahan' : 'Kelurahan' }}, {{ now()->translatedFormat('d F Y') }}
                </div>
                <div class="relative inline-block mb-12">
                    {{-- Placeholder for QR or Digital Signature --}}
                    <div class="absolute inset-0 bg-blue-500/5 blur-xl rounded-full"></div>
                    <div class="relative text-[10px] text-blue-600/30 font-serif italic">Digital Signature Verified</div>
                </div>
                <div class="text-sm font-black text-slate-900">
                    {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_ketua_panitia ?? '................................' : '................................' }}
                </div>
                <div class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-tighter">
                    NIP. {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nip_ketua_panitia ?? '....................' : '....................' }}
                </div>
            </div>
        </div>
    </main>

    <footer class="max-w-4xl mx-auto px-6 py-12 text-center">
        <div class="h-px bg-slate-200/50 w-full mb-8"></div>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.3em]">
            &copy; {{ date('Y') }} {{ $currentSchool->nama_sekolah ?? 'Portal SPMB' }} • Digital Excellence
        </p>
    </footer>

    <script>
        // Simple entrance animations for a smoother feel
        document.addEventListener('DOMContentLoaded', () => {
            console.log('Modern Portal Loaded');
        });
    </script>
</body>
</html>