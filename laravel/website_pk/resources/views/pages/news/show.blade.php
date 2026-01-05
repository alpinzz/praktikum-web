<x-layouts.app>

    @section('title', $newsItem->title)
    @section('meta_description', Str::limit(strip_tags($newsItem->content), 160))
    @section('og_title', $newsItem->title)
    @section('og_description', Str::limit(strip_tags($newsItem->content), 160))
    @section('og_image', asset($newsItem->image))

    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-12">

                <div class="lg:col-span-3">
                    <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                        <div class="h-[400px] w-full overflow-hidden relative">
                            <img src="{{ asset($newsItem->image) }}" alt="{{ $newsItem->title }}"
                                class="w-full h-full object-cover">
                            <div
                                class="absolute bottom-0 left-0 bg-gradient-to-t from-black/80 to-transparent p-8 w-full">
                                <span
                                    class="bg-primary-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                                    {{ $newsItem->category->name }}
                                </span>
                            </div>
                        </div>

                        <div class="p-8 md:p-12">
                            <div
                                class="flex items-center text-sm text-gray-500 mb-6 space-x-4 border-b border-gray-100 pb-6">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                    {{ $newsItem->user->name }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    {{ $newsItem->created_at->format('F d, Y') }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                    {{ $newsItem->views }} views
                                </div>
                            </div>

                            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-8 leading-tight">
                                {{ $newsItem->title }}
                            </h1>

                            <div class="prose prose-lg prose-red max-w-none text-gray-700">
                                {!! nl2br(e($newsItem->content)) !!}
                            </div>

                            <div class="mt-12 pt-8 border-t border-gray-100">
                                <h4 class="font-bold text-gray-900 mb-4">Share this post:</h4>
                                <div class="mt-12 pt-8 border-t border-gray-100">
                                    <h4 class="font-bold text-gray-900 mb-4">Share this post:</h4>
                                    <x-social-share :url="url()->current()" :title="$newsItem->title" />
                                </div>
                            </div>

                        </div>
                    </article>
                </div>

                <div class="lg:col-span-1">
                    <x-news-sidebar :categories="$categories" :recentNews="$recentNews" />
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
