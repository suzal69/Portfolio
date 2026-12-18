@if (session('success'))
    <div {{ $attributes->merge(['class' => 'mb-4 p-4 bg-[#b47b56]/10 border border-[#b47b56]/20 text-[#9a6240] rounded-md']) }}>
        {{ session('success') }}
    </div>
@endif
