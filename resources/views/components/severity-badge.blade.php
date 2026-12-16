@props(['severity'])

@php
    $styles = [
        'critical' => 'bg-[#9a6240] text-[#faf8f5] border-[#9a6240]',
        'high' => 'bg-[#b47b56]/15 text-[#8c5838] border-[#b47b56]/40',
        'medium' => 'bg-[#f2eee8] text-stone-600 border-[#e5dfd5]',
        'low' => 'bg-white text-stone-500 border-[#e5dfd5]',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full border px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider ' . ($styles[$severity] ?? $styles['medium'])]) }}>
    {{ ucfirst($severity) }}
</span>
