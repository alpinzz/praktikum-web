<x-admin>
    {{-- {{ dd('VIEW LOADED') }} --}}

    <h2 class="text-2xl font-bold text-gray-800 mb-6">Manage Divisions</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($divisions as $division)
            <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center text-center">
                <div
                    class="h-20 w-20 bg-gray-100 rounded-full flex items-center justify-center mb-4 overflow-hidden border">
                    @if ($division->logo)
                        <img src="{{ asset('storage/' . $division->logo) }}" class="h-full w-full object-cover">
                    @else
                        <span class="text-gray-400 text-xs">No Logo</span>
                    @endif
                </div>
                <h3 class="text-lg font-bold text-gray-900">{{ $division->name }}</h3>
                <a href="{{ route('divisions.edit', $division->id) }}"
                    class="mt-4 text-primary-600 hover:text-primary-800 font-semibold text-sm">
                    Manage Details &rarr;
                </a>
            </div>
        @endforeach
    </div>
</x-admin>
