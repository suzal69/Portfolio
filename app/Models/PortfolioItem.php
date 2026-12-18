<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PortfolioItem extends Model
{
    use HasFactory;

    /**
     * Category keys and their public labels.
     */
    public const CATEGORIES = [
        'qa' => 'QA Case Study',
        'full-stack' => 'Full-Stack',
        'data' => 'Python & Data',
    ];

    protected $fillable = [
        'title',
        'description',
        'tech_stack',
        'live_url',
        'github_url',
        'image_path',
        'category',
        'testing_types',
        'testing_scope',
        'outcome',
        'coverage_matrix',
        'sort_order',
        'is_published',
        'is_featured',
    ];

    protected $casts = [
        'coverage_matrix' => 'array',
        'sort_order' => 'integer',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function bugs(): HasMany
    {
        return $this->hasMany(BugReport::class);
    }

    /**
     * Resolve the stored image path to a public URL, or null when it cannot be served.
     *
     * Handles absolute URLs, public-relative paths (images/...), storage paths
     * (storage/... or uploaded disk paths), and returns null for missing files
     * so views can render a styled fallback instead of a broken image.
     */
    public function imageUrl(): ?string
    {
        $path = is_string($this->image_path) ? trim($this->image_path) : '';

        if ($path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        $path = ltrim($path, '/');

        foreach ([$path, 'storage/'.$path] as $candidate) {
            if (file_exists(public_path($candidate))) {
                return asset($candidate);
            }
        }

        return null;
    }

    /**
     * Render the coverage matrix as editable "Area | Status | Notes" lines.
     */
    public function coverageMatrixAsText(): string
    {
        return collect($this->coverage_matrix ?? [])
            ->filter(fn ($row) => is_array($row))
            ->map(fn ($row) => implode(' | ', array_filter([
                $row['area'] ?? '',
                $row['status'] ?? '',
                $row['notes'] ?? '',
            ], fn ($value) => $value !== '')))
            ->implode("\n");
    }
}
