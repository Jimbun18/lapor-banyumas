<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Lapor Banyumas') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800&display=swap" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $primaryColor = \App\Models\Setting::where('key', 'primary_color')->value('value') ?? '#2563eb';
    @endphp
    <style>
        .text-primary { color: {{ $primaryColor }} !important; }
        .bg-primary { background-color: {{ $primaryColor }} !important; }
        .border-primary { border-color: {{ $primaryColor }} !important; }
        .hover\:bg-primary-dark:hover { filter: brightness(85%); background-color: {{ $primaryColor }} !important; }
    </style>
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50 flex flex-col min-h-screen">

    <nav x-data="{ open: false }" class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <span class="text-3xl group-hover:scale-110 transition">🏛️</span>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-xl tracking-tight text-gray-800">
                            {{ \App\Models\Setting::where('key', 'site_name')->value('value') ?? 'Lapor Banyumas' }}
                        </span>
                        <span class="text-xs text-gray-500 font-medium tracking-wide">SUARA RAKYAT BANYUMAS</span>
                    </div>
                </a>

                <div class="hidden md:flex items-center space-x-8">
                    
                    <a href="{{ route('cara') }}" class="text-gray-600 hover:text-primary font-medium transition text-sm">Cara Lapor</a>
                    <a href="{{ route('tentang') }}" class="text-gray-600 hover:text-primary font-medium transition text-sm">Tentang</a>
                    <a href="{{ route('faq') }}" class="text-gray-600 hover:text-primary font-medium transition text-sm">FAQ</a>

                    <div class="h-6 w-px bg-gray-300 mx-2"></div> @auth
                        @if(Auth::user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="bg-gray-800 text-white px-5 py-2.5 rounded-full hover:bg-gray-700 transition font-bold text-sm shadow-md">
                                Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="bg-primary text-white px-5 py-2.5 rounded-full hover:bg-primary-dark transition font-bold text-sm shadow-md">
                                Dashboard Saya
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-primary font-bold transition text-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-primary text-white px-6 py-2.5 rounded-full shadow hover:bg-primary-dark transition font-bold text-sm transform hover:-translate-y-0.5">
                            Daftar Sekarang
                        </a>
                    @endauth
                </div>

                <div class="flex items-center md:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden bg-white border-t border-gray-100 shadow-lg">
            <div class="pt-2 pb-4 space-y-1 px-4">
                <a href="{{ route('cara') }}" class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-gray-600 hover:text-primary hover:bg-gray-50 hover:border-primary transition">
                    Cara Lapor
                </a>
                <a href="{{ route('tentang') }}" class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-gray-600 hover:text-primary hover:bg-gray-50 hover:border-primary transition">
                    Tentang
                </a>
                <a href="{{ route('faq') }}" class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-gray-600 hover:text-primary hover:bg-gray-50 hover:border-primary transition">
                    FAQ
                </a>

                <div class="border-t border-gray-200 my-2"></div>

                @auth
                    @if(Auth::user()->role == 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="block w-full text-center bg-gray-800 text-white px-4 py-3 rounded-lg font-bold mt-2">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="block w-full text-center bg-primary text-white px-4 py-3 rounded-lg font-bold mt-2">
                            Dashboard Saya
                        </a>
                    @endif
                @else
                    <div class="grid grid-cols-2 gap-3 mt-4">
                        <a href="{{ route('login') }}" class="flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg text-gray-700 font-bold hover:bg-gray-50">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="flex items-center justify-center px-4 py-3 bg-primary text-white rounded-lg font-bold hover:bg-primary-dark">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        {{ $slot }}
    </main>

    <footer class="bg-white border-t mt-auto">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-center text-sm text-gray-400">
                &copy; {{ date('Y') }} Pemerintah Kabupaten Banyumas. <br class="md:hidden">Hak Cipta Dilindungi.
            </p>
            <div class="flex space-x-6 text-sm text-gray-400">
                <a href="#" class="hover:text-gray-600">Kebijakan Privasi</a>
                <a href="#" class="hover:text-gray-600">Syarat Ketentuan</a>
            </div>
        </div>
    </footer>
</body>
</html>