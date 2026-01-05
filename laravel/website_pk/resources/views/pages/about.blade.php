<x-layouts.app>

    <div class="bg-primary-900 py-20 text-center text-white">
        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight">About Us</h1>
        <p class="mt-4 text-xl text-primary-200 max-w-2xl mx-auto">
            Dedicated to fostering growth, leadership, and integrity within our community.
        </p>
    </div>

    {{-- <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16">

                <div
                    class="bg-primary-50 rounded-2xl p-10 border border-primary-100 shadow-sm relative overflow-hidden group hover:shadow-lg transition">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-primary-100 rounded-full opacity-50">
                    </div>

                    <div class="flex items-center mb-6">
                        <span
                            class="flex items-center justify-center w-12 h-12 bg-primary-600 text-white rounded-lg text-xl font-bold">V</span>
                        <h2 class="ml-4 text-3xl font-bold text-gray-900">Our Vision</h2>
                    </div>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        To be a leading organization that empowers individuals through structured development, fostering
                        a community grounded in integrity, knowledge, and social responsibility.
                    </p>
                </div>

                <div
                    class="bg-white rounded-2xl p-10 border border-gray-200 shadow-sm relative overflow-hidden group hover:shadow-lg transition">
                    <div class="flex items-center mb-6">
                        <span
                            class="flex items-center justify-center w-12 h-12 bg-gray-900 text-white rounded-lg text-xl font-bold">M</span>
                        <h2 class="ml-4 text-3xl font-bold text-gray-900">Our Mission</h2>
                    </div>
                    <ul class="space-y-4 text-gray-700 text-lg">
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-primary-600 mr-2 mt-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Develop comprehensive educational and leadership programs.</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-primary-600 mr-2 mt-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Strengthen community bonds through social initiatives.</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-primary-600 mr-2 mt-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Maintain transparency and integrity in all organizational activities.</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section> --}}

    @php
        $missionList = json_decode($visiMisi['mission_items'], true);

        if (!is_array($missionList)) {
            $missionList = [];
        }

    @endphp

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16">

                {{-- BLOK VISI --}}
                <div
                    class="bg-primary-50 rounded-2xl p-10 border border-primary-100 shadow-sm relative overflow-hidden group hover:shadow-lg transition">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-primary-100 rounded-full opacity-50">
                    </div>

                    <div class="flex items-center mb-6">
                        <span
                            class="flex items-center justify-center w-12 h-12 bg-primary-600 text-white rounded-lg text-xl font-bold">V</span>
                        <h2 class="ml-4 text-3xl font-bold text-gray-900">Our Vision</h2>
                    </div>
                    {{-- KONTEN VISI DINAMIS --}}
                    <p class="text-gray-700 text-lg leading-relaxed">
                        {{ $visiMisi['vision_content'] }}
                    </p>
                </div>

                {{-- BLOK MISI --}}
                <div
                    class="bg-white rounded-2xl p-10 border border-gray-200 shadow-sm relative overflow-hidden group hover:shadow-lg transition">
                    <div class="flex items-center mb-6">
                        <span
                            class="flex items-center justify-center w-12 h-12 bg-gray-900 text-white rounded-lg text-xl font-bold">M</span>
                        <h2 class="ml-4 text-3xl font-bold text-gray-900">Our Mission</h2>
                    </div>

                    {{-- DAFTAR MISI DINAMIS --}}
                    <ul class="space-y-4 text-gray-700 text-lg">
                        {{-- LOOPING ARRAY MISI YANG SUDAH DIDEKODE --}}
                        @forelse ($missionList as $item)
                            <li class="flex items-start">
                                <svg class="h-6 w-6 text-primary-600 mr-2 mt-1 flex-shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>{{ $item }}</span>
                            </li>
                        @empty
                            <li class="text-gray-500">Misi organisasi sedang diperbarui.</li>
                        @endforelse
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-title title="Our Divisions" subtitle="Structure & Departments" />

            @if ($divisions->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    @foreach ($divisions as $division)
                        <div
                            class="bg-white rounded-xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col items-center text-center group">
                            <div
                                class="h-24 w-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 overflow-hidden border group-hover:border-primary-500 transition">
                                <img src="{{ asset('storage/' . $division->logo) }}" alt="{{ $division->name }}"
                                    class="h-full w-full object-cover">
                            </div>
                            <h3 class="font-bold text-gray-900 text-lg">{{ $division->name }}</h3>
                            @if ($division->description)
                                <p class="text-sm text-gray-500 mt-2 line-clamp-2">{{ $division->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-gray-500">
                    <p>Division data is being updated.</p>
                </div>
            @endif

        </div>
    </section>

</x-layouts.app>
