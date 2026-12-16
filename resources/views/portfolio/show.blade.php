<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $portfolioItem->title }} | Sujal Sthapit</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#faf8f5] text-stone-900 font-sans antialiased selection:bg-[#b47b56] selection:text-[#171717]">

    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#d8d0c3] shadow-sm">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex justify-between items-center">
            <a href="{{ route('home') }}" class="font-bold text-base sm:text-lg tracking-wide text-stone-900">
                Sujal
            </a>
            <a href="{{ route('home') }}#projects" class="text-sm font-medium text-stone-600 hover:text-[#9a6240] transition-colors">
                ← Back to Portfolio
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        @php
            $categoryLabel = ['qa' => 'QA Case Study', 'full-stack' => 'Full-Stack Project', 'data' => 'Python & Data Project'][$portfolioItem->category] ?? 'Project';
        @endphp
        <span class="text-sm font-semibold uppercase tracking-[0.32em] text-[#9a6240]">/ {{ $categoryLabel }}</span>

        <h1 class="mt-4 text-3xl sm:text-5xl font-extrabold tracking-tight text-stone-900 leading-tight">
            {{ $portfolioItem->title }}
        </h1>

        @if($portfolioItem->tech_stack)
            <div class="mt-6 flex flex-wrap gap-2">
                @foreach(explode(',', $portfolioItem->tech_stack) as $tech)
                    <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8c5838]">{{ trim($tech) }}</span>
                @endforeach
            </div>
        @endif

        @if($portfolioItem->live_url || $portfolioItem->github_url)
            <div class="mt-8 flex flex-wrap items-center gap-4">
                @if($portfolioItem->live_url)
                    <a href="{{ $portfolioItem->live_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-full bg-[#171717] px-5 py-2.5 text-sm font-bold text-[#faf8f5] hover:bg-[#2c2a29] transition-colors duration-300"
                       aria-label="View {{ $portfolioItem->title }} live site">
                        Live Site ↗
                    </a>
                @endif
                @if($portfolioItem->github_url)
                    <a href="{{ $portfolioItem->github_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-full border border-[#d6cfc4] bg-white px-5 py-2.5 text-sm font-bold text-[#171717] hover:bg-[#f2eee8] hover:border-[#b47b56]/50 transition-colors duration-300"
                       aria-label="View {{ $portfolioItem->title }} on GitHub">
                        GitHub ↗
                    </a>
                @endif
            </div>
        @endif

        @if($portfolioItem->image_path)
            @php
                $imageUrl = Str::startsWith($portfolioItem->image_path, 'http')
                    ? $portfolioItem->image_path
                    : asset('storage/' . $portfolioItem->image_path);
            @endphp
            <div class="mt-10 rounded-[2rem] overflow-hidden border border-[#d8d0c3] bg-white shadow-sm">
                <img src="{{ $imageUrl }}" alt="{{ $portfolioItem->title }}" class="w-full max-h-[480px] object-cover">
            </div>
        @endif

        <div class="mt-10">
            <h2 class="text-xs font-bold uppercase tracking-[0.22em] text-[#9a6240]">Overview</h2>
            <p class="mt-3 text-stone-600 text-base sm:text-lg leading-relaxed whitespace-pre-line">{{ $portfolioItem->description }}</p>
        </div>

        @php
            $linkedBugs = $portfolioItem->bugs->where('is_public', true);
            $hasCaseStudy = $portfolioItem->testing_types
                || $portfolioItem->testing_scope
                || !empty($portfolioItem->coverage_matrix)
                || $portfolioItem->outcome
                || $linkedBugs->isNotEmpty();
        @endphp

        @if($hasCaseStudy)
            <div class="mt-12 border-t border-[#e2dbd0] pt-10" aria-label="QA case study details">

                @if($portfolioItem->testing_types || $portfolioItem->testing_scope)
                    <section>
                        <h2 class="text-xs font-bold uppercase tracking-[0.22em] text-[#9a6240]">Testing Scope &amp; Types</h2>
                        @if($portfolioItem->testing_types)
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach(explode(',', $portfolioItem->testing_types) as $type)
                                    <span class="rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8c5838]">{{ trim($type) }}</span>
                                @endforeach
                            </div>
                        @endif
                        @if($portfolioItem->testing_scope)
                            <p class="mt-4 text-sm sm:text-base text-stone-600 leading-relaxed whitespace-pre-line">{{ $portfolioItem->testing_scope }}</p>
                        @endif
                    </section>
                @endif

                @if(!empty($portfolioItem->coverage_matrix))
                    <section class="mt-10">
                        <h2 class="text-xs font-bold uppercase tracking-[0.22em] text-[#9a6240]">Test Coverage Matrix</h2>
                        <div class="mt-4 overflow-hidden rounded-2xl border border-[#d8d0c3] bg-white">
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
                                <div class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-start sm:gap-4 {{ !$loop->last ? 'border-b border-[#e5dfd5]' : '' }}">
                                    <span class="w-full sm:w-40 sm:shrink-0 text-xs font-bold uppercase tracking-wider text-stone-900">{{ $row['area'] ?? 'Area' }}</span>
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
                    <section class="mt-10">
                        <h2 class="text-xs font-bold uppercase tracking-[0.22em] text-[#9a6240]">Linked Bugs Found</h2>
                        <div class="mt-4 space-y-3">
                            @foreach($linkedBugs as $bug)
                                <article class="rounded-2xl border border-[#d8d0c3] bg-white p-5 shadow-sm">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-xs font-bold uppercase tracking-wider text-[#9a6240]">{{ $bug->bug_id }}</span>
                                        <x-severity-badge :severity="$bug->severity" />
                                        <span class="text-[10px] font-semibold uppercase tracking-wider text-stone-500">{{ ucfirst(str_replace('-', ' ', $bug->status)) }}</span>
                                    </div>
                                    <h3 class="mt-2 text-base font-semibold text-stone-900">{{ $bug->title }}</h3>
                                    <dl class="mt-3 space-y-2 text-sm text-stone-600">
                                        <div><dt class="inline font-semibold text-stone-700">Expected:</dt> <dd class="inline">{{ $bug->expected }}</dd></div>
                                        <div><dt class="inline font-semibold text-stone-700">Actual:</dt> <dd class="inline">{{ $bug->actual }}</dd></div>
                                    </dl>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if($portfolioItem->outcome)
                    <section class="mt-10">
                        <h2 class="text-xs font-bold uppercase tracking-[0.22em] text-[#9a6240]">Final Outcome</h2>
                        <div class="mt-4 rounded-2xl border border-[#d8d0c3] border-l-4 border-l-[#b47b56] bg-[#f5f1ea] p-5 sm:p-6">
                            <p class="text-sm sm:text-base text-stone-700 leading-relaxed whitespace-pre-line">{{ $portfolioItem->outcome }}</p>
                        </div>
                    </section>
                @endif
            </div>
        @endif
    </main>

    <footer class="border-t border-[#d4cbbd] bg-[#e3ddd2] py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-stone-600">
            <p>© {{ date('Y') }} Sujal Sthapit. Crafted with Laravel & Tailwind CSS.</p>
            <div class="flex gap-6">
                <a href="https://github.com/suzal69" target="_blank" rel="noopener noreferrer" class="hover:text-stone-900 transition-colors">GitHub</a>
                <a href="https://www.linkedin.com/in/suzal-sthapit" target="_blank" rel="noopener noreferrer" class="hover:text-stone-900 transition-colors">LinkedIn</a>
                <a href="mailto:sthapitsuzal@gmail.com" class="hover:text-stone-900 transition-colors">Email</a>
            </div>
        </div>
    </footer>

</body>
</html>
