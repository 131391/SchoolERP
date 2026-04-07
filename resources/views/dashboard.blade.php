<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="w-full bg-surface">
        <div class="w-full">
            @php $roles = auth()->user()->getRoleNames(); @endphp

            @if($roles->contains('admin') || $roles->contains('superadmin'))
                <livewire:dashboard.admin-dashboard />
            @elseif($roles->contains('student'))
                <livewire:dashboard.student-dashboard />
            @else
                <div class="bg-surface-container-lowest rounded-xl p-8 shadow-ambient border-none">
                    <p class="font-display font-semibold text-xl">You are logged in via the {{ $roles->first() }} portal.</p>
                    <p class="mt-2 text-sm font-sans text-on-surface-variant leading-relaxed">
                        Navigate through your personalized dashboard to manage your academic, financial, and administrative tasks.
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
