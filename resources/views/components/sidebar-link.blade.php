@props(['active', 'icon'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-3 px-4 py-2.5 bg-surface-container-lowest text-tertiary rounded-xl shadow-ambient font-bold transition-all duration-300'
            : 'flex items-center gap-3 px-4 py-2.5 text-on-surface-variant/80 hover:bg-surface-container-high hover:translate-x-1 rounded-xl transition-all duration-300';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    <span class="material-symbols-outlined text-[20px]" data-icon="{{ $icon }}">{{ $icon }}</span>
    <span x-show="!collapsed" class="font-headline text-xs tracking-widest uppercase font-bold">
        {{ $slot }}
    </span>
</a>
