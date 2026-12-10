@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-3 w-full px-3.5 py-2.5 rounded-xl bg-blue-700 text-sm font-semibold text-white shadow-sm transition duration-150 ease-in-out'
            : 'flex items-center gap-3 w-full px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800/80 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
