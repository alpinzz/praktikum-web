<x-layouts.app>

    <div class="bg-primary-900 py-16 text-center text-white">
        <h1 class="text-4xl font-extrabold tracking-tight">Our Gallery</h1>
        <p class="mt-4 text-lg text-primary-200">Moments and memories from our activities.</p>
    </div>

    <div x-data="{ imgModal: false, imgModalSrc: '', imgModalDesc: '' }" @keydown.escape.window="imgModal = false"
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach ($photos as $photo)
                <div class="relative group cursor-pointer overflow-hidden rounded-xl shadow-sm bg-gray-100 h-64"
                    @click="imgModal = true; imgModalSrc = '{{ asset($photo->image) }}'; imgModalDesc = '{{ $photo->caption }}'">

                    <img src="{{ asset($photo->image) }}" alt="{{ $photo->caption }}"
                        class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">

                    <div
                        class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-end p-4">
                        <p class="text-white text-sm font-medium truncate">{{ $photo->caption }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $photos->links() }}
        </div>

        <div x-show="imgModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform scale-90"
            x-transition:enter-end="opacity-100 transform scale-100"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 transform scale-100"
            x-transition:leave-end="opacity-0 transform scale-90"
            class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-black/90 backdrop-blur-sm"
            style="display: none;">
            <div @click.away="imgModal = false"
                class="relative max-w-5xl w-full h-full flex flex-col justify-center items-center">

                <button @click="imgModal = false"
                    class="absolute top-4 right-4 text-white hover:text-gray-300 focus:outline-none z-50">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>

                <img :src="imgModalSrc" class="max-h-[85vh] max-w-full rounded shadow-2xl object-contain">

                <p x-show="imgModalDesc" x-text="imgModalDesc"
                    class="text-white mt-4 text-lg font-medium tracking-wide bg-black/50 px-4 py-2 rounded-full"></p>
            </div>
        </div>

    </div>

</x-layouts.app>
