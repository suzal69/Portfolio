<?php

namespace Database\Seeders;

use App\Models\TimelineEntry;
use Illuminate\Database\Seeder;

class TimelineEntrySeeder extends Seeder
{
    /**
     * Seed the public experience/education/teaching timeline.
     *
     * Run with: php artisan db:seed --class=TimelineEntrySeeder
     */
    public function run(): void
    {
        $entries = [
            [
                'title' => 'QA Intern',
                'kind' => 'experience',
                'organization' => 'Mero Coding Class',
                'period' => 'Aug 2026 – Dec 2026',
                'location' => 'Kathmandu, Nepal',
                'description' => 'Manual testing across live React and Django applications, including SRMS and CRM portals. Designed and executed functional, regression, UI, and negative test cases; documented 50+ defects with reproducible steps and evidence; validated REST APIs in Postman (status codes, payloads, authentication, RBAC); and wrote Playwright automation for UI and API flows.',
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'title' => 'Bachelor of Information Management (BIM)',
                'kind' => 'education',
                'organization' => 'Prime College, Tribhuvan University',
                'period' => 'Expected 2027 · 8th semester',
                'location' => 'Kathmandu, Nepal',
                'description' => 'Coursework across software engineering, database management, data structures and algorithms, web technology, information security, and computer networks.',
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'title' => 'Introductory Python Programming Session',
                'kind' => 'teaching',
                'organization' => null,
                'period' => '2026',
                'location' => null,
                'description' => 'Led an introductory Python session covering syntax, control flow, and hands-on exercises for beginners, with a focus on reading error messages and testing small scripts.',
                'sort_order' => 3,
                'is_published' => true,
            ],
        ];

        foreach ($entries as $entry) {
            TimelineEntry::updateOrCreate(['title' => $entry['title']], $entry);
        }
    }
}
