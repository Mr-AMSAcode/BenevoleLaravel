@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-2xl bg-slate-950 px-4 py-3 text-start text-sm font-semibold text-white shadow-sm transition'
            : 'block w-full rounded-2xl px-4 py-3 text-start text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-950';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
