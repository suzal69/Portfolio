<!DOCTYPE html>
<html lang="en" class="scroll-smooth overflow-x-clip">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Models\SiteContent::get('site_title', 'Sujal Sthapit | QA & Full-Stack Engineer') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#faf8f5] text-stone-900 font-sans antialiased overflow-x-clip selection:bg-[#b47b56] selection:text-[#171717]">

    @php
        $cvPath = 'cv/Sujal-Sthapit-CV.pdf';
        $cvAvailable = file_exists(public_path($cvPath));
        $cvUrl = asset($cvPath);
    @endphp

    <!-- Header / Navbar -->
    <header x-data="{ open: false }"
            @keydown.escape.window="open = false"
            class="fixed top-0 left-0 right-0 z-50 w-full bg-white/95 backdrop-blur-md border-b border-[#d8d0c3] shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex justify-between items-center gap-4">
            <a href="{{ route('home') }}" class="font-bold text-base sm:text-lg tracking-wide text-stone-900 shrink-0">
                Sujal
            </a>
            <nav class="hidden md:flex items-center gap-6 lg:gap-8 text-sm font-medium" aria-label="Primary">
                <a href="{{ route('home') }}" class="whitespace-nowrap text-stone-600 hover:text-[#9a6240] transition-colors">Home</a>
                <a href="#about" class="whitespace-nowrap text-stone-600 hover:text-[#9a6240] transition-colors">About</a>
                <a href="#experience" class="whitespace-nowrap text-stone-600 hover:text-[#9a6240] transition-colors">Timeline</a>
                <a href="#projects" class="whitespace-nowrap text-stone-600 hover:text-[#9a6240] transition-colors">Portfolio</a>
                <a href="#bugs" class="whitespace-nowrap text-stone-600 hover:text-[#9a6240] transition-colors">Bugs</a>
                <a href="#capabilities" class="whitespace-nowrap text-stone-600 hover:text-[#9a6240] transition-colors">Capabilities</a>
            </nav>
            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open ? 'true' : 'false'"
                    aria-controls="mobile-nav"
                    aria-label="Toggle navigation menu"
                    class="md:hidden inline-flex items-center justify-center w-11 h-11 -mr-2 rounded-full text-stone-700 hover:text-[#9a6240] hover:bg-[#f2eee8] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#b47b56]/50">
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
                <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        </div>

        <!-- Mobile navigation panel -->
        <nav id="mobile-nav" x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden border-t border-[#e5dfd5] bg-[#faf8f5]/95 backdrop-blur-md"
             aria-label="Mobile">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex flex-col text-sm font-medium">
                <a href="{{ route('home') }}" @click="open = false" class="px-3 py-3 rounded-xl text-stone-700 hover:text-[#9a6240] hover:bg-[#f2eee8] transition-colors">Home</a>
                <a href="#about" @click="open = false" class="px-3 py-3 rounded-xl text-stone-700 hover:text-[#9a6240] hover:bg-[#f2eee8] transition-colors">About</a>
                <a href="#experience" @click="open = false" class="px-3 py-3 rounded-xl text-stone-700 hover:text-[#9a6240] hover:bg-[#f2eee8] transition-colors">Timeline</a>
                <a href="#projects" @click="open = false" class="px-3 py-3 rounded-xl text-stone-700 hover:text-[#9a6240] hover:bg-[#f2eee8] transition-colors">Portfolio</a>
                <a href="#bugs" @click="open = false" class="px-3 py-3 rounded-xl text-stone-700 hover:text-[#9a6240] hover:bg-[#f2eee8] transition-colors">Bugs</a>
                <a href="#capabilities" @click="open = false" class="px-3 py-3 rounded-xl text-stone-700 hover:text-[#9a6240] hover:bg-[#f2eee8] transition-colors">Capabilities</a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="pt-28 sm:pt-32 lg:pt-40 pb-20 sm:pb-28 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative">
        <!-- Decorative glows -->
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[50%] bg-[#b47b56]/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[50%] bg-[#9a6240]/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="relative z-10 mb-6 sm:mb-8 flex justify-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#e5dfd5] bg-white/70 px-4 py-1.5 text-[10px] sm:text-xs font-semibold uppercase tracking-[0.22em] text-[#9a6240]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#b47b56]" aria-hidden="true"></span>
                {{ \App\Models\SiteContent::get('hero_badge', 'Software QA & Automation Engineer') }}
            </span>
        </div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-center">
            <!-- First name -->
            <div class="lg:col-span-1 flex justify-center lg:justify-end items-end min-w-0">
                <h1 class="max-w-full text-6xl lg:text-8xl font-black uppercase tracking-tighter text-stone-900 leading-none text-center lg:text-right">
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
            <div class="lg:col-span-1 flex justify-center lg:justify-start items-end min-w-0">
                <h1 class="max-w-full text-6xl lg:text-8xl font-black uppercase tracking-tighter text-stone-900 leading-none text-center lg:text-left">
                    {{ \App\Models\SiteContent::get('hero_name_last', 'STHAPIT') }}
                </h1>
            </div>
        </div>

        <!-- Metadata labels -->
        <div class="relative z-10 mt-10 sm:mt-12 flex flex-col items-center gap-6">
            <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-center text-xs sm:text-sm font-semibold uppercase tracking-wider text-[#9a6240]">
                <span>{{ \App\Models\SiteContent::get('hero_meta_1', 'QA & AUTOMATION ENGINEER') }}</span>
                <span class="hidden sm:inline-block w-px h-3 bg-[#e5dfd5]"></span>
                <span>{{ \App\Models\SiteContent::get('hero_meta_2', 'BASED IN KATHMANDU, NEPAL') }}</span>
            </div>
            <p class="text-stone-600 text-base sm:text-lg max-w-xl text-center leading-relaxed">
                {{ \App\Models\SiteContent::get('hero_intro', "I’m Sujal Sthapit, a Software QA & Automation Engineer. I test web applications end to end with Playwright and pytest, validate APIs and role-based permissions, and document defects with clear reproduction steps. My full-stack Laravel background helps me trace issues to their root cause and ship fixes that stay fixed.") }}
            </p>
            <div class="mt-8 flex flex-col sm:flex-row flex-wrap gap-4 justify-center">
                <a href="#projects" class="inline-flex items-center justify-center rounded-full bg-[#171717] px-7 py-3.5 text-[#faf8f5] text-base font-bold hover:bg-[#2c2a29] whitespace-nowrap transition-colors duration-300">
                    {{ \App\Models\SiteContent::get('hero_cta_primary', 'Explore Portfolio') }}
                </a>
                @if($cvAvailable)
                    <a href="{{ $cvUrl }}" download class="inline-flex items-center justify-center gap-2 rounded-full bg-[#9a6240] px-7 py-3.5 text-[#faf8f5] text-base font-bold hover:bg-[#b47b56] whitespace-nowrap transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                        </svg>
                        {{ __('Download CV') }}
                    </a>
                @else
                    <span aria-disabled="true" title="CV coming soon" class="inline-flex items-center justify-center gap-2 rounded-full border border-[#d6cfc4] bg-[#f2eee8] px-7 py-3.5 text-stone-400 text-base font-bold whitespace-nowrap cursor-not-allowed">
                        {{ __('Download CV') }}
                    </span>
                @endif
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
    @php
        $categoryLabels = \App\Models\PortfolioItem::CATEGORIES;
    @endphp
    <section id="projects" class="scroll-mt-24 py-24 sm:py-32 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto bg-[#f5f1ea] border-t border-[#e2dbd0]" x-data="{ showAll: false, selectedCategory: 'all' }">
        <div class="flex flex-col gap-4 md:flex-row md:justify-between md:items-end mb-10">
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

        <div class="mb-10 flex flex-wrap items-center gap-2" role="group" aria-label="Filter projects by category">
            @foreach(['all' => 'All', 'qa' => 'QA Automation', 'full-stack' => 'Full-Stack', 'data' => 'Python & Data'] as $filterKey => $filterLabel)
                <button type="button"
                        @click="selectedCategory = '{{ $filterKey }}'"
                        :aria-pressed="selectedCategory === '{{ $filterKey }}'"
                        :class="selectedCategory === '{{ $filterKey }}' ? 'bg-[#171717] text-[#faf8f5] border-[#171717]' : 'bg-white/80 text-stone-600 border-[#d6cfc4] hover:border-[#b47b56]/60 hover:text-[#9a6240]'"
                        class="rounded-full border px-4 py-2 text-xs font-semibold uppercase tracking-wider transition-colors">
                    {{ $filterLabel }}
                </button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Featured QA-Portfolio GitHub Repo -->
            <div x-show="selectedCategory === 'all' || selectedCategory === 'qa'" x-transition class="flex-1 min-w-0 min-h-[420px] group relative p-6 transition-all duration-200 overflow-hidden rounded-[2rem] border border-[#d8d0c3] bg-white shadow-sm hover:border-[#b47b56]/60 hover:shadow-md">
                <img src="{{ asset('images/portfolio.jpg') }}" alt="QA-Portfolio" class="w-full h-40 object-cover rounded-xl mb-4">
                <div class="mb-2 flex min-h-[1.75rem] flex-col gap-y-1.5 sm:flex-row sm:items-center sm:justify-between sm:gap-x-2">
                    <div class="flex items-center gap-x-1.5">
                        <span class="text-[10px] uppercase tracking-wider text-[#8c5838] font-semibold bg-[#f2eee8] px-2 py-1 rounded border border-[#e5dfd5]">Featured · GitHub</span>
                        <span class="text-[10px] uppercase tracking-wider text-[#8c5838] font-semibold bg-[#f2eee8] px-2 py-1 rounded border border-[#e5dfd5]">QA Automation</span>
                    </div>
                    <a href="https://github.com/suzal69/QA-Portfolio" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[#b47b56] hover:text-[#9a6240] transition-colors focus:outline-none rounded" aria-label="View QA-Portfolio on GitHub">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true" focusable="false"><title>GitHub</title><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C-4.42 7.92-5.3 6.6-5.3 6.6c-.926-.65.07-.672.07-.672 1.005.08 1.535 1.06 1.535 1.06 1.168 1.576 2.53 1.123 3.165 1.123 1.25-.397 2.12-1.01 2.12-1.01-1.02-.65-1.92-1.32-2.12-1.99-.07-.38-.29-1.04-.77-1.43-2.57-.36-5.28-1.28-5.28-5.71 0-1.26.45-2.29 1.19-3.1-.12-.3-.54-1.52.12-3.17 0 0 .96-.31 3.15 1.19a11.1 11.1 0 0 1 3 0c2.15-1.5 3.15-1.19 3.15-1.19.66 1.65.24 2.87.12 3.17.74.81 1.19 1.84 1.19 3.1 0 4.43-2.72 5.35-5.29 5.71.42.36.81 1.07.81 2.22 0 1.6-.01 2.9-.01 3.28 0 .315.22.695.83.575C20.565 21.79 24 17.29 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                        <span class="text-xs font-semibold uppercase tracking-wider whitespace-nowrap">GitHub</span>
                    </a>
                </div>
                <div class="flex flex-col">
                    <h3 class="text-2xl font-black text-stone-900 tracking-tight mb-3 group-hover:text-[#b47b56] transition-colors duration-300">
                        {{ \App\Models\SiteContent::get('qa_portfolio_title', 'QA-Portfolio') }}
                    </h3>
                    <p class="text-stone-600 text-sm leading-relaxed mb-4 line-clamp-3 group-hover:text-stone-700 transition-colors duration-300">
                        {{ \App\Models\SiteContent::get('qa_portfolio_desc', 'End-to-end QA automation portfolio with Playwright, pytest, API testing, and CI/CD pipelines on GitHub Actions.') }}
                    </p>
                    <div class="flex flex-wrap gap-2 mt-auto">
                        <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8c5838]">Playwright</span>
                        <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8c5838]">pytest</span>
                        <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8c5838]">GitHub Actions</span>
                    </div>
                    <a href="https://github.com/suzal69/QA-Portfolio" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-[0.18em] text-[#9a6240] hover:text-[#b47b56] transition-colors">
                        View Repository
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            <!-- Database Portfolio Items -->
            @php $idx = 1; @endphp
            @forelse($items as $item)
                @php $cardImageUrl = $item->imageUrl(); @endphp
                <div x-show="(selectedCategory === 'all' || selectedCategory === '{{ $item->category }}') && (showAll || {{ $idx }} < 6)" x-transition class="flex-1 min-w-0 min-h-[420px] group relative p-6 transition-all duration-200 overflow-hidden rounded-[2rem] border border-[#d8d0c3] bg-white shadow-sm hover:border-[#b47b56]/60 hover:shadow-md">
                    @if($cardImageUrl)
                        <img src="{{ $cardImageUrl }}" alt="{{ $item->title }}" class="w-full h-40 object-cover rounded-xl mb-4" loading="lazy">
                    @else
                        <div class="mb-4 flex h-40 items-center justify-center rounded-xl border border-dashed border-[#d8d0c3] bg-[#faf8f5] px-4 text-center text-[10px] font-bold uppercase tracking-[0.22em] text-stone-400">
                            Preview coming soon
                        </div>
                    @endif
                    <div class="mb-2 flex min-h-[1.75rem] flex-col gap-y-1.5 sm:flex-row sm:items-center sm:justify-between sm:gap-x-2">
                        <span class="text-[10px] uppercase tracking-wider text-[#8c5838] font-semibold bg-[#f2eee8] px-2 py-1 rounded border border-[#e5dfd5]">{{ $categoryLabels[$item->category] ?? 'Project' }}</span>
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
                    <div class="flex flex-col">
                        <h4 class="text-xl font-black text-stone-900 tracking-tight mb-3 group-hover:text-[#b47b56] transition-colors duration-300">{{ $item->title }}</h4>
                        <p class="text-stone-600 text-sm leading-relaxed mb-4 line-clamp-3 group-hover:text-stone-700 transition-colors duration-300">{{ Str::limit($item->description, 150) }}</p>
                        <div class="flex flex-wrap gap-2 mt-auto">
                            @foreach(array_slice(explode(',', $item->tech_stack), 0, 5) as $tech)
                                <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8c5838]">{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                        <a href="{{ route('portfolio.show', $item) }}" class="mt-4 inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-[0.18em] text-[#9a6240] hover:text-[#b47b56] transition-colors">
                            {{ $item->category === 'qa' ? 'View Case Study' : 'View Project' }}
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
                @php $idx++; @endphp
            @empty
                <div class="flex-1 min-w-0 min-h-[420px] flex items-center justify-center rounded-[2rem] border border-[#e5dfd5] bg-[#f2eee8]">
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

    <!-- Bug Report Showcase -->
    @if($bugs->isNotEmpty())
        @php
            $bugPayload = $bugs->map(fn ($bug) => collect($bug->toArray())->only([
                'id', 'bug_id', 'title', 'severity', 'priority', 'environment',
                'preconditions', 'steps', 'expected', 'actual', 'status', 'evidence_path',
            ]));
            $severityFilters = collect(['all' => 'All'])
                ->merge(collect(\App\Models\BugReport::SEVERITIES)->mapWithKeys(fn ($severity) => [$severity => ucfirst($severity)]))
                ->all();
        @endphp
        <section id="bugs" class="scroll-mt-24 py-24 sm:py-32 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-t border-[#e2dbd0]"
                 x-data="{ selectedSeverity: 'all', showAllBugs: false, active: null, bugs: {{ Js::from($bugPayload) }}, label(value) { return value ? value.replace('-', ' ') : ''; } }"
                 @keydown.escape.window="active = null">
            <div class="flex flex-col gap-4 md:flex-row md:justify-between md:items-end mb-10">
                <div>
                    <span class="text-sm font-semibold uppercase tracking-[0.32em] text-[#9a6240] mb-2 block">/ Bug Reports</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-stone-900">Bugs I've Found</h2>
                    <div class="mt-3 h-1 w-20 rounded-full bg-gradient-to-r from-[#b47b56] to-[#9a6240]"></div>
                </div>
                <p class="max-w-xl text-stone-600 text-sm leading-relaxed md:text-right">
                    Sanitized defects documented with severity, reproduction steps, and expected vs. actual results. Open a card to read the full report.
                </p>
            </div>

            <div class="mb-8 flex flex-wrap gap-2" role="group" aria-label="Filter bugs by severity">
                @foreach($severityFilters as $severityKey => $severityLabel)
                    <button type="button"
                            @click="selectedSeverity = '{{ $severityKey }}'"
                            :aria-pressed="selectedSeverity === '{{ $severityKey }}'"
                            :class="selectedSeverity === '{{ $severityKey }}' ? 'bg-[#171717] text-[#faf8f5] border-[#171717]' : 'bg-white/80 text-stone-600 border-[#d6cfc4] hover:border-[#b47b56]/60 hover:text-[#9a6240]'"
                            class="rounded-full border px-4 py-2 text-xs font-semibold uppercase tracking-wider transition-colors">
                        {{ $severityLabel }}
                    </button>
                @endforeach
            </div>

            <div id="bug-report-grid" class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                @foreach($bugs as $bug)
                    <button type="button"
                            x-show="selectedSeverity === 'all'
                                ? (showAllBugs || {{ $loop->index }} < 4)
                                : selectedSeverity === '{{ $bug->severity }}'"
                            @click="active = bugs.find(b => b.id === {{ $bug->id }}); $nextTick(() => $refs.bugClose?.focus())"
                            aria-haspopup="dialog"
                            class="group flex w-full flex-col rounded-[1.5rem] border border-[#d8d0c3] bg-white p-5 sm:p-6 text-left shadow-sm transition-all duration-200 hover:border-[#b47b56]/60 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#b47b56]/50">
                        <div class="flex w-full items-center justify-between gap-3">
                            <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#9a6240]">{{ $bug->bug_id }}</span>
                            <x-severity-badge :severity="$bug->severity" />
                        </div>
                        <h3 class="mt-3 text-base sm:text-lg font-bold text-stone-900 group-hover:text-[#b47b56] transition-colors">{{ $bug->title }}</h3>
                        <div class="mt-auto flex w-full items-center justify-between gap-3 pt-5 text-[10px] font-semibold uppercase tracking-wider text-stone-500">
                            <span>{{ $bug->statusLabel() }}</span>
                            <span class="inline-flex items-center gap-1 text-[#9a6240] group-hover:text-[#b47b56]">View report <span aria-hidden="true">→</span></span>
                        </div>
                    </button>
                @endforeach
            </div>

            @if($bugs->count() > 4)
                <div class="mt-8 flex justify-center" x-show="selectedSeverity === 'all'">
                    <button type="button"
                            x-on:click="showAllBugs = !showAllBugs"
                            x-text="showAllBugs ? 'Show Less Bugs' : 'Show More Bugs'"
                            :aria-expanded="showAllBugs ? 'true' : 'false'"
                            aria-controls="bug-report-grid"
                            class="inline-flex items-center justify-center rounded-full bg-[#171717] px-7 py-3.5 text-[#faf8f5] text-base font-bold hover:bg-[#2c2a29] whitespace-nowrap transition-colors duration-300">
                    </button>
                </div>
            @endif

            <!-- Bug detail modal -->
            <div x-show="active" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-[60] flex items-end sm:items-center justify-center p-0 sm:p-6"
                 role="dialog" aria-modal="true" aria-labelledby="bug-modal-title">
                <div class="absolute inset-0 bg-stone-900/50 backdrop-blur-sm" @click="active = null" aria-hidden="true"></div>
                <div class="relative w-full sm:max-w-2xl max-h-[92vh] overflow-y-auto rounded-t-[1.5rem] sm:rounded-[1.5rem] border border-[#d8d0c3] bg-[#faf8f5] shadow-xl">
                    <template x-if="active">
                        <div>
                            <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-[#e5dfd5] bg-[#faf8f5]/95 px-5 py-4 backdrop-blur-md sm:px-6">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-bold uppercase tracking-wider text-[#9a6240]" x-text="active.bug_id"></span>
                                    <span class="inline-flex items-center rounded-full border border-[#9a6240] bg-[#9a6240] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#faf8f5]" x-text="active.severity"></span>
                                    <span class="text-[10px] font-semibold uppercase tracking-wider text-stone-500" x-text="label(active.status)"></span>
                                </div>
                                <button type="button" x-ref="bugClose" @click="active = null" aria-label="Close bug report"
                                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-stone-500 hover:bg-[#f2eee8] hover:text-[#9a6240] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#b47b56]/50 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                        <path d="M6 6l12 12M18 6L6 18"/>
                                    </svg>
                                </button>
                            </div>

                            <div class="space-y-5 px-5 py-5 text-sm text-stone-600 sm:px-6 sm:py-6">
                                <h3 id="bug-modal-title" class="text-xl sm:text-2xl font-extrabold tracking-tight text-stone-900" x-text="active.title"></h3>

                                <dl class="grid grid-cols-2 sm:grid-cols-3 gap-3 rounded-xl border border-[#e5dfd5] bg-white p-4 text-xs">
                                    <div>
                                        <dt class="uppercase tracking-wider text-stone-400">Priority</dt>
                                        <dd class="mt-0.5 font-semibold text-stone-700" x-text="active.priority"></dd>
                                    </div>
                                    <div>
                                        <dt class="uppercase tracking-wider text-stone-400">Status</dt>
                                        <dd class="mt-0.5 font-semibold text-stone-700" x-text="label(active.status)"></dd>
                                    </div>
                                    <div class="col-span-2 sm:col-span-1">
                                        <dt class="uppercase tracking-wider text-stone-400">Environment</dt>
                                        <dd class="mt-0.5 font-semibold text-stone-700" x-text="active.environment || 'Not specified'"></dd>
                                    </div>
                                </dl>

                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-[#9a6240]">Preconditions</h4>
                                    <p class="mt-1.5 whitespace-pre-line" x-text="active.preconditions || 'None'"></p>
                                </div>

                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-[#9a6240]">Steps to Reproduce</h4>
                                    <p class="mt-1.5 whitespace-pre-line" x-text="active.steps"></p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="rounded-xl border border-[#e5dfd5] bg-white p-4">
                                        <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-[#9a6240]">Expected Result</h4>
                                        <p class="mt-1.5 whitespace-pre-line" x-text="active.expected"></p>
                                    </div>
                                    <div class="rounded-xl border border-[#b47b56]/30 bg-[#b47b56]/5 p-4">
                                        <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-[#9a6240]">Actual Result</h4>
                                        <p class="mt-1.5 whitespace-pre-line" x-text="active.actual"></p>
                                    </div>
                                </div>

                                <div x-show="active.evidence_path">
                                    <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-[#9a6240]">Evidence</h4>
                                    <a :href="active.evidence_path && active.evidence_path.startsWith('http') ? active.evidence_path : '/storage/' + active.evidence_path"
                                       target="_blank" rel="noopener noreferrer"
                                       class="mt-1.5 inline-flex items-center gap-1 text-[#9a6240] hover:text-[#b47b56] underline">View evidence ↗</a>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>
    @endif

    <!-- About Me Section -->
    <section id="about" class="scroll-mt-24 py-24 sm:py-32 bg-[#ebe5da] border-t border-[#ddd4c5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div>
                        <span class="text-sm font-semibold uppercase tracking-[0.32em] text-[#9a6240]">/ About Me</span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-stone-900">
                            {{ \App\Models\SiteContent::get('about_heading', 'Quality-first engineering, backed by full-stack depth.') }}
                        </h2>
                    </div>
                    <p class="text-stone-600 text-base sm:text-lg leading-relaxed max-w-xl">
                        {{ \App\Models\SiteContent::get('about_bio', 'I’m a Software QA & Automation Engineer with a background in Information Management (BIM). I focus on software quality: writing Playwright and pytest automation, validating APIs and role-based permissions, and documenting defects with clear reproduction steps. Because I also build with Laravel, PHP, and PostgreSQL, I can trace an issue from the interface down to the database and verify the fix properly.') }}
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

    <!-- Experience, Education & Teaching Timeline -->
    @if($timeline->isNotEmpty())
        <section id="experience" class="scroll-mt-24 py-24 sm:py-32 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-t border-[#e2dbd0]">
            <div class="flex flex-col gap-4 md:flex-row md:justify-between md:items-end mb-12">
                <div>
                    <span class="text-sm font-semibold uppercase tracking-[0.32em] text-[#9a6240] mb-2 block">/ Experience</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-stone-900">Experience, Education &amp; Teaching</h2>
                    <div class="mt-3 h-1 w-20 rounded-full bg-gradient-to-r from-[#b47b56] to-[#9a6240]"></div>
                </div>
                <p class="max-w-xl text-stone-600 text-sm leading-relaxed md:text-right">
                    The roles, study, and teaching that shape how I approach software quality.
                </p>
            </div>

            <ol class="relative ml-2 sm:ml-3 space-y-5 sm:space-y-6 border-l border-[#d8d0c3] pl-6 sm:pl-10">
                @foreach($timeline as $entry)
                    <li class="relative">
                        <span class="absolute -left-[1.875rem] top-7 h-3 w-3 rounded-full border-2 border-[#faf8f5] bg-[#b47b56] sm:-left-[2.875rem]" aria-hidden="true"></span>
                        <div class="rounded-[1.5rem] border border-[#d8d0c3] bg-white p-5 sm:p-6 shadow-sm transition-all duration-200 hover:border-[#b47b56]/60 hover:shadow-md">
                            <div class="flex flex-wrap items-center gap-2 text-[10px] font-bold uppercase tracking-wider">
                                <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-2.5 py-0.5 text-[#8c5838]">{{ \App\Models\TimelineEntry::KINDS[$entry->kind] ?? ucfirst($entry->kind) }}</span>
                                @if($entry->period)
                                    <span class="text-stone-500">{{ $entry->period }}</span>
                                @endif
                            </div>
                            <h3 class="mt-2 text-lg sm:text-xl font-bold text-stone-900">{{ $entry->title }}</h3>
                            @if($entry->organization || $entry->location)
                                <p class="mt-0.5 text-sm font-medium text-[#9a6240]">
                                    {{ $entry->organization }}@if($entry->organization && $entry->location) · @endif{{ $entry->location }}
                                </p>
                            @endif
                            @if($entry->description)
                                <p class="mt-2 text-sm text-stone-600 leading-relaxed">{{ $entry->description }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>
    @endif

    <!-- What I Do & How I Test -->
    <section id="capabilities" class="scroll-mt-24 py-24 sm:py-32 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto bg-[#f5f1ea] border-t border-[#e2dbd0]">
        <div class="mb-12 flex flex-col gap-4 md:flex-row md:justify-between md:items-end">
            <div>
                <span class="text-sm font-semibold uppercase tracking-[0.32em] text-[#9a6240] mb-2 block">/ Capabilities</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-stone-900">QA &amp; Test Automation First, Full-Stack Depth Behind It</h2>
                <div class="mt-3 h-1 w-20 rounded-full bg-gradient-to-r from-[#b47b56] to-[#9a6240]"></div>
            </div>
            <p class="max-w-xl text-stone-600 text-sm leading-relaxed md:text-right">
                I lead with testing and automation. Laravel development is the supporting depth that helps me isolate root causes and verify fixes.
            </p>
        </div>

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
                        <span class="mb-2 inline-flex items-center rounded-full border border-[#e5dfd5] bg-white px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-stone-400">Supporting depth</span>
                        <h4 class="text-xl font-bold text-stone-900 mb-2">{{ \App\Models\SiteContent::get('cap_03_title', 'Full-Stack Laravel Development') }}</h4>
                        <p class="text-stone-600 text-sm">{{ \App\Models\SiteContent::get('cap_03_desc', 'I build and maintain the Laravel applications I test: Eloquent models, relational schemas, and API endpoints. This development background helps me isolate root causes and verify fixes end to end.') }}</p>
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
                        <span class="text-xs text-stone-400">Supporting depth</span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Closing CTA & Footer -->
    <section id="contact" class="scroll-mt-24 py-16 border-t border-[#e2dbd0] bg-[#ebe5da]"
             x-data="{ contactOpen: {{ ($errors->hasAny(['name', 'email', 'subject', 'message']) || session('contact_sent')) ? 'true' : 'false' }} }"
             @keydown.escape.window="contactOpen = false">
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
            <button type="button"
                    @click="contactOpen = true; $nextTick(() => $refs.contactFirst?.focus())"
                    class="inline-flex items-center justify-center rounded-full border border-[#d6cfc4] bg-white/80 px-8 py-4 text-[#171717] text-base font-bold whitespace-nowrap hover:bg-[#f2eee8] hover:border-[#b47b56]/50 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">
                {{ \App\Models\SiteContent::get('cta_primary', 'CONTACT ME') }}
            </button>
            <p class="mt-4 text-sm text-stone-500">
                Or email <a href="mailto:sthapitsuzal@gmail.com" class="text-[#9a6240] hover:text-[#b47b56] underline">sthapitsuzal@gmail.com</a>
            </p>
        </div>

        <!-- Contact modal -->
        <div x-show="contactOpen" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[60] flex items-end sm:items-center justify-center p-0 sm:p-6"
             role="dialog" aria-modal="true" aria-labelledby="contact-modal-title">
            <div class="absolute inset-0 bg-stone-900/50 backdrop-blur-sm" @click="contactOpen = false" aria-hidden="true"></div>
            <div class="relative w-full sm:max-w-xl max-h-[92vh] overflow-y-auto rounded-t-[1.5rem] sm:rounded-[1.5rem] border border-[#d8d0c3] bg-[#faf8f5] shadow-xl">
                <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-[#e5dfd5] bg-[#faf8f5]/95 px-5 py-4 backdrop-blur-md sm:px-6">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#9a6240]">/ Contact</p>
                        <h3 id="contact-modal-title" class="mt-1 text-lg sm:text-xl font-extrabold tracking-tight text-stone-900">Let's build better software</h3>
                    </div>
                    <button type="button" x-ref="contactClose" @click="contactOpen = false" aria-label="Close contact form"
                            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-stone-500 hover:bg-[#f2eee8] hover:text-[#9a6240] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#b47b56]/50 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18"/>
                        </svg>
                    </button>
                </div>

                @if(session('contact_sent'))
                    <div class="px-5 py-10 text-center sm:px-6" role="status">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#b47b56]/15 text-[#9a6240]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>
                        </span>
                        <h4 class="mt-4 text-xl font-bold text-stone-900">Thanks for reaching out</h4>
                        <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-stone-600">Your message is in my inbox. I'll get back to you as soon as I can.</p>
                        <button type="button" @click="contactOpen = false" class="mt-6 inline-flex items-center justify-center rounded-full bg-[#171717] px-6 py-3 text-sm font-bold text-[#faf8f5] hover:bg-[#2c2a29] transition-colors focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">
                            Close
                        </button>
                    </div>
                @else
                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-4 px-5 py-5 sm:px-6 sm:py-6">
                        @csrf
                        <div class="absolute -left-[9999px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="contact_name" :value="__('Name')" />
                                <x-text-input id="contact_name" x-ref="contactFirst" name="name" type="text" :value="old('name')" required autocomplete="name" placeholder="Your name" />
                                <x-input-error :messages="$errors->get('name')" class="mt-1" />
                            </div>
                            <div>
                                <x-input-label for="contact_email" :value="__('Email')" />
                                <x-text-input id="contact_email" name="email" type="email" :value="old('email')" required autocomplete="email" placeholder="you@example.com" />
                                <x-input-error :messages="$errors->get('email')" class="mt-1" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="contact_subject" :value="__('Subject')" />
                            <x-text-input id="contact_subject" name="subject" type="text" :value="old('subject')" required placeholder="QA role, project, or collaboration" />
                            <x-input-error :messages="$errors->get('subject')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="contact_message" :value="__('Message')" />
                            <textarea id="contact_message" name="message" rows="5" required placeholder="Tell me a little about what you have in mind..." class="block w-full border border-[#d8d0c3] bg-white text-stone-900 rounded-md shadow-sm placeholder-stone-400 focus:border-[#b47b56] focus:ring-[#b47b56] focus:outline-none transition-colors duration-200">{{ old('message') }}</textarea>
                            <x-input-error :messages="$errors->get('message')" class="mt-1" />
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <p class="text-xs text-stone-500">Usually replies within a day or two.</p>
                            <x-primary-button>Send Message</x-primary-button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <footer class="border-t border-[#d4cbbd] py-8 px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-6 text-sm text-stone-600 bg-[#e3ddd2]">
            <p class="max-w-full text-center sm:text-left">{{ \App\Models\SiteContent::get('footer_text', '© ' . date('Y') . ' Sujal Sthapit. Crafted with Laravel & Tailwind CSS.') }}</p>
            <div class="flex flex-row flex-wrap justify-center items-center gap-x-6 gap-y-2 sm:whitespace-nowrap">
                <a href="https://github.com/suzal69" target="_blank" rel="noopener noreferrer" class="border-b border-[#b47b56]/40 hover:border-b-[#b47b56] hover:text-stone-900 transition-all text-stone-600 focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50 rounded">GitHub</a>
                <a href="https://www.linkedin.com/in/suzal-sthapit" target="_blank" rel="noopener noreferrer" class="border-b border-[#b47b56]/40 hover:border-b-[#b47b56] hover:text-stone-900 transition-all text-stone-600 focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50 rounded">LinkedIn</a>
                <a href="mailto:sthapitsuzal@gmail.com" class="border-b border-[#b47b56]/40 hover:border-b-[#b47b56] hover:text-stone-900 transition-all text-stone-600 focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50 rounded">Email</a>
                @if($cvAvailable)
                    <a href="{{ $cvUrl }}" download class="border-b border-[#b47b56]/40 hover:border-b-[#b47b56] hover:text-stone-900 transition-all text-stone-600 focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50 rounded">Download CV</a>
                @else
                    <span class="text-stone-400" title="CV coming soon">Download CV</span>
                @endif
            </div>
        </footer>
    </section>

</body>
</html>
