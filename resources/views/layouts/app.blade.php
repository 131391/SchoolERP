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
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Inter:wght@100..900&display=swap"
        rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        [x-cloak],
        [data-x-cloak] {
            display: none !important;
        }

        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined' !important;
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            font-weight: 400 !important;
            font-style: normal;
            font-size: 24px;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            display: inline-flex;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;
            min-height: 24px;
            min-width: 24px;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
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
                theme: 'modern',
                accent: '#2563eb',
                settingsOpen: false,
                init() {
                    const saved = localStorage.getItem('sidebar_collapsed');
                    if (saved !== null) this.collapsed = JSON.parse(saved);
                    const savedTheme = localStorage.getItem('erp_theme');
                    if (savedTheme) this.theme = savedTheme;
                    const savedAccent = localStorage.getItem('erp_accent');
                    if (savedAccent) this.accent = savedAccent;
                    this.$watch('collapsed', value => localStorage.setItem('sidebar_collapsed', JSON.stringify(value)));
                    this.$watch('theme', value => localStorage.setItem('erp_theme', value));
                    this.$watch('accent', value => localStorage.setItem('erp_accent', value));
                },
                hexToRgb(hex) {
                    let value = hex.replace('#', '');
                    if (value.length === 3) {
                        value = value.split('').map(c => c + c).join('');
                    }
                    const int = parseInt(value, 16);
                    return [ (int >> 16) & 255, (int >> 8) & 255, int & 255 ];
                },
                hexToRgba(hex, alpha) {
                    const [r, g, b] = this.hexToRgb(hex);
                    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
                },
                sidebarBg() {
                    return this.hexToRgba(this.accent, 0.16);
                },
                headerBg() {
                    return this.hexToRgba(this.accent, 0.08);
                }
            }" :class="`min-h-screen flex relative theme-${theme}`" :style="{ '--erp-accent': accent, '--erp-sidebar-bg': sidebarBg(), '--erp-header-bg': headerBg() }" x-cloak>
        <!-- Mobile Backdrop Overlay -->
        <div x-show="mobileShow" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="mobileShow = false"
            class="fixed inset-0 bg-on-surface/20 backdrop-blur-sm z-[55] lg:hidden"></div>

        <!-- Sidebar Navigation (Responsive) -->
        @include('layouts.sidebar')

        <!-- Main Viewport -->
        <div class="flex-1 flex flex-col transition-all duration-300 min-w-0 w-full layout-main-content" :class="{ 
                    'lg:pl-64': !collapsed, 
                    'lg:pl-20': collapsed
                }">
            @include('layouts.navigation')

        <button
            @click="collapsed = !collapsed"
            class="hidden lg:inline-flex fixed top-5 z-[70] items-center justify-center w-10 h-10 rounded-full border border-surface-container-high bg-surface text-on-surface-variant hover:bg-surface-container-high transition-all shadow-sm"
            :style="collapsed ? 'left: calc(5rem - 1.25rem)' : 'left: calc(16rem - 1.25rem)'"
            aria-label="Toggle sidebar"
        >
            <span class="text-lg font-bold transition-transform duration-500" x-text="collapsed ? '>' : '<'"></span>
        </button>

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