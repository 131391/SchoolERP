<header 
    class="fixed top-0 right-0 left-0 z-[50] flex justify-between items-center px-4 sm:px-8 py-4 bg-surface/50 backdrop-blur-xl border-none transition-all duration-300" 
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

        <!-- Desktop Sidebar Toggle -->
        <button 
            @click="collapsed = !collapsed" 
            class="hidden lg:flex p-2 text-on-surface-variant hover:bg-surface-container-high rounded-xl transition-all"
        >
            <span class="material-symbols-outlined transition-transform duration-500" :class="collapsed ? 'rotate-180' : ''" x-text="collapsed ? 'menu' : 'menu_open'"></span>
        </button>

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

        <!-- Notifications -->
        <button class="w-10 h-10 sm:w-11 sm:h-11 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-high hover:text-ter transition-all active:scale-95 group relative">
            <span class="material-symbols-outlined text-[20px] sm:text-[22px]">notifications</span>
            <span class="absolute top-2.5 right-2.5 w-1.5 h-1.5 sm:w-2 sm:h-2 bg-error rounded-full border-2 border-surface animate-pulse"></span>
        </button>

        <div class="h-6 w-px bg-outline-variant/10"></div>

        <!-- User Profile Dropdown -->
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
