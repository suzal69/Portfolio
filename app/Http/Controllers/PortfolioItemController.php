<?php

namespace App\Http\Controllers;

use App\Models\PortfolioItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortfolioItemController extends Controller
{
    /**
     * Validation rules shared by the store and update actions.
     */
    private const RULES = [
        'title'       => 'required|max:255',
        'description' => 'required',
        'tech_stack'  => 'required',
        'live_url'    => 'nullable|url',
        'github_url'  => 'nullable|url',
        'image_url'   => 'nullable|url',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048|exclude_if:image_url,null',
    ];

    /**
     * Public page for visitors.
     */
    public function publicIndex(): View
    {
        $items = PortfolioItem::latest()->get();

        return view('welcome', compact('items'));
    }

    /**
     * Public detail page.
     */
    public function publicShow(PortfolioItem $portfolioItem): View
    {
        return view('portfolio.show', compact('portfolioItem'));
    }

    /**
     * Admin panel index.
     */
    public function index(): View
    {
        $items = PortfolioItem::latest()->get();

        return view('admin.portfolio.index', compact('items'));
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        return view('admin.portfolio.create');
    }

    /**
     * Store a new portfolio item.
     */
    public function store(Request $request): RedirectResponse
    {
        PortfolioItem::create($this->validatedWithImage($request));

        return redirect()->route('portfolio.index')->with('success', 'Portfolio item created successfully!');
    }

    /**
     * Show the edit form for the given item.
     */
    public function edit(PortfolioItem $portfolio): View
    {
        return view('admin.portfolio.edit', ['portfolioItem' => $portfolio]);
    }

    /**
     * Update the given portfolio item.
     */
    public function update(Request $request, PortfolioItem $portfolio): RedirectResponse
    {
        $portfolio->update($this->validatedWithImage($request, $portfolio));

        return redirect()->route('portfolio.index')->with('success', 'Portfolio item updated successfully!');
    }

    /**
     * Delete the given portfolio item and its uploaded image.
     */
    public function destroy(PortfolioItem $portfolio): RedirectResponse
    {
        $this->deleteImage($portfolio);

        $portfolio->delete();

        return redirect()->route('portfolio.index')->with('success', 'Portfolio item deleted successfully!');
    }

    /**
     * Validate the request and resolve the image source.
     *
     * An external image URL takes priority over a file upload; any
     * previously stored image is removed when it is replaced.
     *
     * @return array<string, mixed>
     */
    private function validatedWithImage(Request $request, ?PortfolioItem $item = null): array
    {
        $validated = $request->validate(self::RULES);

        if ($request->filled('image_url')) {
            $this->deleteImage($item);
            $validated['image_path'] = $request->input('image_url');
        } elseif ($request->hasFile('image')) {
            $this->deleteImage($item);
            $validated['image_path'] = $request->file('image')->store('portfolio', 'public');
        }

        return $validated;
    }

    /**
     * Delete the item's stored image file, if any.
     */
    private function deleteImage(?PortfolioItem $item): void
    {
        if ($item?->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }
    }
}
