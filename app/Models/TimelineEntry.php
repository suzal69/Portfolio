<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimelineEntry extends Model
{
    use HasFactory;

    public const KINDS = [
        'experience' => 'Experience',
        'education' => 'Education',
        'teaching' => 'Teaching',
        'certification' => 'Certification',
    ];

    protected $fillable = [
        'kind',
        'title',
        'organization',
        'period',
        'location',
        'description',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];
}
