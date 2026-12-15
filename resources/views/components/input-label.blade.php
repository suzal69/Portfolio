@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-stone-600 uppercase tracking-wider']) }}>
    {{ $value ?? $slot }}
</label>
