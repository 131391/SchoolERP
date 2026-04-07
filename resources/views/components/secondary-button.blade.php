<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-6 py-2.5 bg-surface-container-high border-none rounded-xl font-display font-bold text-xs text-on-surface-variant uppercase tracking-widest shadow-sm hover:bg-surface-container-highest focus:outline-none focus:ring-2 focus:ring-primary/20 disabled:opacity-50 transition-all active:scale-95']) }}>
    {{ $slot }}
</button>
