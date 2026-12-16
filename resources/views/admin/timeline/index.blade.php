<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-stone-900 leading-tight">
                {{ __('Manage Timeline') }}
            </h2>
            <a href="{{ route('timeline.create') }}" class="inline-flex items-center px-4 py-2 bg-stone-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#171717] focus:outline-none focus:ring-2 focus:ring-[#b47b56]">
                + Add Entry
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6 border border-[#d8d0c3]">

                @if(session('success'))
                    <div class="mb-4 p-4 bg-[#b47b56]/10 border border-[#b47b56]/20 text-[#9a6240] rounded-md">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Mobile card list -->
                <ul class="md:hidden space-y-4">
                    @forelse($entries as $entry)
                        <li class="rounded-2xl border border-[#d8d0c3] bg-[#faf8f5] p-4 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#9a6240]">{{ \App\Models\TimelineEntry::KINDS[$entry->kind] ?? ucfirst($entry->kind) }}</span>
                                    <h3 class="mt-0.5 font-semibold text-stone-900 leading-snug">{{ $entry->title }}</h3>
                                </div>
                                <span class="shrink-0 rounded-full border border-[#e5dfd5] bg-white px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-stone-500">#{{ $entry->sort_order }}</span>
                            </div>

                            <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-stone-500">
                                @if($entry->organization)<span>{{ $entry->organization }}</span>@endif
                                @if($entry->period)<span>{{ $entry->period }}</span>@endif
                                <span>{{ $entry->is_published ? 'Published' : 'Hidden' }}</span>
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-[#e5dfd5] pt-3">
                                <a href="{{ route('timeline.edit', $entry) }}" class="inline-flex items-center rounded-md px-3 py-1.5 text-sm font-medium text-stone-600 hover:text-[#b47b56] hover:bg-[#f2eee8] transition-colors">Edit</a>
                                <form action="{{ route('timeline.destroy', $entry) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this timeline entry?')" class="inline-flex items-center rounded-md px-3 py-1.5 text-sm font-medium text-[#b47b56] hover:bg-[#b47b56]/10 hover:text-[#9a6240] transition-colors focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">Delete</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="rounded-2xl border border-dashed border-[#d8d0c3] bg-[#faf8f5] p-8 text-center text-stone-500">
                            No timeline entries added yet.
                        </li>
                    @endforelse
                </ul>

                <!-- Desktop table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#d8d0c3]">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-stone-600 uppercase">Order</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-stone-600 uppercase">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-stone-600 uppercase">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-stone-600 uppercase">Period</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-stone-600 uppercase">Visibility</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-stone-600 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#d8d0c3]">
                            @forelse($entries as $entry)
                                <tr class="bg-white">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-stone-500">{{ $entry->sort_order }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-xs font-semibold uppercase tracking-wider text-[#9a6240]">{{ \App\Models\TimelineEntry::KINDS[$entry->kind] ?? ucfirst($entry->kind) }}</td>
                                    <td class="px-6 py-4 font-medium text-stone-900">
                                        {{ $entry->title }}
                                        @if($entry->organization)
                                            <span class="block text-xs font-normal text-stone-500">{{ $entry->organization }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-stone-600">{{ $entry->period ?: '—' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                        @if($entry->is_published)
                                            <span class="text-[#b47b56]">Published</span>
                                        @else
                                            <span class="text-stone-400">Hidden</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('timeline.edit', $entry) }}" class="text-stone-600 hover:text-[#b47b56] hover:underline mr-4">Edit</a>
                                        <form action="{{ route('timeline.destroy', $entry) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this timeline entry?')" class="text-[#b47b56] hover:bg-[#b47b56]/10 hover:text-[#9a6240] hover:underline px-2 py-1 rounded focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-stone-500">No timeline entries added yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
