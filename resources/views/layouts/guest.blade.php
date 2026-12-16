<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Admin — Sujal</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-stone-900 antialiased bg-[#faf8f5]">
        <div class="min-h-screen flex flex-col px-4 py-8 sm:px-6 sm:py-12 bg-[#faf8f5]">
            <div class="m-auto w-full max-w-md flex flex-col items-center">
                <div class="shrink-0">
                    <a href="/" aria-label="Back to the homepage">
                        <x-application-logo class="w-16 h-16 sm:w-20 sm:h-20 fill-current text-stone-900" />
                    </a>
                </div>

                <div class="w-full mt-6 sm:mt-8 px-5 py-6 sm:px-8 sm:py-8 bg-white shadow-md overflow-hidden rounded-2xl border border-[#d8d0c3]">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
