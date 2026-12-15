<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class SiteContentController extends Controller
{
    /**
     * Show the admin edit form for all site content blocks.
     */
    public function edit(): View
    {
        $contents = SiteContent::all()->keyBy('key');

        return view('admin.site-contents.edit', compact('contents'));
    }

    /**
     * Update all submitted site content blocks.
     *
     * Keys are matched by their `key` column and updated/created in bulk.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'blocks' => 'array',
        ]);

        $blocks = $request->input('blocks', []);

        foreach ($blocks as $key => $value) {
            if (! is_string($key) || trim($key) === '') {
                continue;
            }

            SiteContent::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return Redirect::route('site-contents.edit')->with('success', 'Site content updated successfully.');
    }
}
