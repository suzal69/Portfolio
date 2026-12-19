<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-stone-900 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 bg-stone-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#171717] focus:outline-none focus:ring-2 focus:ring-[#b47b56]">
                View Site
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Content counters -->
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
                @foreach($content as $card)
                    <a href="{{ route($card['route']) }}" class="group block rounded-2xl border border-[#d8d0c3] bg-white p-4 shadow-sm transition-all duration-200 hover:border-[#b47b56]/60 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#b47b56]">
                        <span class="text-2xl font-black text-stone-900 group-hover:text-[#b47b56] transition-colors">{{ $card['value'] }}</span>
                        <p class="mt-1 text-[10px] font-bold uppercase tracking-wider text-stone-500">{{ $card['label'] }}</p>
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <!-- Site visits -->
                <div class="xl:col-span-2 bg-white shadow-sm rounded-lg border border-[#d8d0c3] p-4 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-base font-semibold text-stone-900">Site Visits</h3>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Server-side counter · includes bots</span>
                    </div>

                    <dl class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="rounded-xl border border-[#e5dfd5] bg-[#faf8f5] p-3">
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Total views</dt>
                            <dd class="mt-1 text-xl font-black text-stone-900">{{ $visits['total'] }}</dd>
                        </div>
                        <div class="rounded-xl border border-[#e5dfd5] bg-[#faf8f5] p-3">
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Today</dt>
                            <dd class="mt-1 text-xl font-black text-stone-900">{{ $visits['today'] }}</dd>
                        </div>
                        <div class="rounded-xl border border-[#e5dfd5] bg-[#faf8f5] p-3">
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Unique visitors</dt>
                            <dd class="mt-1 text-xl font-black text-stone-900">{{ $visits['unique'] }}</dd>
                        </div>
                        <div class="rounded-xl border border-[#e5dfd5] bg-[#faf8f5] p-3">
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Last 7 days</dt>
                            <dd class="mt-1 text-xl font-black text-stone-900">{{ $visits['week'] }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6 overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#d8d0c3] text-sm">
                            <thead>
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-stone-600 uppercase">Day</th>
                                    <th class="px-3 py-2 text-right text-xs font-medium text-stone-600 uppercase">Views</th>
                                    <th class="px-3 py-2 text-right text-xs font-medium text-stone-600 uppercase">Unique</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#e5dfd5]">
                                @forelse($dailyVisits as $day)
                                    <tr>
                                        <td class="px-3 py-2 text-stone-600">{{ $day->viewed_on->format('M j, Y') }}</td>
                                        <td class="px-3 py-2 text-right font-semibold text-stone-900">{{ $day->views }}</td>
                                        <td class="px-3 py-2 text-right text-stone-600">{{ $day->visitors }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-3 py-6 text-center text-stone-500">No visits recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($topPaths->isNotEmpty())
                        <div class="mt-6 border-t border-[#e5dfd5] pt-4">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-[#9a6240]">Top Pages</h4>
                            <ul class="mt-2 space-y-1.5 text-sm">
                                @foreach($topPaths as $page)
                                    <li class="flex items-center justify-between gap-3">
                                        <span class="truncate text-stone-600">{{ $page->path }}</span>
                                        <span class="shrink-0 font-semibold text-stone-900">{{ $page->views }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <div class="space-y-6">
                    <!-- Google Analytics -->
                    <div class="bg-white shadow-sm rounded-lg border border-[#d8d0c3] p-4 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-base font-semibold text-stone-900">Google Analytics</h3>
                            @if($gaMeasurementId !== '')
                                <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-stone-400">{{ $gaMeasurementId }}</span>
                            @endif
                        </div>

                        @if($gaStats)
                            <dl class="mt-4 grid grid-cols-2 gap-3">
                                <div class="rounded-xl border border-[#e5dfd5] bg-[#faf8f5] p-3">
                                    <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Users (7d)</dt>
                                    <dd class="mt-1 text-xl font-black text-stone-900">{{ number_format($gaStats['users']) }}</dd>
                                </div>
                                <div class="rounded-xl border border-[#e5dfd5] bg-[#faf8f5] p-3">
                                    <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Views (7d)</dt>
                                    <dd class="mt-1 text-xl font-black text-stone-900">{{ number_format($gaStats['views']) }}</dd>
                                </div>
                            </dl>
                            @if($gaStats['top_pages'])
                                <div class="mt-4 border-t border-[#e5dfd5] pt-3">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#9a6240]">Top Pages (GA4)</h4>
                                    <ul class="mt-2 space-y-1.5 text-sm">
                                        @foreach($gaStats['top_pages'] as $page)
                                            <li class="flex items-center justify-between gap-3">
                                                <span class="truncate text-stone-600">{{ $page['path'] }}</span>
                                                <span class="shrink-0 font-semibold text-stone-900">{{ $page['views'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @elseif($gaFailed)
                            <p class="mt-2 text-sm text-stone-600">GA4 data could not be loaded right now. The server-side counter beside it still works.</p>
                        @elseif($gaMeasurementId !== '')
                            <p class="mt-2 text-sm text-stone-600">
                                GA4 is collecting with <span class="font-mono font-semibold">{{ $gaMeasurementId }}</span>, but dashboard access isn't set up yet. Add the service account credentials on Render to see GA numbers here.
                            </p>
                        @else
                            <p class="mt-2 text-sm text-stone-600">
                                GA4 is not configured yet. Add your Measurement ID (e.g. <span class="font-mono">G-XXXXXXXXXX</span>) under Global Settings to start collecting analytics.
                            </p>
                            <a href="{{ route('site-contents.edit') }}" class="mt-3 inline-flex items-center rounded-md bg-stone-900 px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-white hover:bg-[#171717] focus:outline-none focus:ring-2 focus:ring-[#b47b56]">
                                Add GA4 ID
                            </a>
                        @endif
                    </div>

                    <!-- Search Console -->
                    <div class="bg-white shadow-sm rounded-lg border border-[#d8d0c3] p-4 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-base font-semibold text-stone-900">Search Console</h3>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">28 days</span>
                        </div>

                        @if($scStats)
                            <dl class="mt-4 grid grid-cols-2 gap-3">
                                <div class="rounded-xl border border-[#e5dfd5] bg-[#faf8f5] p-3">
                                    <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Clicks</dt>
                                    <dd class="mt-1 text-xl font-black text-stone-900">{{ number_format($scStats['clicks']) }}</dd>
                                </div>
                                <div class="rounded-xl border border-[#e5dfd5] bg-[#faf8f5] p-3">
                                    <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Impressions</dt>
                                    <dd class="mt-1 text-xl font-black text-stone-900">{{ number_format($scStats['impressions']) }}</dd>
                                </div>
                                <div class="rounded-xl border border-[#e5dfd5] bg-[#faf8f5] p-3">
                                    <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">CTR</dt>
                                    <dd class="mt-1 text-xl font-black text-stone-900">{{ $scStats['ctr'] }}%</dd>
                                </div>
                                <div class="rounded-xl border border-[#e5dfd5] bg-[#faf8f5] p-3">
                                    <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Avg position</dt>
                                    <dd class="mt-1 text-xl font-black text-stone-900">{{ $scStats['position'] }}</dd>
                                </div>
                            </dl>
                            @if($scStats['top_queries'])
                                <div class="mt-4 border-t border-[#e5dfd5] pt-3">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#9a6240]">Top Queries</h4>
                                    <ul class="mt-2 space-y-1.5 text-sm">
                                        @foreach($scStats['top_queries'] as $query)
                                            <li class="flex items-center justify-between gap-3">
                                                <span class="truncate text-stone-600">{{ $query['query'] }}</span>
                                                <span class="shrink-0 font-semibold text-stone-900">{{ $query['clicks'] }} clicks · #{{ $query['position'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @elseif($scFailed)
                            <p class="mt-2 text-sm text-stone-600">Search Console data could not be loaded. Make sure the refresh token includes the <span class="font-mono">webmasters.readonly</span> scope.</p>
                        @else
                            <p class="mt-2 text-sm text-stone-600">
                                Not connected yet. Add the <span class="font-mono">webmasters.readonly</span> scope when authorizing Google, then this card shows clicks, impressions, CTR, position and top queries.
                            </p>
                        @endif
                    </div>

                    <!-- Recent messages -->
                    <div class="bg-white shadow-sm rounded-lg border border-[#d8d0c3] p-4 sm:p-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-semibold text-stone-900">Recent Messages</h3>
                            <a href="{{ route('messages.index') }}" class="text-xs font-semibold text-[#9a6240] hover:text-[#b47b56]">Inbox →</a>
                        </div>
                        <ul class="mt-2 divide-y divide-[#e5dfd5]">
                            @forelse($recentMessages as $message)
                                <li class="py-3">
                                    <a href="{{ route('messages.show', $message) }}" class="group block">
                                        <span class="flex items-center gap-2 text-xs text-stone-500">
                                            @unless($message->is_read)
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#b47b56]" aria-hidden="true"></span>
                                            @endunless
                                            {{ $message->name }} · {{ $message->created_at->diffForHumans() }}
                                        </span>
                                        <span class="mt-0.5 block truncate text-sm font-medium text-stone-900 group-hover:text-[#b47b56] transition-colors">{{ $message->subject }}</span>
                                    </a>
                                </li>
                            @empty
                                <li class="py-6 text-center text-sm text-stone-500">No messages yet.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
