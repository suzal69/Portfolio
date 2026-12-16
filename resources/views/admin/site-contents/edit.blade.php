<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-stone-900 leading-tight">
                {{ __('Manage Site Content') }}
            </h2>
            <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 bg-stone-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#171717] focus:outline-none focus:ring-2 focus:ring-[#b47b56]">
                View Site
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-4 sm:p-6 border border-[#d8d0c3]">

                @if(session('success'))
                    <div class="mb-4 p-4 bg-[#b47b56]/10 border border-[#b47b56]/20 rounded-md text-[#b47b56]">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-[#b47b56]/10 border border-[#b47b56]/20 rounded-md text-[#b47b56]">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <p class="mb-6 text-sm text-stone-600">
                    Edit the editable text blocks used across the public site. Leave a value blank to fall back to the default.
                </p>

                @php
                    $defaultBlocks = [
                        'site_title' => 'Sujal Sthapit | QA & Full-Stack Engineer',
                        'hero_badge' => 'Software QA & Automation Engineer',
                        'hero_name_first' => 'SUJAL',
                        'hero_name_last' => 'STHAPIT',
                        'hero_meta_1' => 'QA & AUTOMATION ENGINEER',
                        'hero_meta_2' => 'BASED IN KATHMANDU, NEPAL',
                        'hero_intro' => "I’m Sujal Sthapit, a Software QA & Automation Engineer. I test web applications end to end with Playwright and pytest, validate APIs and role-based permissions, and document defects with clear reproduction steps. My full-stack Laravel background helps me trace issues to their root cause and ship fixes that stay fixed.",
                        'hero_cta_primary' => 'Explore Portfolio',
                        'hero_cta_secondary' => 'About Me',
                        'tech_label' => 'Playwright',
                        'tech_item_1' => 'pytest',
                        'tech_item_2' => 'Postman',
                        'tech_item_3' => 'Laravel',
                        'tech_item_4' => 'PHP',
                        'tech_item_5' => 'PostgreSQL',
                        'tech_item_6' => 'GitHub Actions',
                        'about_heading' => 'Quality-first engineering, backed by full-stack depth.',
                        'about_bio' => 'I’m a Software QA & Automation Engineer with a background in Information Management (BIM). I focus on software quality: writing Playwright and pytest automation, validating APIs and role-based permissions, and documenting defects with clear reproduction steps. Because I also build with Laravel, PHP, and PostgreSQL, I can trace an issue from the interface down to the database and verify the fix properly.',
                        'about_stat_1' => '8th',
                        'about_stat_1_label' => 'Semester BIM Student',
                        'about_stat_2' => '3+',
                        'about_stat_2_label' => 'Completed Projects',
                        'projects_heading' => 'Featured Work',
                        'projects_subtitle' => 'A curated selection of QA automation and full-stack engineering projects.',
                        'bugs_heading' => "Bugs I've Found",
                        'bugs_subtitle' => 'Sanitized defects documented with severity, reproduction steps, and expected vs. actual results. Open a card to read the full report.',
                        'timeline_heading' => 'Experience, Education & Teaching',
                        'timeline_subtitle' => 'The roles, study, and teaching that shape how I approach software quality.',
                        'capabilities_heading' => 'QA & Test Automation First, Full-Stack Depth Behind It',
                        'capabilities_subtitle' => 'I lead with testing and automation. Laravel development is the supporting depth that helps me isolate root causes and verify fixes.',
                        'cap_01_title' => 'Test Automation & CI',
                        'cap_01_desc' => 'Playwright and pytest end-to-end UI/API testing integrated with GitHub Actions for continuous quality assurance.',
                        'cap_02_title' => 'Exploratory, RBAC & API QA',
                        'cap_02_desc' => 'Exploratory testing, role-based access control validation, and API contract testing across Laravel backends.',
                        'cap_03_title' => 'Full-Stack Laravel Development',
                        'cap_03_desc' => 'I build and maintain the Laravel applications I test: Eloquent models, relational schemas, and API endpoints. This development background helps me isolate root causes and verify fixes end to end.',
                        'cta_divider' => "LET'S TALK · OPEN TO QA ROLES ·",
                        'cta_primary' => 'CONTACT ME',
                        'footer_text' => '© ' . date('Y') . ' Sujal Sthapit. Crafted with Laravel & Tailwind CSS.',
                        'brand_name' => 'Sujal Sthapit',
                        'contact_email' => 'sthapitsuzal@gmail.com',
                        'cv_path' => 'cv/Sujal-Sthapit-CV.pdf',
                        'hero_portrait_path' => 'images/profile.jpg',
                        'about_portrait_path' => 'images/profile.jpg',
                        'contact_modal_title' => "Let's build better software",
                        'contact_success_heading' => 'Thanks for reaching out',
                        'contact_response_note' => 'Usually replies within a day or two.',
                    ];

                    $sections = [
                        'settings' => [
                            'label' => 'Global Settings',
                            'desc' => 'Brand name, public contact email, and the CV file path.',
                            'keys' => ['brand_name', 'contact_email', 'cv_path'],
                        ],
                        'hero' => [
                            'label' => 'Hero Section',
                            'desc' => 'The top section of the homepage with your name, title, introduction, and portrait.',
                            'keys' => ['site_title', 'hero_badge', 'hero_name_first', 'hero_name_last', 'hero_meta_1', 'hero_meta_2', 'hero_intro', 'hero_cta_primary', 'hero_cta_secondary', 'hero_portrait_path'],
                        ],
                        'tech' => [
                            'label' => 'Tech & QA Strip',
                            'desc' => 'The scrolling marquee of technologies shown below the hero.',
                            'keys' => ['tech_label', 'tech_item_1', 'tech_item_2', 'tech_item_3', 'tech_item_4', 'tech_item_5', 'tech_item_6'],
                        ],
                        'about' => [
                            'label' => 'About Me',
                            'desc' => 'Your bio, headline, key statistics, and portrait shown in the About section.',
                            'keys' => ['about_heading', 'about_bio', 'about_stat_1', 'about_stat_1_label', 'about_stat_2', 'about_stat_2_label', 'about_portrait_path'],
                        ],
                        'projects' => [
                            'label' => 'Featured Work',
                            'desc' => 'The portfolio section heading and subtitle. Project cards come from Manage Projects.',
                            'keys' => ['projects_heading', 'projects_subtitle'],
                        ],
                        'bugs' => [
                            'label' => 'Bug Showcase',
                            'desc' => 'Heading and subtitle for the bug report showcase section.',
                            'keys' => ['bugs_heading', 'bugs_subtitle'],
                        ],
                        'timeline' => [
                            'label' => 'Experience Timeline',
                            'desc' => 'Heading and subtitle for the experience, education, and teaching timeline.',
                            'keys' => ['timeline_heading', 'timeline_subtitle'],
                        ],
                        'capabilities' => [
                            'label' => 'Capabilities',
                            'desc' => 'The heading and three capability cards shown under “What I Do & How I Test”.',
                            'keys' => ['capabilities_heading', 'capabilities_subtitle', 'cap_01_title', 'cap_01_desc', 'cap_02_title', 'cap_02_desc', 'cap_03_title', 'cap_03_desc'],
                        ],
                        'contact' => [
                            'label' => 'Contact Modal',
                            'desc' => 'Copy shown inside the contact form and its success state.',
                            'keys' => ['contact_modal_title', 'contact_success_heading', 'contact_response_note'],
                        ],
                        'cta' => [
                            'label' => 'CTA & Footer',
                            'desc' => 'The closing call-to-action and footer copyright text.',
                            'keys' => ['cta_divider', 'cta_primary', 'footer_text'],
                        ],
                    ];

                    $fieldHints = [
                        'site_title' => 'Browser tab title and site name.',
                        'hero_badge' => 'Small badge shown above your name.',
                        'hero_name_first' => 'First name (large, left side).',
                        'hero_name_last' => 'Last name (large, right side).',
                        'hero_meta_1' => 'Role/title shown below your name.',
                        'hero_meta_2' => 'Location shown below your name.',
                        'hero_intro' => 'Short bio shown in the hero section.',
                        'hero_cta_primary' => 'Primary call-to-action button text.',
                        'hero_cta_secondary' => 'Secondary call-to-action button text.',
                        'tech_label' => 'Label shown before the tech marquee.',
                        'tech_item_1' => 'First technology in the marquee.',
                        'tech_item_2' => 'Second technology in the marquee.',
                        'tech_item_3' => 'Third technology in the marquee.',
                        'tech_item_4' => 'Fourth technology in the marquee.',
                        'tech_item_5' => 'Fifth technology in the marquee.',
                        'tech_item_6' => 'Sixth technology in the marquee.',
                        'about_heading' => 'About section headline.',
                        'about_bio' => 'About section body text.',
                        'about_stat_1' => 'First statistic (large number).',
                        'about_stat_1_label' => 'Label for the first statistic.',
                        'about_stat_2' => 'Second statistic (large number).',
                        'about_stat_2_label' => 'Label for the second statistic.',
                        'projects_heading' => 'Featured Work section heading.',
                        'projects_subtitle' => 'Featured Work section subtitle.',
                        'bugs_heading' => 'Heading for the bug report showcase.',
                        'bugs_subtitle' => 'Short description under the bug showcase heading.',
                        'timeline_heading' => 'Heading for the experience timeline.',
                        'timeline_subtitle' => 'Short description under the timeline heading.',
                        'capabilities_heading' => 'Heading above the capability cards.',
                        'capabilities_subtitle' => 'Short description beside the capabilities heading.',
                        'cap_01_title' => 'First capability card title.',
                        'cap_01_desc' => 'First capability card description.',
                        'cap_02_title' => 'Second capability card title.',
                        'cap_02_desc' => 'Second capability card description.',
                        'cap_03_title' => 'Third capability card title.',
                        'cap_03_desc' => 'Third capability card description.',
                        'cta_divider' => 'Text shown in the scrolling CTA divider.',
                        'cta_primary' => 'Contact button text.',
                        'footer_text' => 'Footer copyright text.',
                        'brand_name' => 'Name shown in the navbar and page titles.',
                        'contact_email' => 'Public email used by contact links.',
                        'cv_path' => 'Path or URL to the downloadable CV (PDF).',
                        'hero_portrait_path' => 'Hero portrait image path or URL.',
                        'about_portrait_path' => 'About section portrait image path or URL.',
                        'contact_modal_title' => 'Title at the top of the contact modal.',
                        'contact_success_heading' => 'Heading shown after a message is sent.',
                        'contact_response_note' => 'Small note beside the send button.',
                    ];
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
                    <!-- Sticky section navigation (site-contents editor only) -->
                    <aside class="hidden lg:block lg:sticky lg:top-24 self-start">
                        <nav aria-label="Site content sections" class="space-y-1 border border-[#d8d0c3] bg-[#faf8f5] rounded-lg p-4">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400 mb-3">On this page</p>
                            @foreach($sections as $sectionKey => $section)
                                <a href="#section-{{ $sectionKey }}" class="block px-3 py-2 rounded-md text-sm text-stone-600 hover:text-[#b47b56] hover:bg-[#f5f1ea] focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50 transition-colors">
                                    {{ $section['label'] }}
                                </a>
                            @endforeach
                        </nav>
                    </aside>

                    <form action="{{ route('site-contents.update') }}" method="POST" class="space-y-8 lg:col-span-3">
                        @csrf
                        @method('PUT')

                        @foreach($sections as $sectionKey => $section)
                            <div id="section-{{ $sectionKey }}" class="scroll-mt-28 bg-[#f5f1ea] border border-[#d8d0c3] rounded-lg p-4 sm:p-6 mb-8">
                                <div class="flex items-center gap-2 mb-4">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider text-[#9a6240] bg-[#f2eee8]">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="currentColor" aria-hidden="true"><path d="M3 12a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2zm10-2a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1z"/></svg>
                                        {{ $sectionKey }}
                                    </span>
                                    <h3 class="text-base font-semibold text-stone-900">{{ $section['label'] }}</h3>
                                </div>
                                <p class="text-xs text-stone-500 mb-4">{{ $section['desc'] }}</p>
                                <div class="space-y-4">
                                    @foreach($section['keys'] as $key)
                                        @php $defaultLabel = $defaultBlocks[$key] ?? ''; @endphp
                                        <div class="border border-[#d8d0c3] rounded-lg p-4 bg-white">
                                            <x-input-label for="blocks[{{ $key }}]" :value="__(ucfirst(str_replace('_', ' ', $key)))" />
                                            <textarea
                                                id="blocks[{{ $key }}]"
                                                name="blocks[{{ $key }}]"
                                                rows="3"
                                                class="block w-full border border-[#d8d0c3] bg-white text-stone-900 rounded-md shadow-sm placeholder-stone-400 focus:border-[#b47b56] focus:ring-[#b47b56] focus:outline-none transition-colors duration-200"
                                            >{{ old('blocks.'.$key, $contents->get($key, $defaultLabel ?? '')) ?? '' }}</textarea>
                                            @if(array_key_exists($key, $fieldHints))
                                                <p class="mt-1 text-xs text-stone-500 italic">{{ $fieldHints[$key] }}</p>
                                            @endif
                                            <p class="mt-2 text-[10px] text-stone-400 uppercase tracking-wider">Default: {{ $defaultLabel }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <div class="flex flex-wrap items-center gap-4 pt-8 border-t border-[#d8d0c3]">
                            <x-primary-button>{{ __('Save Changes') }}</x-primary-button>
                            <a href="{{ route('portfolio.index') }}" class="text-sm text-stone-600 hover:text-[#b47b56] hover:underline">Cancel</a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
