<?php

namespace Database\Seeders;

use App\Models\SiteContent;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Add the CMS settings introduced with the QA-first content pass.
     *
     * firstOrCreate is intentional: existing values edited in the admin panel
     * are never overwritten. Run with: php artisan db:seed --class=SiteSettingsSeeder
     */
    public function run(): void
    {
        $defaults = [
            'brand_name' => ['Sujal Sthapit', 'settings'],
            'contact_email' => ['sthapitsuzal@gmail.com', 'settings'],
            'cv_path' => ['cv/Sujal-Sthapit-CV.pdf', 'settings'],
            'hero_portrait_path' => ['images/profile.jpg', 'hero'],
            'about_portrait_path' => ['images/profile.jpg', 'about'],
            'ga_measurement_id' => ['', 'settings'],
            'bugs_heading' => ["Bugs I've Found", 'bugs'],
            'bugs_subtitle' => ['Sanitized defects documented with severity, reproduction steps, and expected vs. actual results. Open a card to read the full report.', 'bugs'],
            'timeline_heading' => ['Experience, Education & Teaching', 'timeline'],
            'timeline_subtitle' => ['The roles, study, and teaching that shape how I approach software quality.', 'timeline'],
            'capabilities_heading' => ['QA & Test Automation First, Full-Stack Depth Behind It', 'capabilities'],
            'capabilities_subtitle' => ['I lead with testing and automation. Laravel development is the supporting depth that helps me isolate root causes and verify fixes.', 'capabilities'],
            'contact_modal_title' => ["Let's build better software", 'contact'],
            'contact_success_heading' => ['Thanks for reaching out', 'contact'],
            'contact_response_note' => ['Usually replies within a day or two.', 'contact'],
        ];

        foreach ($defaults as $key => [$value, $group]) {
            SiteContent::firstOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group]
            );
        }
    }
}
