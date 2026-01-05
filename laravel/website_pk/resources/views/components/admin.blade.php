<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-primary-900 text-white flex flex-col">
            <div class="p-6 text-2xl font-bold tracking-tighter">ADMIN</div>
            {{-- <nav class="flex-1 px-2 space-y-1">
                <a href="{{ route('organization-members.index') }}"
                    class="block px-4 py-2 rounded hover:bg-primary-800">Organization</a>

                <div class="mt-4 text-xs font-semibold text-gray-400 uppercase tracking-wider pl-4">Content
                </div>

                @if (auth()->user()->isAdmin())
                    <a href="{{ route('sliders.index') }}"
                        class="block px-4 py-2 rounded hover:bg-primary-800 {{ request()->routeIs('sliders.*') ? 'bg-primary-800' : '' }}">
                        Sliders
                    </a>
                    <a href="{{ route('galleries.index') }}"
                        class="block px-4 py-2 rounded hover:bg-primary-800 {{ request()->routeIs('galleries.*') ? 'bg-primary-800' : '' }}">
                        Gallery
                    </a>
                    <a href="{{ route('messages.index') }}"
                        class="block px-4 py-2 rounded hover:bg-primary-800 {{ request()->routeIs('messages.*') ? 'bg-primary-800' : '' }}">
                        Messages
                    </a>

                    <a href="{{ route('divisions.index') }}"
                        class="block px-4 py-2 rounded hover:bg-primary-800">Divisions</a>
                    <a href="{{ route('settings.edit') }}"
                        class="block px-4 py-2 rounded hover:bg-primary-800">Settings</a>
                    <a href="{{ route('categories.index') }}"
                        class="block px-4 py-2 rounded hover:bg-primary-800">Catories</a>
                @endif

                <a href="{{ route('news.index') }}"
                    class="block px-4 py-2 rounded hover:bg-primary-800 {{ request()->routeIs('News.*') ? 'bg-primary-800' : '' }}">News</a>



                @if (auth()->user()->isAuthor())
                    <a href="{{ route('divisions.index') }}"
                        class="block px-4 py-2 rounded hover:bg-primary-800">Profile</a>
                @endif
            </nav> --}}

            <div class="mt-auto p-4 border-t border-primary-800">
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center text-primary-200 hover:text-white transition">
                    <div
                        class="flex-shrink-0 h-8 w-8 rounded-full bg-primary-700 flex items-center justify-center font-bold">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-primary-300">Edit Profile</p>
                    </div>
                </a>
            </div>


            <nav class="flex-1 px-4 space-y-2 mt-6">

                <a href="{{ route('dashboard') }}"
                    class="flex items-center px-4 py-2.5 rounded transition {{ request()->routeIs('dashboard') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                    <span class="mr-3">📊</span> Dashboard
                </a>



                <div class="pt-4 pb-2 text-xs font-semibold text-primary-300 uppercase tracking-wider">Content</div>

                <a href="{{ route('news.index') }}"
                    class="flex items-center px-4 py-2.5 rounded transition {{ request()->routeIs('news.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                    <span class="mr-3">📰</span> News
                </a>

                <a href="{{ route('organization-members.index') }}"
                    class="flex items-center px-4 py-2.5 rounded transition {{ request()->routeIs('organization-members.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                    <span class="mr-3">👥</span> Organization
                </a>

                @if (auth()->user()->isAdmin())
                    <div class="pt-4 pb-2 text-xs font-semibold text-primary-300 uppercase tracking-wider">
                        Administration</div>

                    <a href="{{ route('sliders.index') }}"
                        class="flex items-center px-4 py-2.5 rounded transition {{ request()->routeIs('sliders.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                        <span class="mr-3">🖼️</span> Sliders
                    </a>

                    <a href="{{ route('galleries.index') }}"
                        class="flex items-center px-4 py-2.5 rounded transition {{ request()->routeIs('galleries.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                        <span class="mr-3">📷</span> Gallery
                    </a>

                    <a href="{{ route('divisions.index') }}"
                        class="flex items-center px-4 py-2.5 rounded transition {{ request()->routeIs('divisions.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                        <span class="mr-3">🏢</span> Divisions
                    </a>

                    <a href="{{ route('categories.index') }}"
                        class="flex items-center px-4 py-2.5 rounded transition {{ request()->routeIs('categories.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                        <span class="mr-3">🏷️</span> Categories
                    </a>

                    <a href="{{ route('authors.pending') }}"
                        class="flex items-center px-4 py-2.5 rounded transition hover:bg-primary-800 text-primary-100">
                        <span class="mr-3">⏳</span> Persetujuan Author
                    </a>

                    <a href="{{ route('messages.index') }}"
                        class="flex items-center px-4 py-2.5 rounded transition {{ request()->routeIs('messages.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                        <span class="mr-3">✉️</span> Messages
                    </a>

                    <a href="{{ route('settings.edit') }}"
                        class="flex items-center px-4 py-2.5 rounded transition {{ request()->routeIs('settings.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                        <span class="mr-3">⚙️</span> Settings
                    </a>
                    <a href="{{ route('settings.home-about.edit') }}"
                        class="flex items-center px-4 py-2.5 rounded transition {{ request()->routeIs('settings.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                        <span class="mr-3">⚙️</span> About Us
                    </a>
                    <a href="{{ route('settings.vision-mission.edit') }}"
                        class="flex items-center px-4 py-2.5 rounded transition {{ request()->routeIs('settings.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                        <span class="mr-3">⚙️</span> About Us
                    </a>
                @endif

                @if (auth()->user()->isAuthor())
                    <div class="pt-4 pb-2 text-xs font-semibold text-primary-300 uppercase tracking-wider">My Division
                    </div>
                    <a href="{{ route('divisions.index') }}"
                        class="flex items-center px-4 py-2.5 rounded transition {{ request()->routeIs('divisions.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                        <span class="mr-3">📝</span> Edit Profile
                    </a>
                @endif

            </nav>

            <div class="p-4 border-t border-primary-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-primary-200 hover:text-white cursor-pointer">Log
                        Out</button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-8">
            {{ $slot }}
        </main>
    </div>

    @stack('scripts')
</body>

</html>
