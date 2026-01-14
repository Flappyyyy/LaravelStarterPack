<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'My Website')</title>

    {{-- Poppins CDN --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-900" style="font-family: 'Poppins', sans-serif;">
    <div class="min-h-screen flex flex-col">

        {{-- Navbar --}}
        @include('frontend.components.navbar')

        {{-- Page content --}}
        <main class="flex-1">
            @yield('content')
        </main>

        {{-- Footer --}}
        @include('frontend.components.footer')

    </div>
</body>

</html>
