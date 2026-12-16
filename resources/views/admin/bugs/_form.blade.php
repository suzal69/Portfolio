@php
    $editing = isset($bugReport);
    $selectClass = 'block w-full border border-[#d8d0c3] bg-white text-stone-900 rounded-md shadow-sm focus:border-[#b47b56] focus:ring-[#b47b56] focus:outline-none transition-colors duration-200';
    $textareaClass = 'block w-full border border-[#d8d0c3] bg-white text-stone-900 rounded-md shadow-sm placeholder-stone-400 focus:border-[#b47b56] focus:ring-[#b47b56] focus:outline-none transition-colors duration-200';
@endphp

<form action="{{ $editing ? route('bugs.update', $bugReport) : route('bugs.store') }}" method="POST" class="space-y-6">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="bug_id" :value="__('Bug ID')" />
            <x-text-input id="bug_id" type="text" name="bug_id" :value="old('bug_id', $bugReport->bug_id ?? '')" placeholder="BUG-001" required />
            <p class="mt-1 text-xs text-stone-500 italic">A short public identifier, e.g. BUG-001.</p>
        </div>
        <div>
            <x-input-label for="status" :value="__('Status')" />
            <select id="status" name="status" class="{{ $selectClass }}">
                @foreach(\App\Models\BugReport::STATUSES as $status)
                    <option value="{{ $status }}" @selected(old('status', $bugReport->status ?? 'open') === $status)>{{ ucfirst(str_replace('-', ' ', $status)) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <x-input-label for="title" :value="__('Title')" />
        <x-text-input id="title" type="text" name="title" :value="old('title', $bugReport->title ?? '')" required />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <x-input-label for="severity" :value="__('Severity')" />
            <select id="severity" name="severity" class="{{ $selectClass }}">
                @foreach(\App\Models\BugReport::SEVERITIES as $severity)
                    <option value="{{ $severity }}" @selected(old('severity', $bugReport->severity ?? 'medium') === $severity)>{{ ucfirst($severity) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <x-input-label for="priority" :value="__('Priority')" />
            <select id="priority" name="priority" class="{{ $selectClass }}">
                @foreach(\App\Models\BugReport::PRIORITIES as $priority)
                    <option value="{{ $priority }}" @selected(old('priority', $bugReport->priority ?? 'medium') === $priority)>{{ ucfirst($priority) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <x-input-label for="portfolio_item_id" :value="__('Linked Project (Optional)')" />
            <select id="portfolio_item_id" name="portfolio_item_id" class="{{ $selectClass }}">
                <option value="">None</option>
                @foreach($portfolioItems as $portfolioItem)
                    <option value="{{ $portfolioItem->id }}" @selected((string) old('portfolio_item_id', $bugReport->portfolio_item_id ?? '') === (string) $portfolioItem->id)>{{ $portfolioItem->title }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <x-input-label for="environment" :value="__('Environment')" />
        <x-text-input id="environment" type="text" name="environment" :value="old('environment', $bugReport->environment ?? '')" placeholder="e.g. Staging web app · Chrome 120 · Windows 11" />
    </div>

    <div>
        <x-input-label for="preconditions" :value="__('Preconditions')" />
        <textarea id="preconditions" name="preconditions" rows="2" class="{{ $textareaClass }}" placeholder="State, data, or account role needed before reproducing.">{{ old('preconditions', $bugReport->preconditions ?? '') }}</textarea>
    </div>

    <div>
        <x-input-label for="steps" :value="__('Steps to Reproduce')" />
        <textarea id="steps" name="steps" rows="5" class="{{ $textareaClass }}" placeholder="1. Log in as a standard user&#10;2. Open ...&#10;3. Submit ..." required>{{ old('steps', $bugReport->steps ?? '') }}</textarea>
        <p class="mt-1 text-xs text-stone-500 italic">One step per line. Rendered with line breaks on the public site.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="expected" :value="__('Expected Result')" />
            <textarea id="expected" name="expected" rows="3" class="{{ $textareaClass }}" required>{{ old('expected', $bugReport->expected ?? '') }}</textarea>
        </div>
        <div>
            <x-input-label for="actual" :value="__('Actual Result')" />
            <textarea id="actual" name="actual" rows="3" class="{{ $textareaClass }}" required>{{ old('actual', $bugReport->actual ?? '') }}</textarea>
        </div>
    </div>

    <div>
        <x-input-label for="evidence_path" :value="__('Evidence Path or URL (Optional)')" />
        <x-text-input id="evidence_path" type="text" name="evidence_path" :value="old('evidence_path', $bugReport->evidence_path ?? '')" placeholder="e.g. bugs/bug-001.png or https://..." />
        <p class="mt-1 text-xs text-stone-500 italic">Use a public URL or a path on the public storage disk. Leave empty if there is no shareable evidence.</p>
    </div>

    <div>
        <input type="hidden" name="is_public" value="0">
        <label for="is_public" class="inline-flex items-center gap-2">
            <input id="is_public" type="checkbox" name="is_public" value="1" @checked(old('is_public', $bugReport->is_public ?? true)) class="rounded border-[#d8d0c3] bg-white text-[#b47b56] shadow-sm focus:ring-[#b47b56]">
            <span class="text-sm text-stone-600">{{ __('Show this report on the public homepage') }}</span>
        </label>
    </div>

    <div class="flex items-center gap-4">
        <x-primary-button>{{ $editing ? __('Update Bug Report') : __('Save Bug Report') }}</x-primary-button>
        <a href="{{ route('bugs.index') }}" class="text-sm text-stone-600 hover:text-[#b47b56] hover:underline">Cancel</a>
    </div>
</form>
