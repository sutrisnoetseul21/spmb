@extends('layouts.panitia')

@section('title', 'Rekap & Laporan')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 text-center">
        <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-800 mb-2">Rekap & Laporan</h2>
        <p class="text-slate-500 max-w-md mx-auto">Halaman ini akan segera hadir untuk memudahkan Anda memantau rekapitulasi data dan mencetak laporan harian pendaftaran.</p>
    </div>
@endsection
