<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <style>
        :root {
            --primary-color: {{ \App\Models\Setting::where('key', 'primary_color')->first()->value ?? '#2563eb' }};
        }
        .bg-primary { background-color: var(--primary-color); }
        .text-primary { color: var(--primary-color); }
        </style>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @php
        $primaryColor = \App\Models\Setting::where('key', 'primary_color')->value('value') ?? '#2563eb';
    @endphp
    <style>
        .bg-blue-600, .bg-blue-500 {
            background-color: {{ $primaryColor }} !important;
        }
        .text-blue-600 {
            color: {{ $primaryColor }} !important;
        }
        .border-blue-500 {
            border-color: {{ $primaryColor }} !important;
        }
        /* Efek Hover (sedikit lebih gelap) */
        .hover\:bg-blue-700:hover {
            filter: brightness(85%); 
            background-color: {{ $primaryColor }} !important;
        }
    </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
