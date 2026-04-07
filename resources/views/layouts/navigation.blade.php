<header 
    class="fixed top-0 right-0 left-0 z-[60] flex justify-between items-center px-4 sm:px-8 py-4 header-theme backdrop-blur-xl border-b border-surface-container-high/80 shadow-lg transition-all duration-300" 
    :class="{
        'lg:left-64': !collapsed, 
        'lg:left-20': collapsed,
        'left-0': true
    }"
>
    <!-- Left: Search Area + Mobile Trigger -->
    <div class="flex items-center gap-4 sm:gap-6">
        <!-- Mobile Sidebar Trigger -->
        <button 
            @click="mobileShow = true" 
            class="lg:hidden p-2 text-on-surface-variant hover:bg-surface-container-high rounded-xl transition-all"
        >
            <span class="material-symbols-outlined">menu</span>
        </button>

        <!-- Desktop Sidebar Toggle moved to the fixed layout wrapper to avoid sidebar z-index conflicts -->

        <div class="relative group hidden sm:block">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline/40 text-lg group-focus-within:text-tertiary transition-colors">search</span>
            <input class="pl-12 pr-6 py-3 bg-surface-container-lowest border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/10 w-64 md:w-96 transition-all outline-none shadow-sm" placeholder="Search system records..." type="text"/>
        </div>
    </div>

    <!-- Right: Utils Area -->
    <div class="flex items-center gap-4 sm:gap-6">
        <!-- School Selector (Superadmin Context) -->
        <div class="hidden md:block">
            @if(auth()->user()->hasRole('superadmin'))
                <livewire:admin.school-selector />
            @endif
        </div>

        <!-- Theme Picker -->
        <div class="relative">
            <button @click="settingsOpen = !settingsOpen" type="button" class="w-10 h-10 sm:w-11 sm:h-11 flex items-center justify-center rounded-full bg-surface-container-lowest text-on-surface shadow-sm border border-surface-container-high/70 hover:bg-surface-container-high hover:text-on-surface transition-all active:scale-95 group">
                <span class="material-symbols-outlined text-[20px] sm:text-[22px]">palette</span>
            </button>
            <div x-show="settingsOpen" x-cloak x-transition x-on:click.away="settingsOpen = false" class="absolute right-0 top-full mt-2 w-60 rounded-3xl bg-surface-container-lowest border border-surface-container-high shadow-xl p-3 text-on-surface z-[70]">
                <div class="text-[10px] uppercase tracking-widest font-black text-on-surface-variant mb-2">UI theme</div>
                <div class="grid grid-cols-3 gap-2">
                    <button @click="theme='default'; accent='#545f74'; settingsOpen=false" :class="theme === 'default' ? 'ring-2 ring-tertiary' : ''" class="rounded-2xl border border-surface-container-high p-3 flex flex-col items-center justify-center transition">
                        <div class="w-8 h-8 rounded-xl bg-surface-container-high border border-surface-container-low mb-2"></div>
                        <span class="text-[10px] font-semibold">Light</span>
                    </button>
                    <button @click="theme='modern'; accent='#2563eb'; settingsOpen=false" :class="theme === 'modern' ? 'ring-2 ring-tertiary' : ''" class="rounded-2xl border border-surface-container-high p-3 flex flex-col items-center justify-center transition">
                        <div class="w-8 h-8 rounded-xl bg-slate-900 border border-slate-700 mb-2"></div>
                        <span class="text-[10px] font-semibold">Modern</span>
                    </button>
                    <button @click="theme='ocean'; accent='#0284c7'; settingsOpen=false" :class="theme === 'ocean' ? 'ring-2 ring-tertiary' : ''" class="rounded-2xl border border-surface-container-high p-3 flex flex-col items-center justify-center transition">
                        <div class="w-8 h-8 rounded-xl bg-sky-900 border border-sky-700 mb-2"></div>
                        <span class="text-[10px] font-semibold">Ocean</span>
                    </button>
                </div>
                <div class="mt-3 pt-3 border-t border-surface-container-high text-xs text-on-surface-variant">
                    <div class="mb-2 uppercase tracking-widest font-bold text-[10px]">Custom accent</div>
                    <div class="flex items-center gap-3">
                        <input type="color" x-model="accent" class="w-10 h-10 p-0 border-none rounded-full cursor-pointer shadow-inner" />
                        <div class="flex-1 text-[12px] text-on-surface">Accent color applies to ERP highlights and active UI accents.</div>
                    </div>
                </div>
            </div>
        </div>

        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button class="flex items-center gap-3 active:scale-95 transition-transform group">
                    <div class="text-right hidden lg:block">
                        <p class="text-xs font-bold font-headline text-on-surface leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-[9px] text-tertiary font-black tracking-widest uppercase">{{ config('app.name') }}</p>
                    </div>
                    <img alt="Profile" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full object-cover ring-2 ring-transparent group-hover:ring-tertiary/20 transition-all shadow-sm" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&color=7F9CF5&background=EBF4FF">
                </button>
            </x-slot>

            <x-slot name="content">
                <div class="px-4 py-2 border-b border-surface-container-high lg:hidden">
                    <div class="font-medium text-sm text-on-surface">{{ auth()->user()->name }}</div>
                </div>
                
                @if(auth()->user()->hasRole('superadmin'))
                <div class="md:hidden border-b border-surface-container-high">
                    <livewire:admin.school-selector />
                </div>
                @endif

                <x-dropdown-link :href="route('profile.edit')" class="font-headline font-bold text-[10px] uppercase tracking-widest pt-4">
                    {{ __('Security Profile') }}
                </x-dropdown-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="font-headline font-bold text-[10px] uppercase tracking-widest text-error pb-4">
                        {{ __('Terminate Session') }}
                    </x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>
    </div>
</header>
