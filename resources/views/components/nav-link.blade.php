@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-2 rounded-xl bg-slate-900 text-sm font-semibold text-white shadow-xs transition duration-150 ease-in-out'
            : 'inline-flex items-center px-3 py-2 rounded-xl text-sm font-medium text-[#475569] hover:text-[#0F172A] hover:bg-slate-100 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
