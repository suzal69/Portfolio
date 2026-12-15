<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * Get a site content block by key with a safe default fallback.
     *
     * All blocks are loaded once per request so that rendering a page
     * with many content blocks does not issue a query per block.
     */
    public static function get(string $key, string $default = ''): string
    {
        static $contents = null;

        $contents ??= self::query()->pluck('value', 'key');

        $value = $contents[$key] ?? null;

        return is_string($value) && $value !== '' ? $value : $default;
    }
}
