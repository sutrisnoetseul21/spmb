<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi & Pengumuman - {{ get_setting('site_name', 'SPMB') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/panitia-header.css') }}">
    <style>
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="antialiased bg-slate-50 font-['Plus_Jakarta_Sans'] text-slate-900 flex flex-col min-h-screen theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    @include('panitia.partials.header')

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10 flex-grow w-full">
        <div class="mb-10 text-center sm:text-left flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Verifikasi & Pengumuman</h1>
                <p class="text-slate-500 font-medium mt-2">Pusat kendali validasi data pendaftar dan persiapan hasil kelulusan.</p>
            </div>
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 rounded-xl text-[10px] font-black uppercase tracking-widest border border-emerald-100 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Zona Verifikator
            </div>
        </div>

        <div class="space-y-6">
            <!-- Tab Navigation -->
            <div class="bg-white p-2 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 flex flex-wrap gap-2 sticky top-20 z-40 backdrop-blur-md bg-white/90">
                <a href="{{ route('verifikasi-pengumuman', array_merge(request()->query(), ['tab' => 'verifikasi', 'page' => 1])) }}"
                   class="flex-1 min-w-[150px] px-4 py-3 rounded-2xl transition-all flex items-center justify-center gap-2 {{ $activeTab == 'verifikasi' ? 'bg-[#0f5bd7] text-white shadow-lg shadow-blue-200' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }}">
                    <span class="text-lg">🛡️</span>
                    <span class="text-xs font-black uppercase tracking-wider hidden sm:inline">Verifikasi Data Siswa</span>
                </a>
                <a href="{{ route('verifikasi-pengumuman', array_merge(request()->query(), ['tab' => 'pengumuman', 'page' => 1])) }}"
                   class="flex-1 min-w-[150px] px-4 py-3 rounded-2xl transition-all flex items-center justify-center gap-2 {{ $activeTab == 'pengumuman' ? 'bg-[#0f5bd7] text-white shadow-lg shadow-blue-200' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }}">
                    <span class="text-lg">📢</span>
                    <span class="text-xs font-black uppercase tracking-wider hidden sm:inline">Persiapan Pengumuman</span>
                </a>
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500 shadow-sm">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span class="text-xs font-bold">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-50 border border-red-100 text-red-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500 shadow-sm">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    <span class="text-xs font-bold">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Content Sections -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
                <!-- Header & Filters -->
                <form action="{{ route('verifikasi-pengumuman') }}" method="GET" class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row items-center justify-between gap-4">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">
                    <div class="flex-1 w-full max-w-md relative">
                        <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, NISN, atau no daftar..." class="w-full pl-12 pr-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-semibold text-sm transition-all placeholder-slate-400">
                    </div>
                    
                    <div class="w-full md:w-auto flex items-center gap-3">
                        <select name="path_id" onchange="this.form.submit()" class="w-full md:w-48 px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-xs text-slate-700 transition-all appearance-none cursor-pointer">
                            <option value="">Semua Jalur</option>
                            @foreach($paths as $path)
                                <option value="{{ $path->id }}" {{ $pathFilter == $path->id ? 'selected' : '' }}>{{ $path->nama }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-2xl font-bold text-xs uppercase tracking-wider shadow-lg shadow-blue-200 active:scale-95 transition-all">Cari</button>
                    </div>
                </form>

                @if($activeTab === 'pengumuman')
                    <div class="bg-blue-50/50 border-b border-blue-100 p-6 flex gap-4 overflow-x-auto snap-x hide-scrollbar">
                        @foreach($paths as $path)
                            <div class="min-w-[200px] flex-shrink-0 bg-white border border-blue-100 rounded-2xl p-4 shadow-sm snap-start">
                                <div class="flex justify-between items-end mb-2">
                                    <h5 class="text-xs font-black text-blue-900 uppercase tracking-wider">{{ $path->nama }}</h5>
                                    <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg">{{ $path->accepted_count }} / {{ $path->kuota ?: '∞' }}</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                    @php $percent = $path->kuota ? min(100, ($path->accepted_count / $path->kuota) * 100) : 0; @endphp
                                    <div class="bg-blue-500 h-2 rounded-full transition-all duration-1000" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form id="bulkActionForm" action="{{ route('verifikasi-pengumuman.bulk-verify') }}" method="POST">
                    @csrf
                    @if($activeTab === 'verifikasi')
                    <div class="px-6 py-3 border-b border-slate-100 bg-emerald-50/30 flex justify-end">
                         <button type="submit" onclick="return confirm('Anda yakin ingin meluluskan siswa yang dipilih?')" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-emerald-200 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Verifikasi Massal
                        </button>
                    </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200">
                                    @if($activeTab === 'verifikasi')
                                    <th class="p-4 w-12 text-center">
                                        <input type="checkbox" onclick="toggleAll(this)" class="w-5 h-5 border-2 border-slate-300 rounded cursor-pointer">
                                    </th>
                                    @endif
                                    <th class="p-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pendaftar</th>
                                    <th class="p-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Ranking</th>
                                    <th class="p-4 text-[10px] font-black text-slate-400 uppercase tracking-widest hidden lg:table-cell">Jalur</th>
                                    <th class="p-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                                    <th class="p-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($students as $student)
                                    <tr class="hover:bg-slate-50 transition-colors group">
                                        @if($activeTab === 'verifikasi')
                                        <td class="p-4 text-center">
                                            <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="student-checkbox w-5 h-5 border-2 border-slate-300 rounded cursor-pointer">
                                        </td>
                                        @endif
                                        <td class="p-4">
                                            <div class="font-bold text-slate-900 text-sm mb-0.5">{{ $student->nama_lengkap }}</div>
                                            <div class="text-[10px] text-slate-500 font-medium tracking-wider">
                                                NISN: <span class="font-bold text-slate-700">{{ $student->nisn }}</span> • Reg: <span class="font-bold text-slate-700">{{ $student->no_pendaftaran ?? '-' }}</span>
                                                @if($student->admissionPath?->dasar_seleksi === 'nilai')
                                                    • Nilai: <span class="font-bold text-blue-600">{{ $student->grade->skor_akhir ?? '0' }}</span>
                                                @else
                                                    • Jarak: <span class="font-bold text-emerald-600">{{ number_format($student->jarak_sekolah_meter ?? 0, 0, ',', '.') }}m</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="p-4 text-center">
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-100 text-slate-700 text-xs font-black border border-slate-200">
                                                {{ $student->rank_number }}
                                            </span>
                                        </td>
                                        <td class="p-4 hidden lg:table-cell">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200">
                                                {{ $student->admissionPath?->nama ?? 'Belum Dipilih' }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-center">
                                            @if($student->status_seleksi === 'accepted')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Diterima
                                                </span>
                                            @elseif($student->status_seleksi === 'rejected')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-red-50 text-red-600 border border-red-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Ditolak
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-amber-50 text-amber-600 border border-amber-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Menunggu
                                                </span>
                                            @endif
                                        </td>
                                        <td class="p-4 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                @if($activeTab === 'verifikasi')
                                                    <!-- Terima Action -->
                                                    <form id="verify-accept-{{ $student->id }}" action="{{ route('verifikasi-pengumuman.verify', $student->id) }}" method="POST" class="hidden">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="status" value="accepted">
                                                    </form>
                                                    <button type="submit" form="verify-accept-{{ $student->id }}" class="p-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-xl transition-colors" title="Terima/Valid">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                    </button>

                                                    <!-- Tolak Action -->
                                                    <form id="verify-reject-{{ $student->id }}" action="{{ route('verifikasi-pengumuman.verify', $student->id) }}" method="POST" class="hidden">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="status" value="rejected">
                                                    </form>
                                                    <button type="submit" form="verify-reject-{{ $student->id }}" class="p-2 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-xl transition-colors" title="Tolak">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                @else
                                                    <form id="revert-{{ $student->id }}" action="{{ route('verifikasi-pengumuman.verify', $student->id) }}" method="POST" class="hidden">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="status" value="verified">
                                                    </form>
                                                    <button type="submit" form="revert-{{ $student->id }}" class="text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-red-500 transition-colors" onclick="return confirm('Batalkan status diterima siswa ini?')">
                                                        Batal Terima
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-12 text-center">
                                            <div class="w-16 h-16 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">🔍</div>
                                            <h3 class="text-sm font-bold text-slate-700 mb-1">Tidak ada data siswa</h3>
                                            <p class="text-xs text-slate-400">Belum ada siswa yang sesuai dengan kriteria filter saat ini.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </form>

                <!-- Pagination -->
                @if($students->hasPages())
                    <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                        {{ $students->links() }}
                    </div>
                @endif
            </div>
        </div>
    </main>

    <footer class="mt-auto py-6 text-center text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] bg-white border-t border-slate-100">
        &copy; {{ date('Y') }} {{ get_setting('site_name', 'SPMB') }}
    </footer>

    <script>
        function toggleAll(master) {
            const checkboxes = document.getElementsByClassName('student-checkbox');
            for (let i = 0; i < checkboxes.length; i++) {
                checkboxes[i].checked = master.checked;
            }
        }
    </script>
</body>
</html>
