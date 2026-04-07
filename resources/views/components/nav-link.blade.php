@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-primary text-sm font-sans font-semibold leading-5 text-on-surface focus:outline-none focus:border-tertiary transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-sans font-medium leading-5 text-on-surface-variant/70 hover:text-on-surface hover:border-outline-variant/30 focus:outline-none focus:text-on-surface focus:border-outline-variant/30 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
