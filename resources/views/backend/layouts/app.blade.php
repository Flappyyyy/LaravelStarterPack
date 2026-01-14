<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Backend')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900" style="font-family: 'Poppins', sans-serif;">
    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        @php
            $linkBase = 'flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition';
            $isActive = fn($route) => request()->routeIs($route)
                ? 'bg-gray-900 text-white'
                : 'text-gray-700 hover:bg-gray-200';
        @endphp

        <aside class="w-64 bg-white border-r hidden md:flex flex-col">
            <div class="h-14 px-4 flex items-center border-b">
                <span class="font-bold tracking-wide">Admin</span>
            </div>

            <nav class="flex-1 p-3 space-y-1">
                <a href="{{ route('dashboard') }}" class="{{ $linkBase }} {{ $isActive('dashboard') }}">
                    <span>🏠</span>
                    Dashboard
                </a>
                <a href="{{ route('contactus.index') }}" class="{{ $linkBase }} {{ $isActive('contactus.index') }}">
                    <span>🏠</span>
                    Contact-Us
                </a>


            </nav>

            <div class="p-3 border-t">
                <form action="{{ route('logout.submit') }}" method="POST" action="#">
                    @csrf
                    <button class="w-full text-left px-3 py-2 rounded-lg text-sm hover:bg-gray-200">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main --}}
        <div class="flex-1 flex flex-col min-w-0">

            {{-- Topbar --}}
            <header class="bg-white border-b">
                <div class="h-14 px-4 md:px-6 flex items-center justify-between">
                    <button id="sidebarToggle" class="md:hidden px-3 py-2 border rounded-lg hover:bg-gray-50">
                        ☰
                    </button>

                    <span class="font-semibold">Backend Panel</span>

                    <span class="text-sm text-gray-600 hidden sm:inline">
                        Admin
                    </span>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 p-4 md:p-6">
                <h1 class="text-2xl font-semibold mb-4">
                    @yield('page_title', 'Dashboard')
                </h1>

                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="bg-white border-t">
                <div class="h-12 px-4 md:px-6 flex items-center text-sm text-gray-600">
                    © {{ date('Y') }} Your App
                </div>
            </footer>
        </div>
    </div>

    {{-- Mobile sidebar --}}
    <div id="mobileSidebar" class="fixed inset-0 bg-black/40 hidden md:hidden">
        <aside class="w-64 bg-white h-full border-r">
            <div class="h-14 px-4 flex items-center justify-between border-b">
                <span class="font-bold">Admin</span>
                <button id="sidebarClose" class="px-3 py-2 border rounded-lg">✕</button>
            </div>

            <nav class="p-3 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-200">
                    Dashboard
                </a>

            </nav>
        </aside>
    </div>

    <script>
        const toggle = document.getElementById('sidebarToggle');
        const mobile = document.getElementById('mobileSidebar');
        const close = document.getElementById('sidebarClose');

        toggle?.addEventListener('click', () => mobile.classList.remove('hidden'));
        close?.addEventListener('click', () => mobile.classList.add('hidden'));

        mobile?.addEventListener('click', e => {
            if (e.target === mobile) mobile.classList.add('hidden');
        });
    </script>

</body>

</html>
