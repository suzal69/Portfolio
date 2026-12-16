<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    ];

    protected $casts = [
        'coverage_matrix' => 'array',
    ];

    public function bugs(): HasMany
    {
        return $this->hasMany(BugReport::class);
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
