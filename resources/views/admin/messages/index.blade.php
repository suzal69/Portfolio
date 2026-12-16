<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-stone-900 leading-tight">
                {{ __('Inbox') }}
            </h2>
            <span class="inline-flex items-center rounded-full border border-[#e5dfd5] bg-[#f2eee8] px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#8c5838]">
                {{ $unreadCount }} unread
            </span>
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
                    @forelse($messages as $message)
                        <li class="rounded-2xl border {{ $message->is_read ? 'border-[#d8d0c3] bg-[#faf8f5]' : 'border-[#b47b56]/50 bg-white' }} p-4 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#9a6240]">
                                        @unless($message->is_read)
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#b47b56]" aria-hidden="true"></span>
                                        @endunless
                                        {{ $message->name }}
                                    </span>
                                    <h3 class="mt-0.5 font-semibold text-stone-900 leading-snug">{{ $message->subject }}</h3>
                                </div>
                                <span class="shrink-0 text-[10px] uppercase tracking-wider text-stone-400">{{ $message->created_at->format('M j') }}</span>
                            </div>

                            <p class="mt-1 break-all text-xs text-stone-500">{{ $message->email }}</p>
                            <p class="mt-2 line-clamp-2 text-sm text-stone-600">{{ $message->message }}</p>

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-[#e5dfd5] pt-3">
                                <a href="{{ route('messages.show', $message) }}" class="inline-flex items-center rounded-md px-3 py-1.5 text-sm font-medium text-stone-600 hover:text-[#b47b56] hover:bg-[#f2eee8] transition-colors">View</a>
                                <div class="flex items-center gap-2">
                                    @unless($message->is_read)
                                        <form action="{{ route('messages.read', $message) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center rounded-md px-3 py-1.5 text-sm font-medium text-stone-600 hover:text-[#b47b56] hover:bg-[#f2eee8] transition-colors focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">Mark read</button>
                                        </form>
                                    @endunless
                                    <form action="{{ route('messages.destroy', $message) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Delete this message?')" class="inline-flex items-center rounded-md px-3 py-1.5 text-sm font-medium text-[#b47b56] hover:bg-[#b47b56]/10 hover:text-[#9a6240] transition-colors focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="rounded-2xl border border-dashed border-[#d8d0c3] bg-[#faf8f5] p-8 text-center text-stone-500">
                            No messages yet.
                        </li>
                    @endforelse
                </ul>

                <!-- Desktop table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#d8d0c3]">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-stone-600 uppercase">From</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-stone-600 uppercase">Subject</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-stone-600 uppercase">Received</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-stone-600 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-stone-600 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#d8d0c3]">
                            @forelse($messages as $message)
                                <tr class="{{ $message->is_read ? 'bg-white' : 'bg-[#faf8f5]' }}">
                                    <td class="px-6 py-4">
                                        <span class="block font-medium text-stone-900">{{ $message->name }}</span>
                                        <span class="block text-xs text-stone-500">{{ $message->email }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-stone-700">
                                        {{ $message->subject }}
                                        <span class="block max-w-md truncate text-xs text-stone-400">{{ $message->message }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-stone-500">{{ $message->created_at->format('M j, Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-xs font-semibold uppercase tracking-wider">
                                        @if($message->is_read)
                                            <span class="text-stone-400">Read</span>
                                        @else
                                            <span class="text-[#b47b56]">Unread</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('messages.show', $message) }}" class="text-stone-600 hover:text-[#b47b56] hover:underline mr-4">View</a>
                                        @unless($message->is_read)
                                            <form action="{{ route('messages.read', $message) }}" method="POST" class="inline mr-2">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-stone-600 hover:text-[#b47b56] hover:underline">Mark read</button>
                                            </form>
                                        @endunless
                                        <form action="{{ route('messages.destroy', $message) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this message?')" class="text-[#b47b56] hover:bg-[#b47b56]/10 hover:text-[#9a6240] hover:underline px-2 py-1 rounded focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-stone-500">No messages yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($messages->hasPages())
                    <div class="mt-6 border-t border-[#e5dfd5] pt-4">
                        {{ $messages->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
