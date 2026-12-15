<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-900 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-[#d8d0c3]">
                <div class="p-6 text-stone-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <a href="{{ route('site-contents.edit') }}" class="group block bg-white border border-[#d8d0c3] shadow-sm rounded-lg p-6 transition-all duration-200 hover:border-[#b47b56]/60 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#b47b56]">
                    <h3 class="text-base font-semibold text-stone-900 group-hover:text-[#b47b56] transition-colors">Site Content</h3>
                    <p class="mt-1 text-sm text-stone-600">Edit the hero, about, capabilities, and footer text blocks shown on the public site.</p>
                </a>

                <a href="{{ route('portfolio.index') }}" class="group block bg-white border border-[#d8d0c3] shadow-sm rounded-lg p-6 transition-all duration-200 hover:border-[#b47b56]/60 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#b47b56]">
                    <h3 class="text-base font-semibold text-stone-900 group-hover:text-[#b47b56] transition-colors">Manage Projects</h3>
                    <p class="mt-1 text-sm text-stone-600">Create, edit, and delete portfolio items, including GitHub and live demo URLs.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
