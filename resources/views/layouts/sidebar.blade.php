<aside id="main-sidebar"
    class="fixed left-0 top-0 h-screen bg-surface-container-low flex flex-col gap-2 p-4 transition-all duration-300 z-[60] overflow-y-auto no-scrollbar shadow-2xl lg:shadow-none border-none"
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
    <nav class="flex flex-col gap-1 overflow-hidden">
        <x-sidebar-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')"
            icon="dashboard">
            {{ __('Dashboard') }}
        </x-sidebar-link>

        <x-sidebar-link :href="route('admin.students.index')" :active="request()->routeIs('admin.students.index')"
            icon="school">
            {{ __('Students') }}
        </x-sidebar-link>

        <x-sidebar-link :href="route('admin.teachers.index')" :active="request()->routeIs('admin.teachers.index')"
            icon="group">
            {{ __('Teachers') }}
        </x-sidebar-link>

        <x-sidebar-link :href="route('admin.academic-sessions.index')"
            :active="request()->routeIs('admin.academic-sessions.index')" icon="schedule">
            {{ __('Sessions') }}
        </x-sidebar-link>

        <x-sidebar-link :href="route('admin.school-classes.index')"
            :active="request()->routeIs('admin.school-classes.index')" icon="school">
            {{ __('Classes') }}
        </x-sidebar-link>

        <x-sidebar-link :href="route('admin.sections.index')" :active="request()->routeIs('admin.sections.index')"
            icon="layers">
            {{ __('Sections') }}
        </x-sidebar-link>

        <x-sidebar-link :href="route('admin.subjects.index')" :active="request()->routeIs('admin.subjects.index')"
            icon="book">
            {{ __('Subjects') }}
        </x-sidebar-link>

        <x-sidebar-link :href="route('admin.departments.index')" :active="request()->routeIs('admin.departments.index')"
            icon="business">
            {{ __('Departments') }}
        </x-sidebar-link>

        <x-sidebar-link :href="route('admin.class-rooms.index')" :active="request()->routeIs('admin.class-rooms.index')"
            icon="meeting_room">
            {{ __('Classrooms') }}
        </x-sidebar-link>

        <x-sidebar-link :href="route('admin.attendance.index')" :active="request()->routeIs('admin.attendance.index')"
            icon="how_to_reg">
            {{ __('Attendance') }}
        </x-sidebar-link>

        <x-sidebar-link :href="route('admin.exams.index')" :active="request()->routeIs('admin.exams.index')"
            icon="assignment">
            {{ __('Exams') }}
        </x-sidebar-link>

        <x-sidebar-link :href="route('admin.finance.index')" :active="request()->routeIs('admin.finance.index')"
            icon="payments">
            {{ __('Finance') }}
        </x-sidebar-link>
    </nav>
</aside>