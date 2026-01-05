<x-admin>
    {{-- Judul Halaman Admin --}}
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Home Page: About Section') }}
        </h2>
    </x-slot> --}}

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                        role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('settings.home-about.update') }}" enctype="multipart/form-data">
                    @csrf
                    {{-- Karena action update di Controller menggunakan PUT/PATCH secara konvensional, tambahkan method ini. --}}
                    @method('PATCH')

                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Konten Bagian "Who We Are"</h3>

                    <div class="mb-4">
                        <label for="home_about_title" class="block font-medium text-sm text-gray-700">Judul Kecil (Who
                            We Are)</label>
                        <input type="text" name="home_about_title" id="home_about_title"
                            value="{{ old('home_about_title', $settings['home_about_title']) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required maxlength="100" />
                        @error('home_about_title')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="home_about_headline" class="block font-medium text-sm text-gray-700">Headline
                            (Misal: Moving Forward...)</label>
                        <input type="text" name="home_about_headline" id="home_about_headline"
                            value="{{ old('home_about_headline', $settings['home_about_headline']) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required maxlength="255" />
                        @error('home_about_headline')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="home_about_content" class="block font-medium text-sm text-gray-700">Isi Konten
                            (Paragraph)</label>
                        <textarea name="home_about_content" id="home_about_content" rows="6"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('home_about_content', $settings['home_about_content']) }}</textarea>
                        @error('home_about_content')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="home_about_image_file" class="block font-medium text-sm text-gray-700">Upload Gambar
                            (Rekomendasi: Max 2MB)</label>

                        <input type="file" name="home_about_image_file" id="home_about_image_file"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
                            accept="image/*" />

                        @error('home_about_image_file')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                        {{-- Pratinjau Gambar Saat Ini --}}
                        @if ($settings['home_about_image_url'])
                            <p class="mt-4 text-xs font-semibold text-gray-500">Gambar Saat Ini:</p>
                            {{-- Menggunakan asset() atau url() tergantung setup storage Anda --}}
                            <img src="{{ Storage::url($settings['home_about_image_url']) }}" alt="Current Image"
                                class="mt-1 max-h-32 object-cover rounded-md shadow border border-gray-200">
                            <p class="mt-1 text-xs text-gray-400">Path: {{ $settings['home_about_image_url'] }}</p>
                        @endif
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Save Settings') }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-admin>
