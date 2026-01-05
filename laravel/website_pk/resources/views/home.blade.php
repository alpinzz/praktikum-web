<x-layouts.app>

    <section>
        <x-slider :slides="$sliders" />
    </section>

    {{-- <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="relative">
                    <div class="absolute -top-4 -left-4 w-full h-full bg-primary-100 rounded-2xl"></div>
                    <img src="https://images.unsplash.com/photo-1531545514256-b1400bc00f31?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                        alt="About Us" class="relative rounded-2xl shadow-lg w-full object-cover h-[400px]">
                </div>

                <div>
                    <h2 class="text-primary-600 font-bold tracking-wide uppercase text-sm mb-2">Who We Are</h2>
                    <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6 tracking-tight">
                        Moving Forward with <span class="text-primary-600">Integrity</span> & Purpose
                    </h3>
                    <p class="text-gray-600 text-lg leading-relaxed mb-6">
                        We are a dedicated organization committed to fostering leadership, community service, and
                        structural excellence.
                        Our vision is to empower individuals to create meaningful impact in society through
                        collaborative efforts and structured development.
                    </p>

                    <a href="{{ route('about') }}"
                        class="inline-flex items-center text-primary-600 font-bold hover:text-primary-800 transition">
                        Learn More About Our Vision <span aria-hidden="true" class="ml-2">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section> --}}

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="relative">
                    <div class="absolute -top-4 -left-4 w-full h-full bg-primary-100 rounded-2xl"></div>

                    {{-- GAMBAR DINAMIS --}}
                    <img src="{{ $settings['about_image'] ? Storage::url($settings['about_image']) : 'https://via.placeholder.com/1000x400' }}"
                        alt="About Us" class="relative rounded-2xl shadow-lg w-full object-cover h-[400px]">
                </div>

                <div>
                    {{-- JUDUL KECIL DINAMIS --}}
                    <h2 class="text-primary-600 font-bold tracking-wide uppercase text-sm mb-2">
                        {{ $settings['about_title'] }}
                    </h2>

                    {{-- HEADLINE DINAMIS --}}
                    <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6 tracking-tight">
                        {{ Str::before($settings['about_headline'], ' <span') }}
                        <span class="text-primary-600">{{ Str::after($settings['about_headline'], '</span>') }}</span>
                        {{-- CATATAN: Jika Anda memasukkan <span> di Admin, gunakan {!! $settings['about_headline'] !!} --}}
                    </h3>

                    {{-- KONTEN UTAMA DINAMIS --}}
                    <p class="text-gray-600 text-lg leading-relaxed mb-6">
                        {{ $settings['about_content'] }}
                    </p>

                    <a href="{{ route('about') }}"
                        class="inline-flex items-center text-primary-600 font-bold hover:text-primary-800 transition">
                        Learn More About Our Vision <span aria-hidden="true" class="ml-2">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-title title="Latest News" subtitle="Updates & Activities" />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                @forelse($latestNews as $news)
                    <x-card-news :image="asset($news->image)" :category="$news->category->name" :date="$news->created_at->format('M d, Y')" :title="$news->title"
                        :author="$news->user->name" :slug="$news->slug" />
                @empty
                    <div class="col-span-3 text-center py-10 text-gray-500">
                        No news updates available yet.
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('news.index') }}"
                    class="inline-block px-8 py-3 border border-primary-600 text-primary-600 font-semibold rounded-full hover:bg-primary-600 hover:text-white transition duration-300">
                    View All News
                </a>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-title title="Our Leadership" subtitle="Daily Board (BPH)" />

            <div class="flex flex-col items-center space-y-12">

                @if ($bphMembers->count() > 0)
                    @php $chairperson = $bphMembers->first(); @endphp
                    <div class="flex flex-col items-center group">
                        <div
                            class="w-48 h-48 rounded-full overflow-hidden border-4 border-primary-100 shadow-xl mb-4 relative group-hover:border-primary-500 transition duration-300">
                            <img src="{{ asset('storage/' . $chairperson->photo) }}" alt="{{ $chairperson->name }}"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                        </div>
                        <h4 class="text-xl font-bold text-gray-900">{{ $chairperson->name }}</h4>
                        <p class="text-primary-600 font-medium">{{ $chairperson->position }}</p>
                    </div>

                    @if ($bphMembers->count() > 1)
                        <div
                            class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 md:gap-12 w-full max-w-4xl pt-8 border-t border-gray-100">
                            @foreach ($bphMembers->skip(1) as $member)
                                <div class="flex flex-col items-center text-center group">
                                    <div
                                        class="w-32 h-32 rounded-full overflow-hidden border-2 border-gray-100 shadow-md mb-3 group-hover:border-primary-400 transition">
                                        @if ($member->photo)
                                            <img src="{{ asset('storage/' . $member->photo) }}"
                                                class="w-full h-full object-cover transform group-hover:scale-110 transition">
                                        @else
                                            <div
                                                class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                                No Photo</div>
                                        @endif
                                    </div>
                                    <h5 class="text-lg font-bold text-gray-900">{{ $member->name }}</h5>
                                    <p class="text-sm text-gray-500 uppercase tracking-wide">{{ $member->position }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    <p class="text-gray-500">Structure data is being updated.</p>
                @endif
            </div>
        </div>
    </section>

    <section class="py-20 bg-primary-900 text-white">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-8">Organization Profile</h2>
            <div class="relative pb-[56.25%] h-0 overflow-hidden rounded-xl shadow-2xl border border-primary-700">
                <iframe class="absolute top-0 left-0 w-full h-full" src="{{ $profileVideo }}" title="Profile Video"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </section>

</x-layouts.app>
