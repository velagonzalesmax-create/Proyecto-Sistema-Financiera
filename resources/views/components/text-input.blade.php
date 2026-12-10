@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full border-slate-300 bg-white text-[#0F172A] placeholder:text-slate-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-700/15 rounded-xl shadow-xs text-sm py-2.5 px-3.5 transition-colors']) }}>
