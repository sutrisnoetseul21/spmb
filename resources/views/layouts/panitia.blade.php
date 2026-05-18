<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - {{ get_setting('site_name', 'SPMB') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Libraries -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/panitia-header.css') }}">
    
    @livewireStyles
    @stack('styles')

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--body-bg, #f8fafc); 
            min-height: 100vh;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    
    @include('panitia.partials.header')

    <main class="max-w-7xl mx-auto py-10 px-4">
        @yield('content')
    </main>

    @livewireScripts
    @livewireScripts
    @stack('scripts')
</body>
</html>
