<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageView extends Model
{
    protected $fillable = [
        'path',
        'visitor_hash',
        'viewed_on',
    ];

    protected $casts = [
        'viewed_on' => 'date',
    ];
}
