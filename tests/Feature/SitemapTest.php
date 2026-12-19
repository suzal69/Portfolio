<?php

namespace Tests\Feature;

use App\Models\PortfolioItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_homepage_and_published_items_only(): void
    {
        $published = PortfolioItem::create([
            'title' => 'Published Project',
            'description' => 'desc',
            'tech_stack' => 'Laravel',
            'is_published' => true,
        ]);

        $draft = PortfolioItem::create([
            'title' => 'Draft Project',
            'description' => 'desc',
            'tech_stack' => 'Laravel',
            'is_published' => false,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee(route('home'), false);
        $response->assertSee(route('portfolio.show', $published), false);
        $response->assertDontSee(route('portfolio.show', $draft), false);
    }
}
