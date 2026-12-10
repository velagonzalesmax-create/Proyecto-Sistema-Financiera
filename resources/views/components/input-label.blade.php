@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-[#0F172A]']) }}>
    {{ $value ?? $slot }}
</label>
