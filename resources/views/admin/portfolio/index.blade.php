<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-stone-900 leading-tight">
                {{ __('Manage Portfolio') }}
            </h2>
            <a href="{{ route('portfolio.create') }}" class="inline-flex items-center px-4 py-2 bg-stone-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#171717] focus:outline-none focus:ring-2 focus:ring-[#b47b56]">
                + Add New Project
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6 border border-[#d8d0c3]">
                
                <x-flash />

                <!-- Mobile card list -->
                <ul class="md:hidden space-y-4">
                    @forelse($items as $item)
                        <li class="rounded-2xl border border-[#d8d0c3] bg-[#faf8f5] p-4 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="font-semibold text-stone-900 leading-snug">{{ $item->title }}</h3>
                                <span class="shrink-0 rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#8c5838]">Project</span>
                            </div>

                            <div class="mt-2 flex flex-wrap gap-1.5">
                                <span class="rounded-full border border-[#e5dfd5] bg-white px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-stone-500">#{{ $item->sort_order }}</span>
                                @if($item->is_featured)
                                    <span class="rounded-full border border-[#b47b56]/40 bg-[#b47b56]/15 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#8c5838]">Featured</span>
                                @endif
                                @if(! $item->is_published)
                                    <span class="rounded-full border border-stone-300 bg-stone-100 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-stone-500">Draft</span>
                                @endif
                            </div>

                            @if(!empty($item->tech_stack))
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach(array_slice(explode(',', $item->tech_stack), 0, 6) as $tech)
                                        <span class="rounded-full border border-[#e5dfd5] bg-white px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#8c5838]">{{ trim($tech) }}</span>
                                    @endforeach
                                </div>
                            @endif

                            @if(!empty($item->description))
                                <p class="mt-2 text-sm text-stone-600 leading-relaxed">{{ Str::limit($item->description, 120) }}</p>
                            @endif

                            <div class="mt-3 flex flex-wrap items-center gap-4 text-xs font-semibold">
                                @if(!empty($item->github_url))
                                    <a href="{{ $item->github_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[#b47b56] hover:text-[#9a6240] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="currentColor" aria-hidden="true"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C-4.42 7.92-5.3 6.6-5.3 6.6c-.926-.65.07-.672.07-.672 1.005.08 1.535 1.06 1.535 1.06 1.168 1.576 2.53 1.123 3.165 1.123 1.25-.397 2.12-1.01 2.12-1.01-1.02-.65-1.92-1.32-2.12-1.99-.07-.38-.29-1.04-.77-1.43-2.57-.36-5.28-1.28-5.28-5.71 0-1.26.45-2.29 1.19-3.1-.12-.3-.54-1.52.12-3.17 0 0 .96-.31 3.15 1.19a11.1 11.1 0 0 1 3 0c2.15-1.5 3.15-1.19 3.15-1.19.66 1.65.24 2.87.12 3.17.74.81 1.19 1.84 1.19 3.1 0 4.43-2.72 5.35-5.29 5.71.42.36.81 1.07.81 2.22 0 1.6-.01 2.9-.01 3.28 0 .315.22.695.83.575C20.565 21.79 24 17.29 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                                        GitHub
                                    </a>
                                @endif
                                @if(!empty($item->live_url))
                                    <a href="{{ $item->live_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[#b47b56] hover:text-[#9a6240] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>
                                        Live Demo
                                    </a>
                                @endif
                                @if(empty($item->github_url) && empty($item->live_url))
                                    <span class="text-stone-400">No links added</span>
                                @endif
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-[#e5dfd5] pt-3">
                                <a href="{{ route('portfolio.edit', $item->id) }}" class="inline-flex items-center rounded-md px-3 py-1.5 text-sm font-medium text-stone-600 hover:text-[#b47b56] hover:bg-[#f2eee8] transition-colors">Edit</a>
                                <form action="{{ route('portfolio.destroy', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this project?')" class="inline-flex items-center rounded-md px-3 py-1.5 text-sm font-medium text-[#b47b56] hover:bg-[#b47b56]/10 hover:text-[#9a6240] transition-colors focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">Delete</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="rounded-2xl border border-dashed border-[#d8d0c3] bg-[#faf8f5] p-8 text-center text-stone-500">
                            No portfolio items added yet.
                        </li>
                    @endforelse
                </ul>

                <!-- Desktop table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#d8d0c3]">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-stone-600 uppercase">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-stone-600 uppercase">Tech Stack</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-stone-600 uppercase">Links</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-stone-600 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#d8d0c3]">
                            @forelse($items as $item)
                                <tr class="bg-white">
                                    <td class="px-6 py-4 font-medium text-stone-900">
                                        {{ $item->title }}
                                        <span class="mt-1 flex flex-wrap gap-1.5">
                                            <span class="rounded-full border border-[#e5dfd5] bg-white px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-stone-500">#{{ $item->sort_order }}</span>
                                            @if($item->is_featured)
                                                <span class="rounded-full border border-[#b47b56]/40 bg-[#b47b56]/15 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#8c5838]">Featured</span>
                                            @endif
                                            @if(! $item->is_published)
                                                <span class="rounded-full border border-stone-300 bg-stone-100 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-stone-500">Draft</span>
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-stone-600">{{ $item->tech_stack }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                        @if(!empty($item->github_url))
                                            <span class="inline-flex items-center gap-1 text-xs text-[#b47b56] hover:text-[#9a6240]">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="currentColor" aria-hidden="true"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C-4.42 7.92-5.3 6.6-5.3 6.6c-.926-.65.07-.672.07-.672 1.005.08 1.535 1.06 1.535 1.06 1.168 1.576 2.53 1.123 3.165 1.123 1.25-.397 2.12-1.01 2.12-1.01-1.02-.65-1.92-1.32-2.12-1.99-.07-.38-.29-1.04-.77-1.43-2.57-.36-5.28-1.28-5.28-5.71 0-1.26.45-2.29 1.19-3.1-.12-.3-.54-1.52.12-3.17 0 0 .96-.31 3.15 1.19a11.1 11.1 0 0 1 3 0c2.15-1.5 3.15-1.19 3.15-1.19.66 1.65.24 2.87.12 3.17.74.81 1.19 1.84 1.19 3.1 0 4.43-2.72 5.35-5.29 5.71.42.36.81 1.07.81 2.22 0 1.6-.01 2.9-.01 3.28 0 .315.22.695.83.575C20.565 21.79 24 17.29 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                                                GitHub
                                            </span>
                                        @endif
                                        @if(!empty($item->live_url))
                                            <span class="inline-flex items-center gap-1 text-xs text-[#b47b56] hover:text-[#9a6240] mt-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>
                                                Live
                                            </span>
                                        @endif
                                        @if(empty($item->github_url) && empty($item->live_url))
                                            <span class="text-xs text-stone-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('portfolio.edit', $item->id) }}" class="text-stone-600 hover:text-[#b47b56] hover:underline mr-4">Edit</a>
                                        <form action="{{ route('portfolio.destroy', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this project?')" class="text-[#b47b56] hover:bg-[#b47b56]/10 hover:text-[#9a6240] hover:underline px-2 py-1 rounded focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-stone-500">No portfolio items added yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>