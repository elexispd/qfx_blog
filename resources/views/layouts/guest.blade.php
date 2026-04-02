<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? 'QFS DailyNews | Quantum Finance System' }}</title>
        <meta name="theme-color" content="#f6f7fb">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link href="{{ asset('css/style.css') }}" rel="stylesheet">
        @livewireStyles
    </head>
    <body class="font-sans antialiased text-slate-900 selection:bg-[color:var(--color-accent)]/25 selection:text-slate-950 relative min-h-screen flex flex-col bg-slate-50">
        <div class="site-bg" aria-hidden="true"></div>

        <main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>

        @livewireScripts
    </body>
</html>
