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
        <span class="text-sm font-semibold uppercase tracking-[0.32em] text-[#9a6240]">/ Project</span>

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

        <div class="mt-10 prose prose-stone max-w-none">
            <p class="text-stone-600 text-base sm:text-lg leading-relaxed whitespace-pre-line">{{ $portfolioItem->description }}</p>
        </div>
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
