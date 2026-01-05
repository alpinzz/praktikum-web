<x-layouts.app>
    <div class="bg-gray-50">
        {{-- <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"> --}}
        <x-section-title title="News & Updates" subtitle="Latest Articles" />

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-12">

            <div class="lg:col-span-3">
                @if ($news->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach ($news as $item)
                            <x-card-news :image="asset($item->image)" :category="$item->category->name" :date="$item->created_at->format('M d, Y')" :title="$item->title"
                                :author="$item->user->name" :slug="$item->slug" />
                        @endforeach
                    </div>
                    <div class="mt-12">
                        {{ $news->links() }}
                    </div>
                @else
                    <div class="bg-white p-8 rounded-lg shadow-sm text-center">
                        <p class="text-gray-500 text-lg">No news found matching your criteria.</p>
                        <a href="{{ route('article.index') }}" class="text-primary-600 font-bold mt-4 inline-block">Clear
                            Filters</a>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-1">
                <x-news-sidebar :categories="$categories" :recentNews="$recentNews" />
            </div>
        </div>
        {{-- </div> --}}
    </div>
</x-layouts.app>
