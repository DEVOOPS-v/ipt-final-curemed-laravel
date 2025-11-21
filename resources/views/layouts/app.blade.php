<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Curemed')</title>
    
    {{-- Lucide Icon --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
    <link 
    rel="stylesheet" 
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" 
    integrity="..." 
    crossorigin="anonymous" 
    referrerpolicy="no-referrer" 
    />

    {{-- 💡 ADDED: AOS CSS Link to the main layout --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @stack('styles')

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="font-sans antiliased bg-white text-gray-800">
    @include('partials.navbar')

    <main class="min-h-screen w-full">
        @yield('content')
    </main>

    @include('partials.footer')
    
    @vite(['resources/js/app.js'])

    {{-- 💡 ADDED: AOS Library Script (must be loaded before initialization) --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    {{-- 💡 ADDED: AOS Initialization Script (runs immediately) --}}
    <script>
        AOS.init({
            once: true,
            easing: 'ease-out-cubic',
            mirror: false,
            anchorPlacement: 'top-bottom',
        });
    </script>
    
    @stack('scripts')

    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="//unpkg.com/@alpinejs/intersect" defer></script>

</body>
</html>