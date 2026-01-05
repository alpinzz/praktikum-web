<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>{{ config('app.name') }} @hasSection('title')
            - @yield('title')
        @endif
    </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Official website of ' . config('app.name') . '. Leadership, Structure, and News.')">

    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', config('app.name'))">
    <meta property="og:description" content="@yield('og_description', 'Official website of ' . config('app.name'))">
    <meta property="og:image" content="@yield('og_image', asset('images/default-og.jpg'))">

    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('og_title', config('app.name'))">
    <meta property="twitter:description" content="@yield('og_description', 'Official website of ' . config('app.name'))">
    <meta property="twitter:image" content="@yield('og_image', asset('images/default-og.jpg'))">

    @yield('meta')

    <title>{{ config('app.name', 'Organization') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-900">

    <header class="sticky top-0 z-50">
        <x-navbar />
    </header>

    <main class="min-h-screen px-0 sm:px-0">
        {{ $slot }}
    </main>

    <footer>
        <x-footer />
    </footer>

</body>

</html>
