<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login</title>

    {{-- Poppins CDN --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-100" style="font-family: 'Poppins', sans-serif;">

    <div class="w-full max-w-md px-4">
        <div class="bg-white border rounded-2xl shadow-sm p-6 md:p-8">

            {{-- Header --}}
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-semibold">Admin Login</h1>
                <p class="text-sm text-gray-600 mt-1">
                    Sign in to access the backend
                </p>
            </div>

            {{-- Errors --}}
            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Login form --}}
            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="admin@example.com" required autofocus
                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        placeholder="admin@example.com">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Password</label>
                    <input type="password" name="password" required value="*"
                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="remember"
                            class="rounded border-gray-300 text-gray-900 focus:ring-gray-900">
                        Remember me
                    </label>
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-gray-900 text-white py-2.5 font-medium hover:bg-gray-800 transition">
                    Login
                </button>
            </form>

            {{-- Footer --}}
            <p class="text-xs text-gray-500 mt-6 text-center">
                © {{ date('Y') }} Your App
            </p>
        </div>
    </div>

</body>

</html>
