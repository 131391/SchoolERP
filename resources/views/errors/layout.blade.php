<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title')</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,600|manrope:700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-surface text-on-surface min-h-screen flex items-center justify-center p-6">
        <div class="max-w-md w-full text-center">
            <div class="mb-8 flex justify-center">
                <x-application-logo class="h-16 w-16 fill-current text-primary/80" />
            </div>
            <h1 class="text-9xl font-display font-extrabold text-primary/10 select-none mb-[-2rem]">@yield('code')</h1>
            <h2 class="text-3xl font-display font-bold mb-4 relative z-10">@yield('title')</h2>
            <p class="text-on-surface-variant font-medium leading-relaxed mb-10">
                @yield('message')
            </p>
            <div class="flex flex-col gap-3">
                <a href="{{ url()->previous() == url()->current() ? url('/') : url()->previous() }}" class="inline-flex justify-center items-center px-6 py-3 bg-primary text-on-primary font-display font-bold rounded-xl shadow-ambient hover:bg-on-surface transition-all">
                    Return to safety
                </a>
                <a href="{{ route('dashboard') }}" class="text-sm font-sans font-bold uppercase tracking-widest text-on-surface-variant/60 hover:text-primary transition-colors">
                    Dashboard Overview
                </a>
            </div>
        </div>
    </body>
</html>
