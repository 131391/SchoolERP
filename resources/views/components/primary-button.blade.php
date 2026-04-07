<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-2.5 bg-primary border-none rounded-xl font-display font-bold text-xs text-on-primary uppercase tracking-widest shadow-ambient hover:bg-on-surface hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all active:scale-95 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
