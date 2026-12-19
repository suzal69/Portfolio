<?php

namespace Database\Seeders;

use App\Models\SiteContent;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Seed the editable site content blocks from config/site.php.
     *
     * firstOrCreate is intentional: existing values edited in the admin panel
     * are never overwritten. Run with: php artisan db:seed --class=SiteSettingsSeeder
     */
    public function run(): void
    {
        foreach (config('site.defaults') as $key => $value) {
            SiteContent::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
