<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-stone-900 leading-tight">
                {{ __('Message from') }} {{ $message->name }}
            </h2>
            <a href="{{ route('messages.index') }}" class="text-sm font-medium text-stone-600 hover:text-[#9a6240] transition-colors">
                ← {{ __('Back to Inbox') }}
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-[#b47b56]/10 border border-[#b47b56]/20 text-[#9a6240] rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <article class="bg-white shadow-sm rounded-lg border border-[#d8d0c3] overflow-hidden">
                <div class="border-b border-[#e5dfd5] bg-[#faf8f5] px-5 py-4 sm:px-6">
                    <div class="flex flex-wrap items-center gap-2 text-[10px] font-bold uppercase tracking-wider">
                        @if($message->is_read)
                            <span class="rounded-full border border-[#e5dfd5] bg-white px-2.5 py-0.5 text-stone-500">Read</span>
                        @else
                            <span class="rounded-full border border-[#b47b56]/40 bg-[#b47b56]/15 px-2.5 py-0.5 text-[#8c5838]">Unread</span>
                        @endif
                        <span class="text-stone-400">{{ $message->created_at->format('M j, Y · H:i') }}</span>
                    </div>
                    <h3 class="mt-2 text-xl sm:text-2xl font-extrabold tracking-tight text-stone-900">{{ $message->subject }}</h3>
                </div>

                <div class="px-5 py-5 sm:px-6">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-xl border border-[#e5dfd5] bg-[#faf8f5] p-4 text-xs">
                        <div>
                            <dt class="uppercase tracking-wider text-stone-400">From</dt>
                            <dd class="mt-0.5 font-semibold text-stone-700">{{ $message->name }}</dd>
                        </div>
                        <div>
                            <dt class="uppercase tracking-wider text-stone-400">Email</dt>
                            <dd class="mt-0.5"><a href="mailto:{{ $message->email }}" class="font-semibold text-[#9a6240] hover:text-[#b47b56] underline break-all">{{ $message->email }}</a></dd>
                        </div>
                        <div>
                            <dt class="uppercase tracking-wider text-stone-400">Submitted IP</dt>
                            <dd class="mt-0.5 font-semibold text-stone-700">{{ $message->submitted_ip ?: 'Not recorded' }}</dd>
                        </div>
                        <div>
                            <dt class="uppercase tracking-wider text-stone-400">Received</dt>
                            <dd class="mt-0.5 font-semibold text-stone-700">{{ $message->created_at->format('M j, Y · H:i') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5 rounded-xl border border-[#d8d0c3] border-l-4 border-l-[#b47b56] bg-white p-5">
                        <p class="text-sm sm:text-base text-stone-700 leading-relaxed whitespace-pre-line">{{ $message->message }}</p>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-[#e5dfd5] pt-5">
                        @unless($message->is_read)
                            <form action="{{ route('messages.read', $message) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-stone-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#171717] focus:outline-none focus:ring-2 focus:ring-[#b47b56]">
                                    Mark as read
                                </button>
                            </form>
                        @endunless
                        <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}" class="inline-flex items-center px-4 py-2 border border-[#d6cfc4] bg-white rounded-md font-semibold text-xs text-stone-700 uppercase tracking-widest hover:bg-[#f2eee8] hover:border-[#b47b56]/50 focus:outline-none focus:ring-2 focus:ring-[#b47b56]">
                            Reply by email
                        </a>
                        <form action="{{ route('messages.destroy', $message) }}" method="POST" class="sm:ml-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete this message?')" class="inline-flex items-center px-4 py-2 rounded-md font-semibold text-xs text-[#b47b56] uppercase tracking-widest hover:bg-[#b47b56]/10 hover:text-[#9a6240] focus:outline-none focus:ring-2 focus:ring-[#b47b56]/50">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </article>

        </div>
    </div>
</x-app-layout>
