@props(['categories', 'recentNews'])

<div class="space-y-8">

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h3 class="font-bold text-gray-900 mb-4">Search</h3>
        <form action="{{ route('article.index') }}" method="GET">
            <div class="flex">
                <input type="text" name="search" placeholder="Search news..."
                    class="w-full rounded-l-md border-gray-300 focus:border-primary-500 focus:ring focus:ring-primary-200">
                <button type="submit" class="bg-primary-600 text-white px-4 rounded-r-md hover:bg-primary-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h3 class="font-bold text-gray-900 mb-4">Categories</h3>
        <ul class="space-y-2">
            @foreach ($categories as $cat)
                <li>
                    <a href="{{ route('article.index', ['category' => $cat->slug]) }}"
                        class="flex justify-between items-center text-gray-600 hover:text-primary-600 transition">
                        <span>{{ $cat->name }}</span>
                        <span
                            class="bg-gray-100 text-gray-500 text-xs px-2 py-1 rounded-full">{{ $cat->news_count }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h3 class="font-bold text-gray-900 mb-4">Recent Updates</h3>
        <div class="space-y-4">
            @foreach ($recentNews as $recent)
                <div class="flex space-x-3">
                    <div class="flex-shrink-0 w-16 h-16 rounded-md overflow-hidden">
                        <img src="{{ asset($recent->image) }}" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 leading-tight">
                            <a href="{{ route('article.show', $recent->slug) }}" class="hover:text-primary-600">
                                {{ Str::limit($recent->title, 40) }}
                            </a>
                        </h4>
                        <p class="text-xs text-gray-500 mt-1">{{ $recent->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>
