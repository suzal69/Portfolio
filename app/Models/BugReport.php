<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class BugReport extends Model
{
    use HasFactory;

    public const SEVERITIES = ['critical', 'high', 'medium', 'low'];

    public const PRIORITIES = ['critical', 'high', 'medium', 'low'];

    public const STATUSES = ['open', 'in-progress', 'fixed', 'verified', 'closed'];

    protected $fillable = [
        'bug_id',
        'title',
        'severity',
        'priority',
        'environment',
        'preconditions',
        'steps',
        'expected',
        'actual',
        'status',
        'evidence_path',
        'is_public',
        'portfolio_item_id',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    public function portfolioItem(): BelongsTo
    {
        return $this->belongsTo(PortfolioItem::class);
    }

    /**
     * Resolve the stored evidence path to a public URL, or null when it cannot be served.
     *
     * Mirrors PortfolioItem::imageUrl(): absolute URLs pass through, public-relative
     * and storage paths are served when the file exists.
     */
    public function evidenceUrl(): ?string
    {
        $path = is_string($this->evidence_path) ? trim($this->evidence_path) : '';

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
     * Human-readable status label, e.g. "in progress".
     */
    public function statusLabel(): string
    {
        return ucfirst(str_replace('-', ' ', $this->status));
    }
}
