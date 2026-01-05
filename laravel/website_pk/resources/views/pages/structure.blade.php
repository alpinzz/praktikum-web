<x-layouts.app>

    <div class="bg-primary-900 py-16 text-center text-white">
        <h1 class="text-4xl font-extrabold tracking-tight">Organizational Structure</h1>
        <p class="mt-4 text-lg text-primary-200">Meet the dedicated team behind our vision.</p>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-20">

        @foreach ($divisions as $division)
            @if ($division->members->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                    <div class="bg-gray-50 px-8 py-6 border-b border-gray-100 flex items-center space-x-4">
                        @if ($division->logo)
                            <img src="{{ asset('storage/' . $division->logo) }}"
                                class="h-12 w-12 rounded-full object-cover shadow-sm">
                        @else
                            <div
                                class="h-12 w-12 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center font-bold text-xl">
                                {{ substr($division->name, 0, 1) }}
                            </div>
                        @endif
                        <h2 class="text-2xl font-bold text-gray-900">{{ $division->name }}</h2>
                    </div>

                    <div class="p-8">
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                            @foreach ($division->members as $member)
                                <div class="flex flex-col items-center text-center group">

                                    <div class="relative w-32 h-32 mb-4">
                                        <div
                                            class="absolute inset-0 bg-primary-100 rounded-full transform group-hover:scale-105 transition duration-300">
                                        </div>
                                        @if ($member->photo)
                                            <img src="{{ asset('storage/' . $member->photo) }}"
                                                class="relative w-32 h-32 rounded-full object-cover border-4 border-white shadow-md group-hover:shadow-lg transition">
                                        @else
                                            <div
                                                class="relative w-32 h-32 rounded-full bg-gray-200 border-4 border-white flex items-center justify-center text-gray-400 shadow-md">
                                                <svg class="w-12 h-12" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                    </path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <h3 class="text-lg font-bold text-gray-900">{{ $member->name }}</h3>
                                    <p class="text-sm text-primary-600 font-medium uppercase tracking-wide">
                                        {{ $member->position }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endforeach

        @if ($divisions->isEmpty())
            <div class="text-center py-20">
                <p class="text-gray-500 text-lg">Structure data is currently being updated.</p>
            </div>
        @endif

    </div>

</x-layouts.app>
