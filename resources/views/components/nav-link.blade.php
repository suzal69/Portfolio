@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#b47b56] text-sm font-medium leading-5 text-stone-900 focus:outline-none focus:border-[#b47b56] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-stone-600 hover:text-[#b47b56] hover:border-[#b47b56]/30 focus:outline-none focus:border-[#d8d0c3] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
