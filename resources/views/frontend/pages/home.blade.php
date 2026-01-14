@extends('frontend.layouts.app')

@section('title', 'Laravel + Tailwind Setup')

@section('content')
    <section class="max-w-6xl mx-auto px-4 py-14">
        <div class="mb-12">
            <h1 class="text-4xl font-bold leading-tight">
                Install Laravel with Tailwind CSS
            </h1>
            <p class="text-gray-600 mt-4 max-w-3xl">
                This guide walks you through installing Laravel 10 and setting up Tailwind CSS
                using the official documentation.
            </p>
        </div>

        <div class="grid gap-8">

            {{-- Step 1 --}}
            <div class="bg-white border rounded-2xl p-6">
                <h2 class="text-xl font-semibold mb-2">Step 1: Install Laravel</h2>
                <p class="text-gray-600 mb-4">
                    Make sure you have PHP, Composer, and Node.js installed. Then create a new Laravel project:
                </p>

                <pre class="bg-gray-100 rounded-xl p-4 text-sm overflow-x-auto">
composer create-project "laravel/laravel:^10.0" example-app
            </pre>

                <p class="text-sm text-gray-500 mt-3">
                    Official docs:
                    <a href="https://laravel.com/docs/10.x/installation" class="text-gray-900 underline" target="_blank">
                        Laravel Installation
                    </a>
                </p>
            </div>

            {{-- Step 2 --}}
            <div class="bg-white border rounded-2xl p-6">
                <h2 class="text-xl font-semibold mb-2">Step 2: Install Dependencies</h2>
                <p class="text-gray-600 mb-4">
                    Navigate into your project directory and install frontend dependencies:
                </p>

                <pre class="bg-gray-100 rounded-xl p-4 text-sm overflow-x-auto">
cd my-project
npm install
            </pre>
            </div>

            {{-- Step 3 --}}
            <div class="bg-white border rounded-2xl p-6">
                <h2 class="text-xl font-semibold mb-2">Step 3: Install Tailwind CSS</h2>
                <p class="text-gray-600 mb-4">
                    Install Tailwind and its required packages:
                </p>

                <pre class="bg-gray-100 rounded-xl p-4 text-sm overflow-x-auto">
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
            </pre>

                <p class="text-sm text-gray-500 mt-3">
                    Official docs:
                    <a href="https://v3.tailwindcss.com/docs/guides/laravel" class="text-gray-900 underline"
                        target="_blank">
                        Tailwind CSS with Laravel
                    </a>
                </p>
            </div>

            {{-- Step 4 --}}
            <div class="bg-white border rounded-2xl p-6">
                <h2 class="text-xl font-semibold mb-2">Step 4: Configure Tailwind</h2>
                <p class="text-gray-600 mb-4">
                    Update your <code class="text-sm bg-gray-100 px-1 rounded">tailwind.config.js</code>:
                </p>

                <pre class="bg-gray-100 rounded-xl p-4 text-sm overflow-x-auto">
content: [
  "./resources/**/*.blade.php",
  "./resources/**/*.js",
  "./resources/**/*.vue",
],
            </pre>
            </div>

            {{-- Step 5 --}}
            <div class="bg-white border rounded-2xl p-6">
                <h2 class="text-xl font-semibold mb-2">Step 5: Add Tailwind to CSS</h2>
                <p class="text-gray-600 mb-4">
                    In <code class="text-sm bg-gray-100 px-1 rounded">resources/css/app.css</code>, add:
                </p>

                <pre class="bg-gray-100 rounded-xl p-4 text-sm overflow-x-auto">
@tailwind base;
@tailwind components;
@tailwind utilities;
            </pre>
            </div>

            {{-- Step 6 --}}
            <div class="bg-white border rounded-2xl p-6">
                <h2 class="text-xl font-semibold mb-2">Step 6: Build Assets</h2>
                <p class="text-gray-600 mb-4">
                    Compile your assets and start the development server:
                </p>

                <pre class="bg-gray-100 rounded-xl p-4 text-sm overflow-x-auto">
npm run dev
php artisan serve
            </pre>

                <p class="text-sm text-gray-600 mt-3">
                    🎉 Your Laravel app is now running with Tailwind CSS!
                </p>
            </div>

        </div>
    </section>
@endsection
