<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
     * Human-readable status label, e.g. "in progress".
     */
    public function statusLabel(): string
    {
        return ucfirst(str_replace('-', ' ', $this->status));
    }
}
