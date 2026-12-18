<?php

namespace Database\Seeders;

use App\Models\SiteContent;
use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    /**
     * Seed the current navigation and social links as CMS-managed rows.
     *
     * firstOrCreate is intentional: links edited in the admin panel are
     * never overwritten. Run with: php artisan db:seed --class=SiteLinkSeeder
     */
    public function run(): void
    {
        $links = [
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
        ];

        foreach ($links as $group => $groupLinks) {
            foreach ($groupLinks as $link) {
                SiteLink::firstOrCreate(
                    ['group' => $group, 'url' => $link['url']],
                    [
                        'label' => $link['label'],
                        'sort_order' => $link['sort_order'],
                        'is_published' => true,
                    ]
                );
            }
        }
    }
}
