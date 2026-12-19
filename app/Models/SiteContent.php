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
     * Get a site content block by key.
     *
     * Resolution order: database value, then the shared defaults in
     * config/site.php, then the given fallback. All blocks are loaded once
     * per request so rendering many blocks does not issue a query per block.
     */
    public static function get(string $key, string $default = ''): string
    {
        static $contents = null;

        $contents ??= self::query()->pluck('value', 'key');

        $value = $contents[$key] ?? null;

        if (is_string($value) && $value !== '') {
            return $value;
        }

        return (string) config("site.defaults.{$key}", $default);
    }
}
