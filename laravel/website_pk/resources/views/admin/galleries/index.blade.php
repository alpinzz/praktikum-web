<x-admin>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Photo Gallery</h2>
        <a href="{{ route('galleries.create') }}"
            class="bg-primary-600 text-white px-4 py-2 rounded hover:bg-primary-700 transition">
            + Upload Photo
        </a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach ($galleries as $photo)
                <div class="relative group rounded-lg overflow-hidden border border-gray-200">
                    <img src="{{ asset($photo->image) }}" class="w-full h-40 object-cover">

                    <div
                        class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center space-x-2">
                        <form action="{{ route('galleries.destroy', $photo->id) }}" method="POST"
                            onsubmit="return confirm('Delete this photo?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white p-2 rounded-full hover:bg-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                            </button>
                        </form>
                    </div>

                    @if ($photo->caption)
                        <div class="absolute bottom-0 left-0 right-0 bg-white/90 p-2 text-xs truncate">
                            {{ $photo->caption }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $galleries->links() }}</div>
    </div>
</x-admin>
