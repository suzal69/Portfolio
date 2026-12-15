<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Models\SiteContent::get('site_title', 'Sujal Sthapit | QA & Full-Stack Engineer') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#faf8f5] text-stone-900 font-sans antialiased selection:bg-[#b47b56] selection:text-[#171717]">

    <!-- Header / Navbar -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#d8d0c3] shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex justify-between items-center">
            <a href="{{ route('home') }}" class="font-bold text-base sm:text-lg tracking-wide text-stone-900">
                Sujal
            </a>
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="{{ route('home') }}" class="text-stone-600 hover:text-[#9a6240] transition-colors">Home</a>
                <a href="#about" class="text-stone-600 hover:text-[#9a6240] transition-colors">About</a>
                <a href="#projects" class="text-stone-600 hover:text-[#9a6240] transition-colors">Portfolio</a>
                <a href="#capabilities" class="text-stone-600 hover:text-[#9a6240] transition-colors">Capabilities</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="pt-32 sm:pt-40 lg:pt-48 pb-24 sm:pb-32 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative">
        <!-- Decorative glows -->
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[50%] bg-[#b47b56]/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[50%] bg-[#9a6240]/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-3 gap-8 items-center">
            <!-- First name -->
            <div class="lg:col-span-1 flex justify-end items-end">
                <h1 class="text-6xl lg:text-8xl font-black uppercase tracking-tighter text-stone-900 leading-none">
                    {{ \App\Models\SiteContent::get('hero_name_first', 'SUJAL') }}
                </h1>
            </div>

            <!-- Center portrait -->
            <div class="lg:col-span-1 relative flex justify-center">
                <div class="w-48 h-48 lg:w-64 lg:h-64 rounded-full overflow-hidden border border-[#e5dfd5] bg-white shadow-sm relative">
                    <img src="{{ asset('images/profile.jpg') }}" alt="Sujal Sthapit" class="w-full h-full object-cover object-top">
                </div>
            </div>

            <!-- Last name -->
            <div class="lg:col-span-1 flex justify-start items-end">
                <h1 class="text-6xl lg:text-8xl font-black uppercase tracking-tighter text-stone-900 leading-none">
                    {{ \App\Models\SiteContent::get('hero_name_last', 'STHAPIT') }}
                </h1>
            </div>
        </div>

        <!-- Metadata labels -->
        <div class="relative z-10 mt-12 flex flex-col items-center gap-6">
            <div class="flex items-center gap-6 text-xs sm:text-sm font-semibold uppercase tracking-wider text-[#9a6240]">
                <span>{{ \App\Models\SiteContent::get('hero_meta_1', 'QA & AUTOMATION ENGINEER') }}</span>
                <span class="w-px h-3 bg-[#e5dfd5]"></span>
                <span>{{ \App\Models\SiteContent::get('hero_meta_2', 'BASED IN KATHMANDU, NEPAL') }}</span>
            </div>
            <p class="text-stone-600 text-base sm:text-lg max-w-xl text-center leading-relaxed">
                {{ \App\Models\SiteContent::get('hero_intro', "I’m Sujal Sthapit, a Software QA & Full-Stack Engineer. I specialize in test automation with Playwright and pytest, backend development with Laravel and PHP, and building reliable, well-tested web applications.") }}
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#projects" class="inline-flex items-center justify-center rounded-full bg-[#171717] px-7 py-3.5 text-[#faf8f5] text-base font-bold hover:bg-[#2c2a29] whitespace-nowrap transition-colors duration-300">
                    {{ \App\Models\SiteContent::get('hero_cta_primary', 'Explore Portfolio') }}
                </a>
                <a href="#about" class="inline-flex items-center justify-center rounded-full border border-[#d6cfc4] bg-white/80 px-7 py-3.5 text-[#171717] text-base font-bold hover:bg-[#f2eee8] whitespace-nowrap transition-colors duration-300">
                    {{ \App\Models\SiteContent::get('hero_cta_secondary', 'About Me') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Tech & QA Stack Marquee Strip -->
    <section class="py-10 border-y border-[#e2dbd0] bg-[#faf8f5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden">
                <div class="animate-marquee flex gap-12 whitespace-nowrap">
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_label', 'Playwright') }}</span>
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_item_1', 'pytest') }}</span>
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_item_2', 'Postman') }}</span>
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_item_3', 'Laravel') }}</span>
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_item_4', 'PHP') }}</span>
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_item_5', 'PostgreSQL') }}</span>
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_item_6', 'GitHub Actions') }}</span>
                    <!-- Duplicate for seamless loop -->
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_label', 'Playwright') }}</span>
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_item_1', 'pytest') }}</span>
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_item_2', 'Postman') }}</span>
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_item_3', 'Laravel') }}</span>
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_item_4', 'PHP') }}</span>
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_item_5', 'PostgreSQL') }}</span>
                    <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-stone-600">{{ \App\Models\SiteContent::get('tech_item_6', 'GitHub Actions') }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Work Showcase -->
    @php $totalProjects = 1 + count($items ?? []); @endphp
    <section id="projects" class="scroll-mt-24 py-24 sm:py-32 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto bg-[#f5f1ea] border-t border-[#e2dbd0]" x-data="{ showAll: false }">
        <div class="flex flex-col gap-4 md:flex-row md:justify-between md:items-end mb-16">
            <div>
                <span class="text-sm font-semibold uppercase tracking-[0.32em] text-[#9a6240] mb-2 block">/ Portfolio</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-stone-900">
                    {{ \App\Models\SiteContent::get('projects_heading', 'Featured Work') }}
                </h2>
                <div class="mt-3 h-1 w-20 rounded-full bg-gradient-to-r from-[#b47b56] to-[#9a6240]"></div>
            </div>
            <p class="max-w-xl text-stone-600 text-sm leading-relaxed md:text-right">
                {{ \App\Models\SiteContent::get('projects_subtitle', 'A curated selection of QA automation and full-stack engineering projects.') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Featured QA-Portfolio GitHub Repo -->
            <div x-show="showAll || 0 < 6" x-transition class="flex-1 min-w-[320px] min-h-[420px] group relative p-6 transition-all duration-200 overflow-hidden rounded-[2rem] border border-[#d8d0c3] bg-white shadow-sm hover:border-[#b47b56]/60 hover:shadow-md">
                <img src="{{ asset('images/portfolio.jpg') }}" alt="QA-Portfolio" class="w-full h-40 object-cover rounded-xl mb-4">
                <div class="px-8 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-x-2 gap-y-1.5 mb-2">
                    <div class="flex items-center gap-x-1.5">
                        <span class="text-[10px] uppercase tracking-wider text-[#8c5838] font-semibold bg-[#f2eee8] px-2 py-1 rounded border border-[#e5dfd5]">Featured · GitHub</span>
                        <span class="text-[10px] uppercase tracking-wider text-[#8c5838] font-semibold bg-[#f2eee8] px-2 py-1 rounded border border-[#e5dfd5]">QA Automation</span>
                    </div>
                    <a href="https://github.com/suzal69/QA-Portfolio" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[#b47b56] hover:text-[#9a6240] transition-colors focus:outline-none rounded" aria-label="View QA-Portfolio on GitHub">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true" focusable="false"><title>GitHub</title><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C-4.42 7.92-5.3 6.6-5.3 6.6c-.926-.65.07-.672.07-.672 1.005.08 1.535 1.06 1.535 1.06 1.168 1.576 2.53 1.123 3.165 1.123 1.25-.397 2.12-1.01 2.12-1.01-1.02-.65-1.92-1.32-2.12-1.99-.07-.38-.29-1.04-.77-1.43-2.57-.36-5.28-1.28-5.28-5.71 0-1.26.45-2.29 1.19-3.1-.12-.3-.54-1.52.12-3.17 0 0 .96-.31 3.15 1.19a11.1 11.1 0 0 1 3 0c2.15-1.5 3.15-1.19 3.15-1.19.66 1.65.24 2.87.12 3.17.74.81 1.19 1.84 1.19 3.1 0 4.43-2.72 5.35-5.29 5.71.42.36.81 1.07.81 2.22 0 1.6-.01 2.9-.01 3.28 0 .315.22.695.83.575C20.565 21.79 24 17.29 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                        <span class="text-xs font-semibold uppercase tracking-wider whitespace-nowrap">GitHub</span>
                    </a>
                </div>
                <div class="h-full p-8 flex flex-col">
                    <h3 class="text-2xl font-black text-stone-900 tracking-tight mb-3 group-hover:text-[#b47b56] transition-colors duration-300">
                        {{ \App\Models\SiteContent::get('qa_portfolio_title', 'QA-Portfolio') }}
                    </h3>
                    <p class="text-stone-600 text-sm leading-relaxed mb-4 group-hover:text-stone-700 transition-colors duration-300">
                        {{ \App\Models\SiteContent::get('qa_portfolio_desc', 'End-to-end QA automation portfolio with Playwright, pytest, API testing, and CI/CD pipelines on GitHub Actions.') }}
                    </p>
                    <div class="flex flex-wrap gap-2 mt-auto">
                        <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8c5838]">Playwright</span>
                        <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8c5838]">pytest</span>
                        <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8c5838]">GitHub Actions</span>
                    </div>
                </div>
            </div>

            <!-- Database Portfolio Items -->
            @php $idx = 1; @endphp
            @forelse($items as $item)
                @php
                    $imageMap = ['Ecommerce' => 'ecommerce.jpg', 'Scraper' => 'scraper.png', 'Hostel' => 'hostel.png'];
                    $cardImage = 'portfolio.jpg';
                    foreach ($imageMap as $keyword => $file) {
                        if (stripos($item->title, $keyword) !== false) { $cardImage = $file; break; }
                    }
                @endphp
                <div x-show="showAll || {{ $idx }} < 6" x-transition class="flex-1 min-w-[320px] min-h-[420px] group relative p-6 transition-all duration-200 overflow-hidden rounded-[2rem] border border-[#d8d0c3] bg-white shadow-sm hover:border-[#b47b56]/60 hover:shadow-md">
                    <img src="{{ asset('images/' . $cardImage) }}" alt="{{ $item->title }}" class="w-full h-40 object-cover rounded-xl mb-4">
                    <div class="px-8 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-x-2 gap-y-1.5 mb-2">
                        <span class="text-[10px] uppercase tracking-wider text-[#8c5838] font-semibold bg-[#f2eee8] px-2 py-1 rounded border border-[#e5dfd5]">Featured</span>
                        @if($item->github_url || $item->live_url)
                            <div class="flex items-center gap-2">
                                @if($item->github_url)
                                    <a href="{{ $item->github_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[#b47b56] hover:text-[#9a6240] transition-colors focus:outline-none rounded" aria-label="View {{ $item->title }} on GitHub">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true" focusable="false"><title>GitHub</title><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C-4.42 7.92-5.3 6.6-5.3 6.6c-.926-.65.07-.672.07-.672 1.005.08 1.535 1.06 1.535 1.06 1.168 1.576 2.53 1.123 3.165 1.123 1.25-.397 2.12-1.01 2.12-1.01-1.02-.65-1.92-1.32-2.12-1.99-.07-.38-.29-1.04-.77-1.43-2.57-.36-5.28-1.28-5.28-5.71 0-1.26.45-2.29 1.19-3.1-.12-.3-.54-1.52.12-3.17 0 0 .96-.31 3.15 1.19a11.1 11.1 0 0 1 3 0c2.15-1.5 3.15-1.19 3.15-1.19.66 1.65.24 2.87.12 3.17.74.81 1.19 1.84 1.19 3.1 0 4.43-2.72 5.35-5.29 5.71.42.36.81 1.07.81 2.22 0 1.6-.01 2.9-.01 3.28 0 .315.22.695.83.575C20.565 21.79 24 17.29 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                                        <span class="text-xs font-semibold uppercase tracking-wider whitespace-nowrap">GitHub</span>
                                    </a>
                                @endif
                                @if(!empty($item->live_url))
                                    <!-- Live demo link rendered only when a live_url is confirmed on the portfolio item (none seeded yet; add via admin or seeder). -->
                                    <a href="{{ $item->live_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[#b47b56] hover:text-[#9a6240] transition-colors focus:outline-none rounded" aria-label="View {{ $item->title }} live demo">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><title>Live Demo</title><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>
                                        <span class="text-xs font-semibold uppercase tracking-wider whitespace-nowrap">Live Demo</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="h-full p-8 flex flex-col">
                        <h4 class="text-xl font-black text-stone-900 tracking-tight mb-3 group-hover:text-[#b47b56] transition-colors duration-300">{{ $item->title }}</h4>
                        <p class="text-stone-600 text-sm leading-relaxed mb-4 group-hover:text-stone-700 transition-colors duration-300">{{ Str::limit($item->description, 150) }}</p>
                        <div class="flex flex-wrap gap-2 mt-auto">
                            @foreach(array_slice(explode(',', $item->tech_stack), 0, 5) as $tech)
                                <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8c5838]">{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @php $idx++; @endphp
            @empty
                <div class="flex-1 min-w-[320px] min-h-[420px] flex items-center justify-center rounded-[2rem] border border-[#e5dfd5] bg-[#f2eee8]">
                    <p class="text-stone-600 text-center">No projects added yet. Publish entries from the admin area when you are ready.</p>
                </div>
            @endforelse
        </div>
        @if($totalProjects > 6)
            <div class="mt-8 flex justify-center">
                <button x-on:click="showAll = !showAll"
                        x-text="showAll ? 'Show Less' : 'Show More Projects'"
                        class="inline-flex items-center justify-center rounded-full bg-[#171717] px-7 py-3.5 text-[#faf8f5] text-base font-bold hover:bg-[#2c2a29] whitespace-nowrap transition-colors duration-300">
                </button>
            </div>
        @endif
    </section>

    <!-- About Me Section -->
    <section id="about" class="scroll-mt-24 py-24 sm:py-32 bg-[#ebe5da] border-t border-[#ddd4c5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div>
                        <span class="text-sm font-semibold uppercase tracking-[0.32em] text-[#9a6240]">/ About Me</span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-stone-900">
                            {{ \App\Models\SiteContent::get('about_heading', 'Engineered for reliability, performance, and clean maintainability.') }}
                        </h2>
                    </div>
                    <p class="text-stone-600 text-base sm:text-lg leading-relaxed max-w-xl">
                        {{ \App\Models\SiteContent::get('about_bio', 'With a background in Information Management (BIM), I bridge the gap between business logic and technical execution. From developing authenticated CRUD applications with Eloquent ORM to deploying live e-commerce solutions with custom analytics tracking, I focus on writing clean, maintainable code that delivers real-world value.') }}
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-6">
                        <div class="p-4 rounded-[1.5rem] bg-white border border-[#d8d0c3] shadow-sm transition-all duration-200 hover:border-[#b47b56]/60 hover:shadow-md">
                            <span class="text-3xl font-black text-stone-900">{{ \App\Models\SiteContent::get('about_stat_1', '8th') }}</span>
                            <p class="text-xs uppercase tracking-wider text-stone-600 mt-1">{{ \App\Models\SiteContent::get('about_stat_1_label', 'Semester BIM Student') }}</p>
                        </div>
                        <div class="p-4 rounded-[1.5rem] bg-white border border-[#d8d0c3] shadow-sm transition-all duration-200 hover:border-[#b47b56]/60 hover:shadow-md">
                            <span class="text-3xl font-black text-stone-900">{{ \App\Models\SiteContent::get('about_stat_2', '3+') }}</span>
                            <p class="text-xs uppercase tracking-wider text-stone-600 mt-1">{{ \App\Models\SiteContent::get('about_stat_2_label', 'Completed Projects') }}</p>
                        </div>
                    </div>
                </div>
                <div class="relative flex justify-center">
                    <div class="w-64 h-64 lg:w-80 lg:h-80 rounded-[2rem] overflow-hidden border border-[#e5dfd5] bg-white shadow-sm relative">
                        <img src="{{ asset('images/profile.jpg') }}" alt="Sujal Sthapit" class="w-full h-full object-cover object-top">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- What I Do & How I Test -->
    <section id="capabilities" class="scroll-mt-24 py-24 sm:py-32 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto bg-[#f5f1ea] border-t border-[#e2dbd0]">
        <div x-data="{ activeCap: 1 }" class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">

            <!-- Left: Cross-fading preview card -->
            <div class="space-y-4">
                <div class="h-[300px] rounded-[2rem] border border-[#d8d0c3] bg-white p-6 shadow-sm relative overflow-hidden transition-all duration-200 hover:border-[#b47b56]/60 hover:shadow-md">
                    <div x-show="activeCap === 1"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-4"
                         class="absolute inset-0 flex flex-col items-center justify-center text-center p-6">
                        <div class="w-16 h-16 rounded-full bg-[#f2eee8] flex items-center justify-center mb-4">
                            <span class="text-[#8c5838] text-xl">🤖</span>
                        </div>
                        <h4 class="text-xl font-bold text-stone-900 mb-2">{{ \App\Models\SiteContent::get('cap_01_title', 'Test Automation & CI') }}</h4>
                        <p class="text-stone-600 text-sm">{{ \App\Models\SiteContent::get('cap_01_desc', 'Playwright and pytest end-to-end UI/API testing integrated with GitHub Actions for continuous quality assurance.') }}</p>
                    </div>

                    <div x-show="activeCap === 2"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-4"
                         class="absolute inset-0 flex flex-col items-center justify-center text-center p-6">
                        <div class="w-16 h-16 rounded-full bg-[#f2eee8] flex items-center justify-center mb-4">
                            <span class="text-[#9a6240] text-xl">🔍</span>
                        </div>
                        <h4 class="text-xl font-bold text-stone-900 mb-2">{{ \App\Models\SiteContent::get('cap_02_title', 'Exploratory, RBAC & API QA') }}</h4>
                        <p class="text-stone-600 text-sm">{{ \App\Models\SiteContent::get('cap_02_desc', 'Exploratory testing, role-based access control validation, and API contract testing across Laravel backends.') }}</p>
                    </div>

                    <div x-show="activeCap === 3"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-4"
                         class="absolute inset-0 flex flex-col items-center justify-center text-center p-6">
                        <div class="w-16 h-16 rounded-full bg-[#f2eee8] flex items-center justify-center mb-4">
                            <span class="text-[#9a6240] text-xl">⚡</span>
                        </div>
                        <h4 class="text-xl font-bold text-stone-900 mb-2">{{ \App\Models\SiteContent::get('cap_03_title', 'Full-Stack Laravel Development') }}</h4>
                        <p class="text-stone-600 text-sm">{{ \App\Models\SiteContent::get('cap_03_desc', 'Full-stack Laravel applications with Eloquent ORM, relational database design, and Python-driven backend logic.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Right: Numbered interactive accordion rows -->
            <div class="space-y-3">
                <div @click="activeCap = 1" @mouseenter="activeCap = 1"
                     :class="activeCap === 1 ? 'bg-[#f2eee8] border-[#b47b56]' : ''"
                     class="cursor-pointer group px-4 py-3 rounded-[1.5rem] bg-white border border-[#d8d0c3] shadow-sm transition-all duration-200 hover:border-[#b47b56]/60 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">
                    <div class="flex justify-between items-start">
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-black text-[#9a6240]">01</span>
                            <span class="text-sm font-semibold text-stone-900 group-hover:text-[#b47b56] transition-colors">{{ \App\Models\SiteContent::get('cap_01_title', 'TEST AUTOMATION & CI') }}</span>
                        </div>
                        <span class="text-xs text-stone-600">Click to expand</span>
                    </div>
                </div>

                <div @click="activeCap = 2" @mouseenter="activeCap = 2"
                     :class="activeCap === 2 ? 'bg-[#f2eee8] border-[#b47b56]' : ''"
                     class="cursor-pointer group px-4 py-3 rounded-[1.5rem] bg-white border border-[#d8d0c3] shadow-sm transition-all duration-200 hover:border-[#b47b56]/60 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">
                    <div class="flex justify-between items-start">
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-black text-[#9a6240]">02</span>
                            <span class="text-sm font-semibold text-stone-900 group-hover:text-[#b47b56] transition-colors">{{ \App\Models\SiteContent::get('cap_02_title', 'EXPLORATORY, RBAC & API QA') }}</span>
                        </div>
                        <span class="text-xs text-stone-600">Click to expand</span>
                    </div>
                </div>

                <div @click="activeCap = 3" @mouseenter="activeCap = 3"
                     :class="activeCap === 3 ? 'bg-[#f2eee8] border-[#b47b56]' : ''"
                     class="cursor-pointer group px-4 py-3 rounded-[1.5rem] bg-white border border-[#d8d0c3] shadow-sm transition-all duration-200 hover:border-[#b47b56]/60 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">
                    <div class="flex justify-between items-start">
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-black text-[#9a6240]">03</span>
                            <span class="text-sm font-semibold text-stone-900 group-hover:text-[#b47b56] transition-colors">{{ \App\Models\SiteContent::get('cap_03_title', 'FULL-STACK LARAVEL DEVELOPMENT') }}</span>
                        </div>
                        <span class="text-xs text-stone-600">Click to expand</span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Closing CTA & Footer -->
    <section class="py-16 border-t border-[#e2dbd0] bg-[#ebe5da]">
        <!-- Marquee Ticker Divider -->
        <div class="overflow-hidden whitespace-nowrap animate-marquee px-4 sm:px-6 lg:px-8">
            <span class="inline-block text-xs sm:text-sm font-bold uppercase tracking-widest text-[#9a6240]">
                {{ \App\Models\SiteContent::get('cta_divider', "LET'S TALK · OPEN TO QA ROLES ·") }}
            </span>
            <span class="inline-block w-8"></span>
            <span class="inline-block text-xs sm:text-sm font-bold uppercase tracking-widest text-[#9a6240]">
                {{ \App\Models\SiteContent::get('cta_divider', "LET'S TALK · OPEN TO QA ROLES ·") }}
            </span>
            <span class="inline-block w-8"></span>
            <span class="inline-block text-xs sm:text-sm font-bold uppercase tracking-widest text-[#9a6240]">
                {{ \App\Models\SiteContent::get('cta_divider', "LET'S TALK · OPEN TO QA ROLES ·") }}
            </span>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">
            <a href="mailto:sthapitsuzal@gmail.com" class="inline-flex items-center justify-center rounded-full border border-[#d6cfc4] bg-white/80 px-8 py-4 text-[#171717] text-base font-bold whitespace-nowrap hover:bg-[#f2eee8] hover:border-[#b47b56]/50 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">
                {{ \App\Models\SiteContent::get('cta_primary', 'CONTACT ME') }}
            </a>
        </div>

        <footer class="border-t border-[#d4cbbd] py-8 px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-6 text-sm text-stone-600 bg-[#e3ddd2]">
            <p class="whitespace-nowrap">{{ \App\Models\SiteContent::get('footer_text', '© ' . date('Y') . ' Sujal Sthapit. Crafted with Laravel & Tailwind CSS.') }}</p>
            <div class="flex flex-row items-center gap-6 whitespace-nowrap">
                <a href="https://github.com/suzal69" target="_blank" rel="noopener noreferrer" class="border-b border-[#b47b56]/40 hover:border-b-[#b47b56] hover:text-stone-900 transition-all text-stone-600 focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50 rounded">GitHub</a>
                <a href="https://www.linkedin.com/in/suzal-sthapit" target="_blank" rel="noopener noreferrer" class="border-b border-[#b47b56]/40 hover:border-b-[#b47b56] hover:text-stone-900 transition-all text-stone-600 focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50 rounded">LinkedIn</a>
                <a href="mailto:sthapitsuzal@gmail.com" class="border-b border-[#b47b56]/40 hover:border-b-[#b47b56] hover:text-stone-900 transition-all text-stone-600 focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50 rounded">Email</a>
            </div>
        </footer>
    </section>

</body>
</html>
