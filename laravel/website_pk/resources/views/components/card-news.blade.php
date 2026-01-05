@props(['image', 'category', 'date', 'title', 'author', 'slug'])

<div
    class="group bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden flex flex-col h-full">
    <div class="relative h-48 overflow-hidden">
        <img src="{{ $image }}" alt="{{ $title }}"
            class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
    </div>

    <div class="p-6 flex flex-col flex-grow">
        <div class="flex items-center text-xs text-gray-500 mb-3 space-x-2">
            <span>{{ $date }}</span>
            <span>&bull;</span>
            <span>{{ $author }}</span>
        </div>

        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary-600 transition">
            <a href="{{ route('article.show', $slug) }}">
                {{ $title }}
            </a>
        </h3>

        <div class="mt-auto pt-4">
            <a href="{{ route('article.show', $slug) }}"
                class="inline-flex items-center text-primary-600 font-semibold hover:text-primary-800 transition">
                Read More
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3">
                    </path>
                </svg>
            </a>
        </div>
    </div>
</div>
