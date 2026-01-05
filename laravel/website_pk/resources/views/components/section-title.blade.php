@props(['title', 'subtitle' => null])

<div class="bg-primary-900 py-16 mb-5 text-center text-white">
    @if ($subtitle)
        <p class="text-white font-semibold tracking-wide uppercase text-sm">{{ $subtitle }}</p>
    @endif
    <h2 class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-white sm:text-4xl">
        {{ $title }}
    </h2>
    <div class="mt-4 w-24 h-1 bg-primary-600 mx-auto rounded-full"></div>
</div>
