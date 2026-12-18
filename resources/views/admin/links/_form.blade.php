@php
    $editing = isset($siteLink);
    $selectClass = 'block w-full border border-[#d8d0c3] bg-white text-stone-900 rounded-md shadow-sm focus:border-[#b47b56] focus:ring-[#b47b56] focus:outline-none transition-colors duration-200';
@endphp

<x-form-errors />

<form action="{{ $editing ? route('links.update', $siteLink) : route('links.store') }}" method="POST" class="space-y-6">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="group" :value="__('Group')" />
            <select id="group" name="group" class="{{ $selectClass }}">
                @foreach(\App\Models\SiteLink::GROUPS as $value => $label)
                    <option value="{{ $value }}" @selected(old('group', $siteLink->group ?? 'nav') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-stone-500 italic">Where the link appears: navigation, footer socials, or CTA.</p>
        </div>
        <div>
            <x-input-label for="sort_order" :value="__('Sort Order')" />
            <x-text-input id="sort_order" type="number" name="sort_order" :value="old('sort_order', $siteLink->sort_order ?? 0)" min="0" />
            <p class="mt-1 text-xs text-stone-500 italic">Lower numbers appear first.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="label" :value="__('Label')" />
            <x-text-input id="label" type="text" name="label" :value="old('label', $siteLink->label ?? '')" placeholder="e.g. GitHub" required />
        </div>
        <div>
            <x-input-label for="url" :value="__('URL')" />
            <x-text-input id="url" type="text" name="url" :value="old('url', $siteLink->url ?? '')" placeholder="#projects, https://... or mailto:..." required />
            <p class="mt-1 text-xs text-stone-500 italic">Section anchor, full URL, or mailto: address. Must be unique per group.</p>
        </div>
    </div>

    <div>
        <input type="hidden" name="is_published" value="0">
        <label for="is_published" class="inline-flex items-center gap-2">
            <input id="is_published" type="checkbox" name="is_published" value="1" @checked(old('is_published', $siteLink->is_published ?? true)) class="rounded border-[#d8d0c3] bg-white text-[#b47b56] shadow-sm focus:ring-[#b47b56]">
            <span class="text-sm text-stone-600">{{ __('Show this link on the public site') }}</span>
        </label>
    </div>

    <div class="flex items-center gap-4">
        <x-primary-button>{{ $editing ? __('Update Link') : __('Save Link') }}</x-primary-button>
        <a href="{{ route('links.index') }}" class="text-sm text-stone-600 hover:text-[#b47b56] hover:underline">Cancel</a>
    </div>
</form>
