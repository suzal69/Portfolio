<?php

namespace App\Http\Controllers;

use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    /**
     * Admin panel index.
     */
    public function index(): View
    {
        $links = SiteLink::orderBy('group')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.links.index', compact('links'));
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        return view('admin.links.create');
    }

    /**
     * Store a new site link.
     */
    public function store(Request $request): RedirectResponse
    {
        SiteLink::create($this->validated($request));

        return redirect()->route('links.index')->with('success', 'Site link created successfully!');
    }

    /**
     * Show the edit form for the given link.
     */
    public function edit(SiteLink $link): View
    {
        return view('admin.links.edit', ['siteLink' => $link]);
    }

    /**
     * Update the given site link.
     */
    public function update(Request $request, SiteLink $link): RedirectResponse
    {
        $link->update($this->validated($request, $link));

        return redirect()->route('links.index')->with('success', 'Site link updated successfully!');
    }

    /**
     * Delete the given site link.
     */
    public function destroy(SiteLink $link): RedirectResponse
    {
        $link->delete();

        return redirect()->route('links.index')->with('success', 'Site link deleted successfully!');
    }

    /**
     * Validate the request into site link attributes.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?SiteLink $link = null): array
    {
        $validated = $request->validate([
            'group' => ['required', Rule::in(array_keys(SiteLink::GROUPS))],
            'label' => ['required', 'string', 'max:100'],
            'url' => [
                'required', 'string', 'max:2048',
                Rule::unique('site_links', 'url')
                    ->where(fn ($query) => $query->where('group', $request->input('group')))
                    ->ignore($link),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_published'] = $request->boolean('is_published');

        return $validated;
    }
}
