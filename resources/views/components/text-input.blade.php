@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full border border-[#d8d0c3] bg-white text-stone-900 rounded-md shadow-sm placeholder-stone-400 focus:border-[#b47b56] focus:ring-[#b47b56] focus:outline-none transition-colors duration-200']) }}>
