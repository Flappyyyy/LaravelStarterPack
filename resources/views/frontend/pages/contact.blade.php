@extends('frontend.layouts.app')

@section('title', 'Contact Us')

@section('content')
    <section class="max-w-6xl mx-auto px-4 py-14">
        <div class="max-w-2xl">
            <h1 class="text-3xl font-bold">Contact Us</h1>
            <p class="text-gray-600 mt-2">
                Have a question? Send us a message and we’ll get back to you.
            </p>
        </div>

        <div class="mt-8 max-w-2xl bg-white border rounded-2xl p-6 md:p-8">
            {{-- Success message --}}
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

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

            <form method="POST" action="{{ route('contact-us.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        placeholder="Your name">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        placeholder="you@example.com">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Subject (optional)</label>
                    <input type="text" name="subject" value="{{ old('subject') }}"
                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        placeholder="Subject">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Message</label>
                    <textarea name="message" rows="5" required
                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        placeholder="Write your message...">{{ old('message') }}</textarea>
                </div>

                <button type="submit"
                    class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gray-900 text-white font-medium hover:bg-gray-800 transition">
                    Send Message
                </button>
            </form>
        </div>
    </section>
@endsection
