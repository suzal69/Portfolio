<?php

namespace App\Http\Controllers;

use App\Models\TimelineEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TimelineEntryController extends Controller
{
    /**
     * Admin panel index.
     */
    public function index(): View
    {
        $entries = TimelineEntry::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.timeline.index', compact('entries'));
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        return view('admin.timeline.create');
    }

    /**
     * Store a new timeline entry.
     */
    public function store(Request $request): RedirectResponse
    {
        TimelineEntry::create($this->validated($request));

        return redirect()->route('timeline.index')->with('success', 'Timeline entry created successfully!');
    }

    /**
     * Show the edit form for the given entry.
     */
    public function edit(TimelineEntry $timeline): View
    {
        return view('admin.timeline.edit', ['entry' => $timeline]);
    }

    /**
     * Update the given timeline entry.
     */
    public function update(Request $request, TimelineEntry $timeline): RedirectResponse
    {
        $timeline->update($this->validated($request));

        return redirect()->route('timeline.index')->with('success', 'Timeline entry updated successfully!');
    }

    /**
     * Delete the given timeline entry.
     */
    public function destroy(TimelineEntry $timeline): RedirectResponse
    {
        $timeline->delete();

        return redirect()->route('timeline.index')->with('success', 'Timeline entry deleted successfully!');
    }

    /**
     * Validate the request into timeline entry attributes.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'kind' => ['required', Rule::in(array_keys(TimelineEntry::KINDS))],
            'title' => ['required', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'period' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_published'] = $request->boolean('is_published');

        return $validated;
    }
}
