@php
    $linkBase = 'text-sm font-medium px-3 py-2 rounded-lg transition';
    $active = fn($route) => request()->routeIs($route) ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100';
@endphp

<header class="border-b bg-white sticky top-0 z-40">
    <div class="max-w-6xl mx-auto px-4">
        <div class="h-16 flex items-center justify-between">

            <a href="{{ route('home') }}" class="font-bold tracking-wide">  
                MySite
            </a>

            <nav class="hidden md:flex items-center gap-1">
                <a class="{{ $linkBase }} {{ $active('home') }}" href="{{ route('home') }}">Home</a>
                <a class="{{ $linkBase }} {{ $active('about') }}" href="{{ route('about') }}">Artist</a>
                <a class="{{ $linkBase }} {{ $active('contact') }}" href="{{ route('contact') }}">Gallery</a>
            </nav>

            <div class="hidden md:flex items-center gap-2">
                <a href="{{ route('login') }}" class="text-sm px-4 py-2 rounded-lg border hover:bg-gray-50">
                    Login
                </a>
            </div>

            {{-- Mobile toggle --}}
            <button id="mobileMenuBtn" class="md:hidden px-3 py-2 border rounded-lg hover:bg-gray-50">
                ☰
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="mobileMenu" class="md:hidden hidden border-t bg-white">
        <div class="max-w-6xl mx-auto px-4 py-3 space-y-2">
            <a class="block {{ $linkBase }} {{ $active('home') }}" href="{{ route('home') }}">Home</a>
            <a class="block {{ $linkBase }} {{ $active('about') }}" href="{{ route('about') }}">About</a>
            <a class="block {{ $linkBase }} {{ $active('contact') }}" href="{{ route('contact') }}">Contact</a>

            <a href="{{ route('login') }}"
                class="block text-sm px-4 py-2 rounded-lg border hover:bg-gray-50 text-center">
                Login
            </a>
        </div>
    </div>

    <script>
        const btn = document.getElementById('mobileMenuBtn');
        const menu = document.getElementById('mobileMenu');

        btn?.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</header>
