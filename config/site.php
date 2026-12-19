<?php

/*
|--------------------------------------------------------------------------
| Site Content Defaults
|--------------------------------------------------------------------------
|
| The single source of truth for every editable SiteContent block. The
| public views, the admin editor, and the seeders all read from here;
| values saved in the database always take priority.
|
*/

return [

    'defaults' => [
        // Global settings
        'site_title' => 'Sujal Sthapit | QA & Automation Engineer',
        'brand_name' => 'Sujal Sthapit',
        'contact_email' => 'sthapitsuzal@gmail.com',
        'cv_path' => 'cv/Sujal-Sthapit-CV.pdf',
        'meta_description' => 'Portfolio of Sujal Sthapit, a Software QA & Automation Engineer based in Kathmandu, Nepal. Playwright and pytest automation, API testing, and full-stack Laravel development.',
        'ga_measurement_id' => '',

        // Hero
        'hero_badge' => 'Software QA & Automation Engineer',
        'hero_name_first' => 'SUJAL',
        'hero_name_last' => 'STHAPIT',
        'hero_meta_1' => 'QA & AUTOMATION ENGINEER',
        'hero_meta_2' => 'BASED IN KATHMANDU, NEPAL',
        'hero_intro' => 'I’m Sujal Sthapit, a Software QA & Automation Engineer. I test web applications end to end with Playwright and pytest, validate APIs and role-based permissions, and document defects with clear reproduction steps. My full-stack Laravel background helps me trace issues to their root cause and ship fixes that stay fixed.',
        'hero_cta_primary' => 'Explore Portfolio',
        'hero_cta_secondary' => 'About Me',
        'hero_portrait_path' => 'images/profile.jpg',

        // Tech & QA strip
        'tech_label' => 'Playwright',
        'tech_item_1' => 'pytest',
        'tech_item_2' => 'Postman',
        'tech_item_3' => 'Laravel',
        'tech_item_4' => 'PHP',
        'tech_item_5' => 'PostgreSQL',
        'tech_item_6' => 'GitHub Actions',

        // About
        'about_heading' => 'Quality-first engineering, backed by full-stack depth.',
        'about_bio' => 'I’m a Software QA & Automation Engineer with a background in Information Management (BIM). I focus on software quality: writing Playwright and pytest automation, validating APIs and role-based permissions, and documenting defects with clear reproduction steps. Because I also build with Laravel, PHP, and PostgreSQL, I can trace an issue from the interface down to the database and verify the fix properly.',
        'about_stat_1' => '8th',
        'about_stat_1_label' => 'Semester BIM Student',
        'about_stat_2' => '3+',
        'about_stat_2_label' => 'Completed Projects',
        'about_portrait_path' => 'images/profile.jpg',

        // Featured work
        'projects_heading' => 'Featured Work',
        'projects_subtitle' => 'A curated selection of QA automation and full-stack engineering projects.',

        // Bug showcase
        'bugs_heading' => "Bugs I've Found",
        'bugs_subtitle' => 'Sanitized defects documented with severity, reproduction steps, and expected vs. actual results. Open a card to read the full report.',

        // Timeline
        'timeline_heading' => 'Experience, Education & Teaching',
        'timeline_subtitle' => 'The roles, study, and teaching that shape how I approach software quality.',

        // Capabilities
        'capabilities_heading' => 'QA & Test Automation First, Full-Stack Depth Behind It',
        'capabilities_subtitle' => 'I lead with testing and automation. Laravel development is the supporting depth that helps me isolate root causes and verify fixes.',
        'cap_01_title' => 'Test Automation & CI',
        'cap_01_desc' => 'Playwright and pytest end-to-end UI/API testing integrated with GitHub Actions for continuous quality assurance.',
        'cap_02_title' => 'Exploratory, RBAC & API QA',
        'cap_02_desc' => 'Exploratory testing, role-based access control validation, and API contract testing across Laravel backends.',
        'cap_03_title' => 'Full-Stack Laravel Development',
        'cap_03_desc' => 'I build and maintain the Laravel applications I test: Eloquent models, relational schemas, and API endpoints. This development background helps me isolate root causes and verify fixes end to end.',

        // Contact modal
        'contact_modal_title' => "Let's build better software",
        'contact_success_heading' => 'Thanks for reaching out',
        'contact_response_note' => 'Usually replies within a day or two.',

        // CTA & footer
        'cta_divider' => "LET'S TALK · OPEN TO QA ROLES ·",
        'cta_primary' => 'CONTACT ME',
        'footer_text' => '© '.date('Y').' Sujal Sthapit. Crafted with Laravel & Tailwind CSS.',
    ],

];
