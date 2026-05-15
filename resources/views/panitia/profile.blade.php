@extends('layouts.panitia')

@section('title', 'Profil Saya')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Pengaturan Profil</h1>
        <p class="text-slate-500 mt-1">Kelola informasi akun dan keamanan kata sandi Anda.</p>
    </div>

    <livewire:panitia.profile />
@endsection
