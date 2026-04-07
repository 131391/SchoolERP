<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'School ERP') }} - Admin Portal</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Inter:wght@100..900&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        [x-cloak] {
            display: none !important;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* Eliminate CLS: Set initial server-side widths for the expanded state */
        @media (min-width: 1024px) {
            .layout-main-content {
                padding-left: 16rem;
            }

            .layout-sidebar {
                width: 16rem;
            }
        }
    </style>
</head>

<body
    class="font-body antialiased text-on-surface bg-surface selection:bg-primary-container selection:text-on-primary-container overflow-x-hidden">
    {{--
    Layout State Nexus
    collapsed: Desktop sidebar state (Saved in localStorage)
    mobileShow: Mobile sidebar state (Drawer)
    --}}
    <div x-data="{ 
                collapsed: false,
                mobileShow: false,
                init() {
                    const saved = localStorage.getItem('sidebar_collapsed');
                    if (saved !== null) this.collapsed = JSON.parse(saved);
                    this.$watch('collapsed', value => localStorage.setItem('sidebar_collapsed', JSON.stringify(value)));
                }
            }" class="min-h-screen flex relative" x-cloak>
        <!-- Mobile Backdrop Overlay -->
        <div x-show="mobileShow" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="mobileShow = false"
            class="fixed inset-0 bg-on-surface/20 backdrop-blur-sm z-[55] lg:hidden"></div>

        <!-- Sidebar Navigation (Responsive) -->
        @include('layouts.sidebar')

        <!-- Main Viewport -->
        <div class="flex-1 flex flex-col transition-all duration-300 min-w-0 layout-main-content" :class="{ 
                    'lg:pl-64': !collapsed, 
                    'lg:pl-20': collapsed,
                    'pl-0': true
                }">
            @include('layouts.navigation')

            <!-- Page Content -->
            <main class="pt-24 pb-12 flex-1 flex flex-col gap-10 w-full">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="px-8 py-6 opacity-30 text-[10px] font-black uppercase tracking-widest pointer-events-none">
                {{ config('app.name') }} // Adaptive Infrastructure Protocol
            </footer>
        </div>
    </div>

    @livewireScripts
</body>

</html>