<aside id="main-sidebar"
    class="fixed left-0 top-0 h-screen sidebar-theme flex flex-col gap-2 p-4 transition-all duration-300 z-[60] overflow-y-auto no-scrollbar shadow-2xl lg:shadow-none border-none"
    :class="{
        'w-64': !collapsed,
        'w-20': collapsed,
        'translate-x-0': mobileShow,
        '-translate-x-full lg:translate-x-0': !mobileShow
    }">
    <!-- Logo Section -->
    <div class="mb-8 px-2 flex items-center justify-between overflow-hidden whitespace-nowrap">
        <div class="flex items-center gap-3">
            <div class="shrink-0 w-8 h-8 bg-tertiary rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-white text-lg">school</span>
            </div>
            <span x-show="!collapsed"
                class="text-xl font-bold font-headline text-on-surface brand">{{ config('app.name', 'School ERP') }}</span>
        </div>
        <!-- Mobile Close Trigger -->
        <button @click="mobileShow = false"
            class="lg:hidden p-2 text-on-surface-variant/40 hover:text-on-surface transition-colors">
            <span class="material-symbols-outlined text-xl">close</span>
        </button>
    </div>

    <!-- Navigation -->
    @php
        $sidebarOpen = [
            'students' => request()->routeIs('admin.students.*') || request()->routeIs('admin.students.promotion'),
            'academic' => request()->routeIs('admin.academic-sessions.*') || request()->routeIs('admin.school-classes.*') || request()->routeIs('admin.sections.*') || request()->routeIs('admin.subjects.*') || request()->routeIs('admin.departments.*') || request()->routeIs('admin.syllabus.*') || request()->routeIs('admin.routine.*'),
            'attendance' => request()->routeIs('admin.attendance.*'),
            'exams' => request()->routeIs('admin.exams.*'),
            'operations' => request()->routeIs('admin.finance.*') || request()->routeIs('admin.library.*'),
            'communication' => request()->routeIs('admin.communication.*'),
            'people' => request()->routeIs('admin.teachers.*') || request()->routeIs('admin.parents.*') || request()->routeIs('admin.drivers.*') || request()->routeIs('admin.users.*'),
            'frontend' => request()->routeIs('admin.frontend.*'),
            'transport' => request()->routeIs('admin.transport.*'),
            'settings' => request()->routeIs('admin.settings.*'),
        ];
    @endphp
    <nav class="flex flex-col gap-2 overflow-hidden" x-data="{ open: { students: {{ $sidebarOpen['students'] ? 'true' : 'false' }}, academic: {{ $sidebarOpen['academic'] ? 'true' : 'false' }}, attendance: {{ $sidebarOpen['attendance'] ? 'true' : 'false' }}, exams: {{ $sidebarOpen['exams'] ? 'true' : 'false' }}, operations: {{ $sidebarOpen['operations'] ? 'true' : 'false' }}, communication: {{ $sidebarOpen['communication'] ? 'true' : 'false' }}, people: {{ $sidebarOpen['people'] ? 'true' : 'false' }}, frontend: {{ $sidebarOpen['frontend'] ? 'true' : 'false' }}, transport: {{ $sidebarOpen['transport'] ? 'true' : 'false' }}, settings: {{ $sidebarOpen['settings'] ? 'true' : 'false' }} }, toggle(section) { Object.keys(this.open).forEach(key => this.open[key] = (key === section) ? !this.open[key] : false); } }">
        <x-sidebar-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="dashboard">
            {{ __('Dashboard') }}
        </x-sidebar-link>

        <button type="button"
            @click="toggle('students')"
            :class="open.students ? 'bg-surface-container-lowest text-tertiary font-bold' : 'text-on-surface-variant/80 hover:bg-surface-container-high hover:text-on-surface'"
            class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl w-full transition-all duration-300">
            <span class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">groups</span>
                <span x-show="!collapsed" class="font-headline text-xs tracking-widest uppercase font-bold">{{ __('Students') }}</span>
            </span>
            <span class="material-symbols-outlined text-[20px] transition-transform duration-300" :class="open.students ? 'rotate-90' : ''">chevron_right</span>
        </button>
        <div x-show="open.students && !collapsed" x-cloak class="flex flex-col gap-1 pl-10 pr-2">
            <x-sidebar-link :href="route('admin.students.index')" :active="request()->routeIs('admin.students.index')" icon="school">
                {{ __('Student List') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.students.promotion')" :active="request()->routeIs('admin.students.promotion')" icon="trending_up">
                {{ __('Promotion') }}
            </x-sidebar-link>
        </div>

        <button type="button"
            @click="toggle('academic')"
            :class="open.academic ? 'bg-surface-container-lowest text-tertiary font-bold' : 'text-on-surface-variant/80 hover:bg-surface-container-high hover:text-on-surface'"
            class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl w-full transition-all duration-300">
            <span class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">school</span>
                <span x-show="!collapsed" class="font-headline text-xs tracking-widest uppercase font-bold">{{ __('Academic') }}</span>
            </span>
            <span class="material-symbols-outlined text-[20px] transition-transform duration-300" :class="open.academic ? 'rotate-90' : ''">chevron_right</span>
        </button>
        <div x-show="open.academic && !collapsed" x-cloak class="flex flex-col gap-1 pl-10 pr-2">
            <x-sidebar-link :href="route('admin.academic-sessions.index')" :active="request()->routeIs('admin.academic-sessions.index')" icon="schedule">
                {{ __('Sessions') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.school-classes.index')" :active="request()->routeIs('admin.school-classes.index')" icon="school">
                {{ __('Classes') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.sections.index')" :active="request()->routeIs('admin.sections.index')" icon="layers">
                {{ __('Sections') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.subjects.index')" :active="request()->routeIs('admin.subjects.index')" icon="book">
                {{ __('Subjects') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.departments.index')" :active="request()->routeIs('admin.departments.index')" icon="business">
                {{ __('Departments') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.syllabus.index')" :active="request()->routeIs('admin.syllabus.index')" icon="menu_book">
                {{ __('Syllabus') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.routine.index')" :active="request()->routeIs('admin.routine.index')" icon="event_repeat">
                {{ __('Routine') }}
            </x-sidebar-link>
        </div>

        <button type="button"
            @click="toggle('attendance')"
            :class="open.attendance ? 'bg-surface-container-lowest text-tertiary font-bold' : 'text-on-surface-variant/80 hover:bg-surface-container-high hover:text-on-surface'"
            class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl w-full transition-all duration-300">
            <span class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
                <span x-show="!collapsed" class="font-headline text-xs tracking-widest uppercase font-bold">{{ __('Attendance') }}</span>
            </span>
            <span class="material-symbols-outlined text-[20px] transition-transform duration-300" :class="open.attendance ? 'rotate-90' : ''">chevron_right</span>
        </button>
        <div x-show="open.attendance && !collapsed" x-cloak class="flex flex-col gap-1 pl-10 pr-2">
            <x-sidebar-link :href="route('admin.attendance.index')" :active="request()->routeIs('admin.attendance.index')" icon="how_to_reg">
                {{ __('Attendance') }}
            </x-sidebar-link>
        </div>

        <button type="button"
            @click="toggle('exams')"
            :class="open.exams ? 'bg-surface-container-lowest text-tertiary font-bold' : 'text-on-surface-variant/80 hover:bg-surface-container-high hover:text-on-surface'"
            class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl w-full transition-all duration-300">
            <span class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">assignment</span>
                <span x-show="!collapsed" class="font-headline text-xs tracking-widest uppercase font-bold">{{ __('Exams') }}</span>
            </span>
            <span class="material-symbols-outlined text-[20px] transition-transform duration-300" :class="open.exams ? 'rotate-90' : ''">chevron_right</span>
        </button>
        <div x-show="open.exams && !collapsed" x-cloak class="flex flex-col gap-1 pl-10 pr-2">
            <x-sidebar-link :href="route('admin.exams.index')" :active="request()->routeIs('admin.exams.index')" icon="assignment">
                {{ __('Exam Management') }}
            </x-sidebar-link>
        </div>

        <button type="button"
            @click="toggle('operations')"
            :class="open.operations ? 'bg-surface-container-lowest text-tertiary font-bold' : 'text-on-surface-variant/80 hover:bg-surface-container-high hover:text-on-surface'"
            class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl w-full transition-all duration-300">
            <span class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">payments</span>
                <span x-show="!collapsed" class="font-headline text-xs tracking-widest uppercase font-bold">{{ __('Operations') }}</span>
            </span>
            <span class="material-symbols-outlined text-[20px] transition-transform duration-300" :class="open.operations ? 'rotate-90' : ''">chevron_right</span>
        </button>
        <div x-show="open.operations && !collapsed" x-cloak class="flex flex-col gap-1 pl-10 pr-2">
            <x-sidebar-link :href="route('admin.finance.index')" :active="request()->routeIs('admin.finance.index')" icon="payments">
                {{ __('Finance') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.library.index')" :active="request()->routeIs('admin.library.index')" icon="menu_book">
                {{ __('Library') }}
            </x-sidebar-link>
        </div>

        <button type="button"
            @click="toggle('communication')"
            :class="open.communication ? 'bg-surface-container-lowest text-tertiary font-bold' : 'text-on-surface-variant/80 hover:bg-surface-container-high hover:text-on-surface'"
            class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl w-full transition-all duration-300">
            <span class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">campaign</span>
                <span x-show="!collapsed" class="font-headline text-xs tracking-widest uppercase font-bold">{{ __('Communication') }}</span>
            </span>
            <span class="material-symbols-outlined text-[20px] transition-transform duration-300" :class="open.communication ? 'rotate-90' : ''">chevron_right</span>
        </button>
        <div x-show="open.communication && !collapsed" x-cloak class="flex flex-col gap-1 pl-10 pr-2">
            <x-sidebar-link :href="route('admin.communication.notices')" :active="request()->routeIs('admin.communication.notices')" icon="campaign">
                {{ __('Notices') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.communication.events')" :active="request()->routeIs('admin.communication.events')" icon="event">
                {{ __('Events') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.communication.newsletters')" :active="request()->routeIs('admin.communication.newsletters')" icon="mail">
                {{ __('Newsletters') }}
            </x-sidebar-link>
        </div>

        <button type="button"
            @click="toggle('people')"
            :class="open.people ? 'bg-surface-container-lowest text-tertiary font-bold' : 'text-on-surface-variant/80 hover:bg-surface-container-high hover:text-on-surface'"
            class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl w-full transition-all duration-300">
            <span class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">group</span>
                <span x-show="!collapsed" class="font-headline text-xs tracking-widest uppercase font-bold">{{ __('People') }}</span>
            </span>
            <span class="material-symbols-outlined text-[20px] transition-transform duration-300" :class="open.people ? 'rotate-90' : ''">chevron_right</span>
        </button>
        <div x-show="open.people && !collapsed" x-cloak class="flex flex-col gap-1 pl-10 pr-2">
            <x-sidebar-link :href="route('admin.teachers.index')" :active="request()->routeIs('admin.teachers.index')" icon="group">
                {{ __('Teachers') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.parents.index')" :active="request()->routeIs('admin.parents.index')" icon="family_restroom">
                {{ __('Parents') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.drivers.index')" :active="request()->routeIs('admin.drivers.index')" icon="engineering">
                {{ __('Drivers') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.users.index', 'teacher')" :active="request()->routeIs('admin.users.index')" icon="badge">
                {{ __('All Users') }}
            </x-sidebar-link>
        </div>

        <button type="button"
            @click="toggle('frontend')"
            :class="open.frontend ? 'bg-surface-container-lowest text-tertiary font-bold' : 'text-on-surface-variant/80 hover:bg-surface-container-high hover:text-on-surface'"
            class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl w-full transition-all duration-300">
            <span class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">web</span>
                <span x-show="!collapsed" class="font-headline text-xs tracking-widest uppercase font-bold">{{ __('Frontend') }}</span>
            </span>
            <span class="material-symbols-outlined text-[20px] transition-transform duration-300" :class="open.frontend ? 'rotate-90' : ''">chevron_right</span>
        </button>
        <div x-show="open.frontend && !collapsed" x-cloak class="flex flex-col gap-1 pl-10 pr-2">
            <x-sidebar-link :href="route('admin.frontend.pages')" :active="request()->routeIs('admin.frontend.pages')" icon="web">
                {{ __('Pages') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.frontend.events')" :active="request()->routeIs('admin.frontend.events')" icon="event">
                {{ __('Events') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.frontend.sliders')" :active="request()->routeIs('admin.frontend.sliders')" icon="photo_library">
                {{ __('Sliders') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.frontend.galleries')" :active="request()->routeIs('admin.frontend.galleries')" icon="photo_album">
                {{ __('Galleries') }}
            </x-sidebar-link>
        </div>

        <button type="button"
            @click="toggle('transport')"
            :class="open.transport ? 'bg-surface-container-lowest text-tertiary font-bold' : 'text-on-surface-variant/80 hover:bg-surface-container-high hover:text-on-surface'"
            class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl w-full transition-all duration-300">
            <span class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">directions_bus</span>
                <span x-show="!collapsed" class="font-headline text-xs tracking-widest uppercase font-bold">{{ __('Transport') }}</span>
            </span>
            <span class="material-symbols-outlined text-[20px] transition-transform duration-300" :class="open.transport ? 'rotate-90' : ''">chevron_right</span>
        </button>
        <div x-show="open.transport && !collapsed" x-cloak class="flex flex-col gap-1 pl-10 pr-2">
            <x-sidebar-link :href="route('admin.transport.vehicles')" :active="request()->routeIs('admin.transport.vehicles')" icon="directions_bus">
                {{ __('Vehicles') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.transport.trips')" :active="request()->routeIs('admin.transport.trips')" icon="tour">
                {{ __('Trips') }}
            </x-sidebar-link>
        </div>

        <button type="button"
            @click="toggle('settings')"
            :class="open.settings ? 'bg-surface-container-lowest text-tertiary font-bold' : 'text-on-surface-variant/80 hover:bg-surface-container-high hover:text-on-surface'"
            class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl w-full transition-all duration-300">
            <span class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">settings</span>
                <span x-show="!collapsed" class="font-headline text-xs tracking-widest uppercase font-bold">{{ __('Settings') }}</span>
            </span>
            <span class="material-symbols-outlined text-[20px] transition-transform duration-300" :class="open.settings ? 'rotate-90' : ''">chevron_right</span>
        </button>
        <div x-show="open.settings && !collapsed" x-cloak class="flex flex-col gap-1 pl-10 pr-2">
            @if(auth()->user()->hasRole('superadmin'))
                <x-sidebar-link :href="route('admin.settings.schools')" :active="request()->routeIs('admin.settings.schools')" icon="account_balance">
                    {{ __('Schools') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.settings.permissions')" :active="request()->routeIs('admin.settings.permissions')" icon="verified_user">
                    {{ __('Permissions') }}
                </x-sidebar-link>
            @endif
            <x-sidebar-link :href="route('admin.settings.school')" :active="request()->routeIs('admin.settings.school')" icon="school">
                {{ __('School Settings') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.settings.smtp')" :active="request()->routeIs('admin.settings.smtp')" icon="mail">
                {{ __('SMTP Settings') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.settings.payment')" :active="request()->routeIs('admin.settings.payment')" icon="payments">
                {{ __('Payment Settings') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('admin.settings.language')" :active="request()->routeIs('admin.settings.language')" icon="language">
                {{ __('Language Settings') }}
            </x-sidebar-link>
        </div>
    </nav>
</aside>