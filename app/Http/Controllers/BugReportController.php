<?php

namespace App\Http\Controllers;

use App\Models\BugReport;
use App\Models\PortfolioItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BugReportController extends Controller
{
    /**
     * Admin panel index.
     */
    public function index(): View
    {
        $bugs = BugReport::with('portfolioItem')->latest()->get();

        return view('admin.bugs.index', compact('bugs'));
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        return view('admin.bugs.create', [
            'portfolioItems' => PortfolioItem::orderBy('title')->get(),
        ]);
    }

    /**
     * Store a new bug report.
     */
    public function store(Request $request): RedirectResponse
    {
        BugReport::create($this->validated($request));

        return redirect()->route('bugs.index')->with('success', 'Bug report created successfully!');
    }

    /**
     * Show the edit form for the given bug report.
     */
    public function edit(BugReport $bug): View
    {
        return view('admin.bugs.edit', [
            'bugReport' => $bug,
            'portfolioItems' => PortfolioItem::orderBy('title')->get(),
        ]);
    }

    /**
     * Update the given bug report.
     */
    public function update(Request $request, BugReport $bug): RedirectResponse
    {
        $bug->update($this->validated($request, $bug));

        return redirect()->route('bugs.index')->with('success', 'Bug report updated successfully!');
    }

    /**
     * Delete the given bug report.
     */
    public function destroy(BugReport $bug): RedirectResponse
    {
        $bug->delete();

        return redirect()->route('bugs.index')->with('success', 'Bug report deleted successfully!');
    }

    /**
     * Validate the request into bug report attributes.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?BugReport $bug = null): array
    {
        $validated = $request->validate([
            'bug_id' => ['required', 'string', 'max:50', Rule::unique('bug_reports', 'bug_id')->ignore($bug)],
            'title' => ['required', 'string', 'max:255'],
            'severity' => ['required', Rule::in(BugReport::SEVERITIES)],
            'priority' => ['required', Rule::in(BugReport::PRIORITIES)],
            'environment' => ['nullable', 'string', 'max:255'],
            'preconditions' => ['nullable', 'string'],
            'steps' => ['required', 'string'],
            'expected' => ['required', 'string'],
            'actual' => ['required', 'string'],
            'status' => ['required', Rule::in(BugReport::STATUSES)],
            'evidence_path' => ['nullable', 'string', 'max:2048'],
            'portfolio_item_id' => ['nullable', 'exists:portfolio_items,id'],
        ]);

        $validated['is_public'] = $request->boolean('is_public');

        return $validated;
    }
}
