@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-surface-container-low border-none focus:ring-2 focus:ring-primary/20 rounded-xl px-4 py-2.5 text-sm font-sans text-on-surface placeholder:text-on-surface-variant/40 transition-all shadow-sm']) }}>
