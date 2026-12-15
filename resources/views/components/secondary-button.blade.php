<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white border border-[#d8d0c3] rounded-md font-semibold text-xs text-stone-600 uppercase tracking-widest shadow-sm hover:bg-[#f5f1ea] hover:border-[#b47b56]/50 focus:outline-none focus:ring-2 focus:ring-[#b47b56] focus:ring-offset-2 focus:ring-offset-[#faf8f5] disabled:opacity-25 transition ease-in-out duration-200']) }}>
    {{ $slot }}
</button>
