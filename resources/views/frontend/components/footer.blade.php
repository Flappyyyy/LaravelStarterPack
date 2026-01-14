<footer class="border-t bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="py-10 grid gap-6 md:grid-cols-3">

            <div>
                <div class="font-bold">MySite</div>
                <p class="text-sm text-gray-600 mt-2">
                    Simple frontend layout with Blade + Tailwind.
                </p>
            </div>

            <div>
                <div class="text-sm font-semibold">Links</div>
                <ul class="mt-2 space-y-2 text-sm text-gray-600">
                    <li><a class="hover:text-gray-900" href="{{ route('home') }}">Home</a></li>
                    <li><a class="hover:text-gray-900" href="{{ route('about') }}">About</a></li>
                    <li><a class="hover:text-gray-900" href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <div>
                <div class="text-sm font-semibold">Contact</div>
                <p class="text-sm text-gray-600 mt-2">
                    Email: support@example.com<br>
                    Phone: +63 900 000 0000
                </p>
            </div>
        </div>

        <div class="py-5 border-t text-xs text-gray-500 flex items-center justify-between">
            <span>© {{ date('Y') }} MySite. All rights reserved.</span>
            <span class="hidden sm:inline">Built with Laravel + Tailwind</span>
        </div>
    </div>
</footer>
