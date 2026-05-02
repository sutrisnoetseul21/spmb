@extends('layouts.panitia')

@section('title', 'Cabut Berkas')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 text-center">
        <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-800 mb-2">Cabut Berkas</h2>
        <p class="text-slate-500 max-w-md mx-auto">Halaman ini akan segera hadir untuk memproses pembatalan pendaftaran dan penarikan berkas peserta.</p>
    </div>
@endsection
