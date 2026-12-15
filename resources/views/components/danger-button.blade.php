<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#b47b56] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#9a6240] active:bg-[#8c5838] focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50 focus:ring-offset-2 focus:ring-offset-[#faf8f5] transition ease-in-out duration-200']) }}>
    {{ $slot }}
</button>
