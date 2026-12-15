@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-[#9a6240]']) }}>
        {{ $status }}
    </div>
@endif
