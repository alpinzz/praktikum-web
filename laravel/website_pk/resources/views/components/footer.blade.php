{{-- <footer class="bg-primary-900 text-white pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <div>
                <h3 class="text-2xl font-bold tracking-tighter mb-4">ORGANIZATION</h3>
                <p class="text-primary-200 text-sm leading-relaxed">
                    Building a better future through structured collaboration and integrity.
                </p>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4 border-b border-primary-700 pb-2 inline-block">Explore</h4>
                <ul class="space-y-2 text-primary-100 text-sm">
                    <li><a href="#" class="hover:text-white transition">About Us</a></li>
                    <li><a href="#" class="hover:text-white transition">Organizational Structure</a></li>
                    <li><a href="#" class="hover:text-white transition">Latest News</a></li>
                    <li><a href="#" class="hover:text-white transition">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4 border-b border-primary-700 pb-2 inline-block">Contact</h4>
                <ul class="space-y-2 text-primary-100 text-sm">
                    <li class="flex items-center">
                        <span class="mr-2">📍</span> Jl. Organization No. 123, City
                    </li>
                    <li class="flex items-center">
                        <span class="mr-2">📧</span> info@organization.org
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-primary-800 mt-12 pt-8 text-center text-primary-300 text-sm">
            &copy; {{ date('Y') }} Organization Name. All rights reserved.
        </div>
    </div>
</footer> --}}

<footer class="bg-primary-900 text-white pt-12 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12 text-center md:text-left"> {{-- Perubahan: Text center di mobile --}}
            <div class="mb-6 md:mb-0">
                <h3 class="text-2xl font-bold tracking-tighter mb-4">ORGANIZATION</h3>
                <p class="text-primary-200 text-sm leading-relaxed max-w-xs mx-auto md:mx-0">
                    Building a better future through structured collaboration and integrity.
                </p>
            </div>

            <div class="mb-6 md:mb-0">
                <h4 class="text-lg font-semibold mb-4 border-b border-primary-700 pb-2 inline-block">Explore</h4>
                <ul class="space-y-2 text-primary-100 text-sm">
                    <li><a href="#" class="hover:text-white transition">About Us</a></li>
                    <li><a href="#" class="hover:text-white transition">Organizational Structure</a></li>
                    {{-- ... --}}
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4 border-b border-primary-700 pb-2 inline-block">Contact</h4>
                <ul class="space-y-2 text-primary-100 text-sm flex flex-col items-center md:items-start">
                    {{-- Flex col items center untuk mobile --}}
                    <li class="flex items-center">
                        <span class="mr-2">📍</span> Jl. Organization No. 123, City
                    </li>
                    <li class="flex items-center">
                        <span class="mr-2">📧</span> info@organization.org
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-primary-800 mt-8 md:mt-12 pt-8 text-center text-primary-300 text-sm">
            &copy; {{ date('Y') }} Organization Name. All rights reserved.
        </div>
    </div>
</footer>
