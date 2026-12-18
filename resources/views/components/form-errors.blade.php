@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'mb-4 p-4 bg-[#b47b56]/10 border border-[#b47b56]/20 rounded-md text-[#b47b56]']) }}>
        <ul>
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
