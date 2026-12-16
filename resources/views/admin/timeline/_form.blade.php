@php
    $editing = isset($entry);
    $selectClass = 'block w-full border border-[#d8d0c3] bg-white text-stone-900 rounded-md shadow-sm focus:border-[#b47b56] focus:ring-[#b47b56] focus:outline-none transition-colors duration-200';
    $textareaClass = 'block w-full border border-[#d8d0c3] bg-white text-stone-900 rounded-md shadow-sm placeholder-stone-400 focus:border-[#b47b56] focus:ring-[#b47b56] focus:outline-none transition-colors duration-200';
@endphp

<form action="{{ $editing ? route('timeline.update', $entry) : route('timeline.store') }}" method="POST" class="space-y-6">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="kind" :value="__('Type')" />
            <select id="kind" name="kind" class="{{ $selectClass }}">
                @foreach(\App\Models\TimelineEntry::KINDS as $value => $label)
                    <option value="{{ $value }}" @selected(old('kind', $entry->kind ?? 'experience') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <x-input-label for="sort_order" :value="__('Sort Order')" />
            <x-text-input id="sort_order" type="number" name="sort_order" :value="old('sort_order', $entry->sort_order ?? 0)" min="0" />
            <p class="mt-1 text-xs text-stone-500 italic">Lower numbers appear first in the timeline.</p>
        </div>
    </div>

    <div>
        <x-input-label for="title" :value="__('Title')" />
        <x-text-input id="title" type="text" name="title" :value="old('title', $entry->title ?? '')" required />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="organization" :value="__('Organization')" />
            <x-text-input id="organization" type="text" name="organization" :value="old('organization', $entry->organization ?? '')" />
        </div>
        <div>
            <x-input-label for="period" :value="__('Period')" />
            <x-text-input id="period" type="text" name="period" :value="old('period', $entry->period ?? '')" placeholder="e.g. Aug 2026 – Dec 2026" />
        </div>
    </div>

    <div>
        <x-input-label for="location" :value="__('Location')" />
        <x-text-input id="location" type="text" name="location" :value="old('location', $entry->location ?? '')" placeholder="e.g. Kathmandu, Nepal" />
    </div>

    <div>
        <x-input-label for="description" :value="__('Description')" />
        <textarea id="description" name="description" rows="4" class="{{ $textareaClass }}">{{ old('description', $entry->description ?? '') }}</textarea>
    </div>

    <div>
        <input type="hidden" name="is_published" value="0">
        <label for="is_published" class="inline-flex items-center gap-2">
            <input id="is_published" type="checkbox" name="is_published" value="1" @checked(old('is_published', $entry->is_published ?? true)) class="rounded border-[#d8d0c3] bg-white text-[#b47b56] shadow-sm focus:ring-[#b47b56]">
            <span class="text-sm text-stone-600">{{ __('Show this entry on the public homepage') }}</span>
        </label>
    </div>

    <div class="flex items-center gap-4">
        <x-primary-button>{{ $editing ? __('Update Entry') : __('Save Entry') }}</x-primary-button>
        <a href="{{ route('timeline.index') }}" class="text-sm text-stone-600 hover:text-[#b47b56] hover:underline">Cancel</a>
    </div>
</form>
