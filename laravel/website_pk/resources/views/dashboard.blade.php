<x-admin>
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">
            Welcome back, <span class="text-primary-600">{{ auth()->user()->name }}</span>!
        </h2>
        <p class="text-gray-500">Here is what's happening in your organization today.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-primary-600 flex items-center">
            <div class="p-3 rounded-full bg-primary-50 text-primary-600 mr-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Total News</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['news'] ?? 0 }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500 flex items-center">
            <div class="p-3 rounded-full bg-blue-50 text-blue-600 mr-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Team Members</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['members'] ?? 0 }}</p>
            </div>
        </div>

        @if (auth()->user()->isAdmin())
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500 flex items-center">
                <div class="p-3 rounded-full bg-green-50 text-green-600 mr-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">System Users</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['users'] ?? 0 }}</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-orange-500 flex items-center">
                <div class="p-3 rounded-full bg-orange-50 text-orange-600 mr-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Unread Messages</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['messages'] ?? 0 }}</p>
                </div>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-gray-700">Recent News</h3>
                <a href="{{ route('news.index') }}" class="text-xs text-primary-600 font-semibold hover:underline">View
                    All</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentNews as $item)
                    <div class="px-6 py-3 flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="{{ asset($item->image) }}" class="w-10 h-10 rounded object-cover mr-3">
                            <div>
                                <p class="text-sm font-medium text-gray-900 truncate w-48">{{ $item->title }}</p>
                                <p class="text-xs text-gray-500">{{ $item->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span
                            class="text-xs px-2 py-1 rounded-full {{ $item->is_published ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $item->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </div>
                @empty
                    <p class="px-6 py-4 text-sm text-gray-500">No news posted yet.</p>
                @endforelse
            </div>
        </div>

        @if (auth()->user()->isAdmin())
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-700">Recent Messages</h3>
                    <a href="{{ route('messages.index') }}"
                        class="text-xs text-primary-600 font-semibold hover:underline">View All</a>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($recentMessages ?? [] as $msg)
                        <div class="px-6 py-3">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">{{ $msg->name }}</p>
                                    <p class="text-xs text-gray-500 truncate w-64">{{ $msg->message }}</p>
                                </div>
                                <span class="text-xs text-gray-400">{{ $msg->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="px-6 py-4 text-sm text-gray-500">No messages yet.</p>
                    @endforelse
                </div>
            </div>
        @endif

    </div>
</x-admin>
