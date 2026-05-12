<!-- Overlay Blokir Pendaftaran -->
<div class="absolute inset-0 z-[100] bg-white/80 backdrop-blur-md flex items-center justify-center p-6 text-center">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl border border-slate-100 p-10 animate-in zoom-in-95 duration-500">
        <div class="w-24 h-24 bg-rose-100 rounded-3xl flex items-center justify-center mx-auto mb-8 text-rose-600 shadow-lg shadow-rose-100">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
        </div>
        <h3 class="text-2xl font-black text-slate-900 tracking-tight mb-4">Mohon Maaf!</h3>
        <p class="text-slate-600 font-bold leading-relaxed mb-8">
            Anda sudah melakukan pendaftaran di sistem kami.<br>
            Status pendaftaran Anda saat ini adalah:
        </p>
        <div class="px-6 py-4 bg-slate-900 rounded-2xl mb-10 shadow-xl shadow-slate-200">
            <span class="text-xs font-black text-blue-400 uppercase tracking-[0.2em] block mb-1">STATUS SELEKSI</span>
            <span class="text-xl font-black text-white">
                @if($existingStatus == 'draft')
                    MENUNGGU VERIFIKASI PANITIA
                @elseif($existingStatus == 'verified')
                    DATA TELAH DIVERIFIKASI
                @elseif($existingStatus == 'accepted')
                    DITERIMA
                @elseif($existingStatus == 'rejected')
                    DITOLAK
                @elseif($existingStatus == 'reserve')
                    CADANGAN
                @else
                    {{ strtoupper(str_replace('_', ' ', $existingStatus)) }}
                @endif
            </span>
        </div>
        <a href="{{ route('student.dashboard') }}" class="block w-full py-4 bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] text-white rounded-2xl font-black shadow-xl shadow-blue-200 hover:brightness-110 transition-all active:scale-95">
            BUKA DASHBOARD SAYA
        </a>
    </div>
</div>
