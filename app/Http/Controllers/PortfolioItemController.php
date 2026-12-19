<?php

namespace App\Http\Controllers;

use App\Models\BugReport;
use App\Models\PortfolioItem;
use App\Models\SiteLink;
use App\Models\TimelineEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioItemController extends Controller
{
    /**
     * Validation rules shared by the store and update actions.
     *
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'title'           => 'required|max:255',
            'description'     => 'required',
            'tech_stack'      => 'required',
            'live_url'        => 'nullable|url',
            'github_url'      => 'nullable|url',
            'image_url'       => 'nullable|url',
            'image'           => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048|exclude_if:image_url,null',
            'category'        => ['required', Rule::in(array_keys(PortfolioItem::CATEGORIES))],
            'testing_types'   => 'nullable|string|max:255',
            'testing_scope'   => 'nullable|string',
            'outcome'         => 'nullable|string',
            'coverage_matrix' => 'nullable|string|max:4000',
            'sort_order'      => 'nullable|integer|min:0|max:9999',
            'is_published'    => 'boolean',
            'is_featured'     => 'boolean',
        ];
    }

    /**
     * Public page for visitors.
     */
    public function publicIndex(): View
    {
        $items = PortfolioItem::where('is_published', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        $bugs = BugReport::where('is_public', true)->get()
            ->sortBy(fn (BugReport $bug) => array_search($bug->severity, BugReport::SEVERITIES, true))
            ->values();

        $timeline = TimelineEntry::where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $navLinks = SiteLink::forDisplay('nav');
        $socialLinks = SiteLink::forDisplay('social');

        return view('welcome', compact('items', 'bugs', 'timeline', 'navLinks', 'socialLinks'));
    }

    /**
     * Public detail page.
     */
    public function publicShow(PortfolioItem $portfolioItem): View
    {
        abort_unless($portfolioItem->is_published, 404);

        $portfolioItem->load('bugs');

        return view('portfolio.show', [
            'portfolioItem' => $portfolioItem,
            'socialLinks' => SiteLink::forDisplay('social'),
        ]);
    }

    /**
     * XML sitemap for search engines: homepage plus every published item.
     */
    public function sitemap(): Response
    {
        $urls = collect([route('home')])
            ->merge(
                PortfolioItem::where('is_published', true)
                    ->orderByDesc('is_featured')
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn (PortfolioItem $item) => route('portfolio.show', $item))
            );

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= '    <url><loc>' . e($url) . "</loc></url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    /**
     * Admin panel index.
     */
    public function index(): View
    {
        $items = PortfolioItem::orderBy('sort_order')->orderBy('id')->get();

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
        $validated = $request->validate($this->rules());

        if ($request->has('coverage_matrix')) {
            $validated['coverage_matrix'] = $this->parseCoverageMatrix($request->input('coverage_matrix'));
        }

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_published'] = $request->boolean('is_published');
        $validated['is_featured'] = $request->boolean('is_featured');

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
     * Delete the item's uploaded image file, if any.
     *
     * External URLs, bundled public assets (images/...), and storage-relative
     * paths are not owned by the public disk and are left untouched.
     */
    private function deleteImage(?PortfolioItem $item): void
    {
        $path = $item?->image_path;

        if (! is_string($path) || trim($path) === '') {
            return;
        }

        $path = trim($path);

        if (str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
            || str_starts_with($path, '//')
            || str_starts_with($path, 'images/')
            || str_starts_with($path, 'storage/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    /**
     * Convert "Area | Status | Notes" lines into a structured coverage matrix.
     *
     * @return array<int, array{area: string, status: string, notes: string}>|null
     */
    private function parseCoverageMatrix(?string $text): ?array
    {
        if (! is_string($text) || trim($text) === '') {
            return null;
        }

        $rows = collect(preg_split('/\R/', $text))
            ->map(fn (string $line) => array_map('trim', explode('|', $line)))
            ->filter(fn (array $parts) => ($parts[0] ?? '') !== '')
            ->map(fn (array $parts) => [
                'area' => $parts[0] ?? '',
                'status' => $parts[1] ?? '',
                'notes' => $parts[2] ?? '',
            ])
            ->values()
            ->all();

        return $rows ?: null;
    }
}
