<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-900 leading-tight">
            {{ __('Edit Bug Report') }} · {{ $bugReport->bug_id }}
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-4 sm:p-6 border border-[#d8d0c3]">

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-[#b47b56]/10 border border-[#b47b56]/20 rounded-md text-[#b47b56]">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @include('admin.bugs._form', ['bugReport' => $bugReport])

            </div>
        </div>
    </div>
</x-app-layout>
