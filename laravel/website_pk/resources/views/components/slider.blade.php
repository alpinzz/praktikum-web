@props(['slides'])

<div x-data="{ activeSlide: 0, slides: {{ json_encode($slides) }}, timer: null }" x-init="timer = setInterval(() => { activeSlide = activeSlide === slides.length - 1 ? 0 : activeSlide + 1 }, 5000)"
    class="relative w-full h-64 sm:h-96 md:h-[500px] overflow-hidden bg-gray-900">

    <template x-for="(slide, index) in slides" :key="index">
        <div x-show="activeSlide === index" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 scale-105" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-700" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-105" class="absolute inset-0 w-full h-full">

            <img :src="slide.image" class="w-full h-full object-cover opacity-60">

            <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-center px-4">
                    <h1 class="text-4xl md:text-6xl font-bold text-white tracking-tight drop-shadow-lg"
                        x-text="slide.title"></h1>
                </div>
            </div>
        </div>
    </template>

    <div class="absolute bottom-5 left-0 right-0 flex justify-center space-x-2">
        <template x-for="(slide, index) in slides" :key="index">
            <button
                @click="activeSlide = index; clearInterval(timer); timer = setInterval(() => { activeSlide = activeSlide === slides.length - 1 ? 0 : activeSlide + 1 }, 5000)"
                :class="activeSlide === index ? 'bg-primary-600 w-8' : 'bg-white/50 w-3 hover:bg-white'"
                class="h-1.5 rounded-full transition-all duration-300"></button>
        </template>
    </div>
</div>
