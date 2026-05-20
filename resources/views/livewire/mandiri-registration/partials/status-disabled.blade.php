<!-- Box Pendaftaran Dinonaktifkan -->
<div class="flex items-center justify-center p-12 text-center min-h-[500px]">
    <div class="max-w-md w-full bg-white rounded-[3rem] shadow-2xl border border-slate-100 p-12 animate-in zoom-in-95 duration-500">
        <div class="w-24 h-24 bg-amber-100 rounded-3xl flex items-center justify-center mx-auto mb-8 text-amber-600 shadow-xl shadow-amber-100/50">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
        </div>
        <h3 class="text-3xl font-black text-slate-900 tracking-tight mb-4">
            {{ get_setting('pendaftaran_mandiri_closed_title', 'Pendaftaran Mandiri Ditutup') }}
        </h3>
        <p class="text-slate-600 font-bold leading-relaxed mb-10">
            {!! nl2br(e(get_setting('pendaftaran_mandiri_closed_desc', "Mohon maaf, pendaftaran secara mandiri saat ini sedang dinonaktifkan.\n\nPendaftaran hanya dilakukan oleh Panitia, silakan ke sekolah untuk melakukan pendaftaran."))) !!}
        </p>
        <a href="{{ url('/') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-slate-900 text-white rounded-2xl font-black shadow-xl shadow-slate-200 hover:bg-slate-800 transition-all active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            KEMBALI KE BERANDA
        </a>
    </div>
</div>
