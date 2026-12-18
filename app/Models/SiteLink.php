<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class SiteLink extends Model
{
    use HasFactory;

    /**
     * Link groups and their admin labels.
     */
    public const GROUPS = [
        'nav' => 'Navigation',
        'social' => 'Social & Footer',
        'cta' => 'Call to Action',
    ];

    protected $fillable = [
        'group',
        'label',
        'url',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Published links for a group in display order.
     *
     * Falls back to the original hardcoded links when the group has no
     * published rows yet, so the public site never loses its navigation
     * while the CMS is being filled in.
     *
     * @return Collection<int, self>
     */
    public static function forDisplay(string $group): Collection
    {
        $links = static::query()
            ->where('group', $group)
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($links->isNotEmpty()) {
            return $links;
        }

        return collect(static::defaultsFor($group))
            ->map(fn (array $attributes) => new static($attributes));
    }

    /**
     * Default links mirroring the previously hardcoded navigation and footer.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultsFor(string $group): array
    {
        return match ($group) {
            'nav' => [
                ['label' => 'About', 'url' => '#about', 'sort_order' => 1],
                ['label' => 'Timeline', 'url' => '#experience', 'sort_order' => 2],
                ['label' => 'Portfolio', 'url' => '#projects', 'sort_order' => 3],
                ['label' => 'Bugs', 'url' => '#bugs', 'sort_order' => 4],
                ['label' => 'Capabilities', 'url' => '#capabilities', 'sort_order' => 5],
            ],
            'social' => [
                ['label' => 'GitHub', 'url' => 'https://github.com/suzal69', 'sort_order' => 1],
                ['label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/in/suzal-sthapit', 'sort_order' => 2],
                ['label' => 'Email', 'url' => 'mailto:'.SiteContent::get('contact_email', 'sthapitsuzal@gmail.com'), 'sort_order' => 3],
            ],
            default => [],
        };
    }
}
