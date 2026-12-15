@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#b47b56] text-start text-base font-medium text-[#9a6240] bg-[#f5f1ea] focus:outline-none focus:text-[#b47b56] focus:border-[#b47b56] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-stone-600 hover:text-[#b47b56] hover:bg-[#f5f1ea] hover:border-[#d8d0c3] focus:outline-none focus:text-stone-900 focus:bg-[#f5f1ea] focus:border-[#d8d0c3] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
