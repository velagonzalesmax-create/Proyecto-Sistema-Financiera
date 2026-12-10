<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-slate-900 border border-transparent rounded-xl font-semibold text-sm text-white hover:bg-slate-800 focus:bg-slate-800 active:bg-slate-950 focus:outline-none focus:ring-2 focus:ring-blue-700 focus:ring-offset-2 shadow-sm transition-all duration-150 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
