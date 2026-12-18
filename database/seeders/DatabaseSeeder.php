<?php

namespace Database\Seeders;

use App\Models\PortfolioItem;
use App\Models\Project;
use App\Models\SiteContent;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate([
            'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        ], [
            'name' => env('ADMIN_NAME', 'Admin User'),
            'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
            'email_verified_at' => now(),
        ]);

        $portfolioItems = [
            [
                'title' => 'Laravel Portfolio & Project Management App',
                'description' => 'A full-stack Laravel application deployed on Render, featuring portfolio management and project tracking.',
                'tech_stack' => 'Laravel, Tailwind CSS, MySQL, Alpine.js',
                'image_path' => 'images/portfolio.jpg',
                'github_url' => 'https://github.com/suzal69/Portfolio',
            ],
            [
                'title' => 'Helmet Nepal Ecommerce Website',
                'description' => 'An online store for motorcycle helmets with product management and a checkout flow.',
                'tech_stack' => 'Laravel, Livewire, MySQL',
                'image_path' => 'images/ecommerce.jpg',
            ],
            [
                'title' => 'Ekantipur Scraper',
                'description' => 'A Python script to scrape news articles from Ekantipur online portal.',
                'tech_stack' => 'Python, Beautiful Soup',
                'image_path' => 'images/scraper.png',
            ],
            [
                'title' => 'Hostel Management System',
                'description' => 'A web app to manage hostel rooms, bookings, and residents.',
                'tech_stack' => 'PHP, MySQL, JavaScript',
                'image_path' => 'images/hostel.png',
            ],
            [
                'title' => 'Retail-Sales-Analysis',
                'description' => 'Data analysis of retail sales using Python libraries.',
                'tech_stack' => 'Python, Pandas, Matplotlib',
                'image_path' => 'images/retail.png',
            ],
        ];

        foreach ($portfolioItems as $item) {
            PortfolioItem::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }

        Project::firstOrCreate([
            'title' => 'Hostel Management System',
        ], [
            'description' => 'A web app to manage hostel rooms, bookings, and residents.',
            'status' => 'completed',
        ]);

        Project::firstOrCreate([
            'title' => 'E-commerce Store',
        ], [
            'description' => 'An online store with product management and checkout flow.',
            'status' => 'completed',
        ]);

        Project::firstOrCreate([
            'title' => 'Portfolio Website',
        ], [
            'description' => 'Personal portfolio showcasing projects and contact info.',
            'status' => 'published',
        ]);

        $siteContents = [
            [
                'key' => 'site_title',
                'value' => 'Sujal Sthapit | QA & Full-Stack Engineer',
                'group' => 'meta',
            ],
            [
                'key' => 'hero_badge',
                'value' => 'Software Engineer · Laravel Developer',
                'group' => 'hero',
            ],
            [
                'key' => 'hero_name_first',
                'value' => 'SUJAL',
                'group' => 'hero',
            ],
            [
                'key' => 'hero_name_last',
                'value' => 'STHAPIT',
                'group' => 'hero',
            ],
            [
                'key' => 'hero_meta_1',
                'value' => 'QA & AUTOMATION ENGINEER',
                'group' => 'hero',
            ],
            [
                'key' => 'hero_meta_2',
                'value' => 'BASED IN KATHMANDU, NEPAL',
                'group' => 'hero',
            ],
            [
                'key' => 'hero_intro',
                'value' => "I’m Sujal Sthapit, a Software QA & Full-Stack Engineer. I specialize in test automation with Playwright and pytest, backend development with Laravel and PHP, and building reliable, well-tested web applications.",
                'group' => 'hero',
            ],
            [
                'key' => 'hero_cta_primary',
                'value' => 'Explore Portfolio',
                'group' => 'hero',
            ],
            [
                'key' => 'hero_cta_secondary',
                'value' => 'About Me',
                'group' => 'hero',
            ],
            [
                'key' => 'tech_label',
                'value' => 'Playwright',
                'group' => 'tech',
            ],
            [
                'key' => 'tech_item_1',
                'value' => 'pytest',
                'group' => 'tech',
            ],
            [
                'key' => 'tech_item_2',
                'value' => 'Postman',
                'group' => 'tech',
            ],
            [
                'key' => 'tech_item_3',
                'value' => 'Laravel',
                'group' => 'tech',
            ],
            [
                'key' => 'tech_item_4',
                'value' => 'PHP',
                'group' => 'tech',
            ],
            [
                'key' => 'tech_item_5',
                'value' => 'PostgreSQL',
                'group' => 'tech',
            ],
            [
                'key' => 'tech_item_6',
                'value' => 'GitHub Actions',
                'group' => 'tech',
            ],
            [
                'key' => 'about_heading',
                'value' => 'Engineered for reliability, performance, and clean maintainability.',
                'group' => 'about',
            ],
            [
                'key' => 'about_bio',
                'value' => 'With a background in Information Management (BIM), I bridge the gap between business logic and technical execution. From developing authenticated CRUD applications with Eloquent ORM to deploying live e-commerce solutions with custom analytics tracking, I focus on writing clean, maintainable code that delivers real-world value.',
                'group' => 'about',
            ],
            [
                'key' => 'about_stat_1',
                'value' => '8th',
                'group' => 'about',
            ],
            [
                'key' => 'about_stat_1_label',
                'value' => 'Semester BIM Student',
                'group' => 'about',
            ],
            [
                'key' => 'about_stat_2',
                'value' => '3+',
                'group' => 'about',
            ],
            [
                'key' => 'about_stat_2_label',
                'value' => 'Completed Projects',
                'group' => 'about',
            ],
            [
                'key' => 'projects_heading',
                'value' => 'Featured Work',
                'group' => 'projects',
            ],
            [
                'key' => 'projects_subtitle',
                'value' => 'A curated selection of QA automation and full-stack engineering projects.',
                'group' => 'projects',
            ],
            [
                'key' => 'qa_portfolio_title',
                'value' => 'QA-Portfolio',
                'group' => 'projects',
            ],
            [
                'key' => 'qa_portfolio_desc',
                'value' => 'End-to-end QA automation portfolio with Playwright, pytest, API testing, and CI/CD pipelines on GitHub Actions.',
                'group' => 'projects',
            ],
            [
                'key' => 'cap_01_title',
                'value' => 'Test Automation & CI',
                'group' => 'capabilities',
            ],
            [
                'key' => 'cap_01_desc',
                'value' => 'Playwright and pytest end-to-end UI/API testing integrated with GitHub Actions for continuous quality assurance.',
                'group' => 'capabilities',
            ],
            [
                'key' => 'cap_02_title',
                'value' => 'Exploratory, RBAC & API QA',
                'group' => 'capabilities',
            ],
            [
                'key' => 'cap_02_desc',
                'value' => 'Exploratory testing, role-based access control validation, and API contract testing across Laravel backends.',
                'group' => 'capabilities',
            ],
            [
                'key' => 'cap_03_title',
                'value' => 'Full-Stack Laravel Development',
                'group' => 'capabilities',
            ],
            [
                'key' => 'cap_03_desc',
                'value' => 'Full-stack Laravel applications with Eloquent ORM, relational database design, and Python-driven backend logic.',
                'group' => 'capabilities',
            ],
            [
                'key' => 'cta_divider',
                'value' => "LET'S TALK · OPEN TO QA ROLES ·",
                'group' => 'cta',
            ],
            [
                'key' => 'cta_primary',
                'value' => 'CONTACT ME',
                'group' => 'cta',
            ],
            [
                'key' => 'footer_text',
                'value' => '© ' . date('Y') . ' Sujal Sthapit. Crafted with Laravel & Tailwind CSS.',
                'group' => 'footer',
            ],
        ];

        foreach ($siteContents as $content) {
            SiteContent::updateOrCreate(
                ['key' => $content['key']],
                ['value' => $content['value'], 'group' => $content['group']]
            );
        }

        $this->call(SiteLinkSeeder::class);
    }
}