<!DOCTYPE html>
<html lang="en" class="scroll-smooth overflow-x-clip">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.meta', [
        'metaTitle' => $portfolioItem->title.' | '.\App\Models\SiteContent::get('brand_name', 'Sujal Sthapit'),
        'metaDescription' => Str::limit(trim(strip_tags($portfolioItem->description)), 160),
        'metaImage' => $portfolioItem->imageUrl(),
    ])
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.analytics')
</head>
<body class="bg-[#faf8f5] text-stone-900 font-sans antialiased overflow-x-clip selection:bg-[#b47b56] selection:text-[#171717]">

    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#d8d0c3] shadow-sm">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex justify-between items-center gap-4">
            <a href="{{ route('home') }}" class="font-bold text-base sm:text-lg tracking-wide text-stone-900 shrink-0">
                {{ \App\Models\SiteContent::get('brand_name', 'Sujal Sthapit') }}
            </a>
            <a href="{{ route('home') }}#projects" class="inline-flex items-center gap-1.5 whitespace-nowrap text-sm font-medium text-stone-600 hover:text-[#9a6240] transition-colors">
                <span aria-hidden="true">←</span> Back to Portfolio
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        @php
            $categoryLabel = \App\Models\PortfolioItem::CATEGORIES[$portfolioItem->category] ?? 'Project';
            $imageUrl = $portfolioItem->imageUrl();
            $linkedBugs = $portfolioItem->bugs->where('is_public', true);
            $hasBreakdown = $portfolioItem->testing_types
                || $portfolioItem->testing_scope
                || !empty($portfolioItem->coverage_matrix)
                || $linkedBugs->isNotEmpty()
                || $portfolioItem->outcome;
        @endphp

        <!-- Header & preview card -->
        <article class="overflow-hidden rounded-[2rem] border border-[#d8d0c3] bg-white shadow-sm">
            <div class="p-5 sm:p-8">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.22em] text-[#8c5838]">{{ $categoryLabel }}</span>
                    @if($portfolioItem->testing_types)
                        <span class="rounded-full border border-[#b47b56]/30 bg-[#b47b56]/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.22em] text-[#8c5838]">QA Tested</span>
                    @endif
                </div>

                <h1 class="mt-4 text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight text-stone-900 leading-tight break-words">
                    {{ $portfolioItem->title }}
                </h1>

                @if($portfolioItem->tech_stack)
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach(explode(',', $portfolioItem->tech_stack) as $tech)
                            <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8c5838]">{{ trim($tech) }}</span>
                        @endforeach
                    </div>
                @endif

                @if($portfolioItem->live_url || $portfolioItem->github_url)
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        @if($portfolioItem->live_url)
                            <a href="{{ $portfolioItem->live_url }}" target="_blank" rel="noopener noreferrer"
                               data-track="project_outbound_click" data-project="{{ $portfolioItem->title }}" data-link-type="live_demo"
                               class="inline-flex items-center gap-2 rounded-full bg-[#171717] px-5 py-2.5 text-sm font-bold text-[#faf8f5] hover:bg-[#2c2a29] transition-colors duration-300"
                               aria-label="View {{ $portfolioItem->title }} live site">
                                Live Site <span aria-hidden="true">↗</span>
                            </a>
                        @endif
                        @if($portfolioItem->github_url)
                            <a href="{{ $portfolioItem->github_url }}" target="_blank" rel="noopener noreferrer"
                               data-track="project_outbound_click" data-project="{{ $portfolioItem->title }}" data-link-type="github"
                               class="inline-flex items-center gap-2 rounded-full border border-[#d6cfc4] bg-white px-5 py-2.5 text-sm font-bold text-[#171717] hover:bg-[#f2eee8] hover:border-[#b47b56]/50 transition-colors duration-300"
                               aria-label="View {{ $portfolioItem->title }} on GitHub">
                                GitHub <span aria-hidden="true">↗</span>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Preview image / styled fallback -->
            <div class="px-5 pb-5 sm:px-8 sm:pb-8">
                @if($imageUrl)
                    <div class="overflow-hidden rounded-2xl border border-[#e5dfd5] bg-[#faf8f5] shadow-sm">
                        <img src="{{ $imageUrl }}" alt="{{ $portfolioItem->title }} preview"
                             class="w-full h-64 sm:h-80 md:h-96 object-cover" loading="lazy">
                    </div>
                @else
                    <div class="flex h-64 sm:h-80 md:h-96 flex-col items-center justify-center rounded-2xl border border-dashed border-[#d8d0c3] bg-[#faf8f5] px-6 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-[#f2eee8] text-[#9a6240]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <circle cx="9" cy="9" r="2"/>
                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                            </svg>
                        </span>
                        <p class="mt-4 text-sm font-semibold text-stone-600">Preview coming soon</p>
                    </div>
                @endif
            </div>
        </article>

        <!-- Summary & testing/engineering breakdown card -->
        <article class="mt-6 rounded-[2rem] border border-[#d8d0c3] bg-white p-5 sm:p-8 shadow-sm">
            <h2 class="text-xs font-bold uppercase tracking-[0.22em] text-[#9a6240]">Overview</h2>
            <p class="mt-3 text-stone-600 text-base sm:text-lg leading-relaxed whitespace-pre-line break-words">{{ $portfolioItem->description }}</p>

            @if($hasBreakdown)
                <div class="mt-8 space-y-5 border-t border-[#e5dfd5] pt-8">

                    @if($portfolioItem->testing_types)
                        <section class="rounded-2xl border border-[#e5dfd5] bg-[#faf8f5] p-4 sm:p-5">
                            <h3 class="text-xs font-bold uppercase tracking-[0.22em] text-[#9a6240]">Testing Types</h3>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach(explode(',', $portfolioItem->testing_types) as $type)
                                    <span class="rounded-full border border-[#e5dfd5] bg-white px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8c5838]">{{ trim($type) }}</span>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    @if($portfolioItem->testing_scope)
                        <section class="rounded-2xl border border-[#e5dfd5] bg-[#faf8f5] p-4 sm:p-5">
                            <h3 class="text-xs font-bold uppercase tracking-[0.22em] text-[#9a6240]">Testing Scope</h3>
                            <p class="mt-3 text-sm sm:text-base text-stone-600 leading-relaxed whitespace-pre-line break-words">{{ $portfolioItem->testing_scope }}</p>
                        </section>
                    @endif

                    @if(!empty($portfolioItem->coverage_matrix))
                        <section class="rounded-2xl border border-[#e5dfd5] bg-[#faf8f5] p-4 sm:p-5">
                            <h3 class="text-xs font-bold uppercase tracking-[0.22em] text-[#9a6240]">Test Coverage Matrix</h3>
                            <div class="mt-3 overflow-hidden rounded-xl border border-[#e5dfd5] bg-white">
                                @foreach($portfolioItem->coverage_matrix as $row)
                                    @php
                                        $row = is_array($row) ? $row : [];
                                        $status = strtolower($row['status'] ?? '');
                                        $statusClass = $status === 'failed'
                                            ? 'bg-[#9a6240] text-[#faf8f5] border-[#9a6240]'
                                            : ($status === 'partial'
                                                ? 'bg-[#f2eee8] text-stone-600 border-[#e5dfd5]'
                                                : 'bg-[#b47b56]/15 text-[#8c5838] border-[#b47b56]/40');
                                    @endphp
                                    <div class="flex flex-col gap-2 px-4 py-3.5 sm:flex-row sm:items-start sm:gap-4 {{ !$loop->last ? 'border-b border-[#e5dfd5]' : '' }}">
                                        <span class="w-full sm:w-36 sm:shrink-0 text-xs font-bold uppercase tracking-wider text-stone-900">{{ $row['area'] ?? 'Area' }}</span>
                                        @if(!empty($row['status']))
                                            <span class="inline-flex w-fit items-center rounded-full border px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $statusClass }}">
                                                {{ $row['status'] }}
                                            </span>
                                        @endif
                                        @if(!empty($row['notes']))
                                            <span class="text-sm text-stone-600 leading-relaxed">{{ $row['notes'] }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    @if($linkedBugs->isNotEmpty())
                        <section class="rounded-2xl border border-[#e5dfd5] bg-[#faf8f5] p-4 sm:p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="text-xs font-bold uppercase tracking-[0.22em] text-[#9a6240]">Linked Bug Reports</h3>
                                <span class="rounded-full border border-[#e5dfd5] bg-white px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-stone-500">{{ $linkedBugs->count() }} found</span>
                            </div>

                            <div class="mt-3 space-y-3">
                                @foreach($linkedBugs as $bug)
                                    <details class="group rounded-xl border border-[#e5dfd5] bg-white">
                                        <summary class="flex cursor-pointer list-none items-start justify-between gap-3 px-4 py-3.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#b47b56]/50 [&::-webkit-details-marker]:hidden">
                                            <span class="flex min-w-0 flex-wrap items-center gap-2">
                                                <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#9a6240]">{{ $bug->bug_id }}</span>
                                                <x-severity-badge :severity="$bug->severity" />
                                                <span class="min-w-0 text-sm font-medium text-stone-700">{{ $bug->title }}</span>
                                            </span>
                                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-stone-400 transition-transform duration-200 group-open:rotate-180" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="m6 9 6 6 6-6"/>
                                            </svg>
                                        </summary>

                                        <div class="space-y-4 border-t border-[#e5dfd5] px-4 py-4 text-sm text-stone-600">
                                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[10px] font-semibold uppercase tracking-wider text-stone-500">
                                                <span>{{ $bug->statusLabel() }}</span>
                                                <span aria-hidden="true">·</span>
                                                <span>Priority: {{ ucfirst($bug->priority) }}</span>
                                                @if($bug->environment)
                                                    <span aria-hidden="true">·</span>
                                                    <span>{{ $bug->environment }}</span>
                                                @endif
                                            </div>

                                            @if($bug->preconditions)
                                                <div>
                                                    <h4 class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#9a6240]">Preconditions</h4>
                                                    <p class="mt-1 leading-relaxed whitespace-pre-line">{{ $bug->preconditions }}</p>
                                                </div>
                                            @endif

                                            <div>
                                                <h4 class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#9a6240]">Steps to Reproduce</h4>
                                                <p class="mt-1 leading-relaxed whitespace-pre-line">{{ $bug->steps }}</p>
                                            </div>

                                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                                <div class="rounded-xl border border-[#e5dfd5] bg-[#faf8f5] p-3">
                                                    <h4 class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#9a6240]">Expected Result</h4>
                                                    <p class="mt-1 leading-relaxed whitespace-pre-line">{{ $bug->expected }}</p>
                                                </div>
                                                <div class="rounded-xl border border-[#b47b56]/30 bg-[#b47b56]/5 p-3">
                                                    <h4 class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#9a6240]">Actual Result</h4>
                                                    <p class="mt-1 leading-relaxed whitespace-pre-line">{{ $bug->actual }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </details>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    @if($portfolioItem->outcome)
                        <section class="rounded-2xl border border-[#d8d0c3] border-l-4 border-l-[#b47b56] bg-[#f5f1ea] p-4 sm:p-5">
                            <h3 class="text-xs font-bold uppercase tracking-[0.22em] text-[#9a6240]">Outcome &amp; Key Highlights</h3>
                            <p class="mt-3 text-sm sm:text-base text-stone-700 leading-relaxed whitespace-pre-line break-words">{{ $portfolioItem->outcome }}</p>
                        </section>
                    @endif

                </div>
            @endif
        </article>
    </main>

    <footer class="border-t border-[#d4cbbd] bg-[#e3ddd2] py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-stone-600">
            <p class="text-center sm:text-left">© {{ date('Y') }} Sujal Sthapit. Crafted with Laravel &amp; Tailwind CSS.</p>
            <div class="flex flex-wrap justify-center gap-x-6 gap-y-2">
                @foreach($socialLinks as $link)
                    <a href="{{ $link->url }}" @if(!Str::startsWith($link->url, 'mailto:')) target="_blank" rel="noopener noreferrer" @endif class="hover:text-stone-900 transition-colors">{{ $link->label }}</a>
                @endforeach
            </div>
        </div>
    </footer>

</body>
</html>
