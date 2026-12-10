<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-[#0F172A] shadow-sm hover:bg-slate-50 hover:border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-700/30 focus:ring-offset-2 disabled:opacity-40 transition-all duration-150']) }}>
    {{ $slot }}
</button>
