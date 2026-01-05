<x-admin>
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold">Edit Division: <span class="text-primary-600">{{ $division->name }}</span></h2>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('divisions.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">Back to
                    List</a>
            @endif
        </div>

        <form action="{{ route('divisions.update', $division->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-6 flex justify-center">
                @if ($division->logo)
                    <img src="{{ asset('storage/' . $division->logo) }}"
                        class="h-32 w-32 object-cover rounded-full border-4 border-primary-50">
                @else
                    <div
                        class="h-32 w-32 bg-gray-100 rounded-full flex items-center justify-center border-4 border-gray-50">
                        <span class="text-gray-400">No Logo</span>
                    </div>
                @endif
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Division Logo</label>
                <input type="file" name="logo"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100" />
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Description (Profile)</label>
                <textarea name="description" rows="5"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500">{{ $division->description }}</textarea>
                <p class="text-xs text-gray-500 mt-1">This text will appear on the About Us page.</p>
            </div>

            <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded hover:bg-primary-700 transition">
                Update Division
            </button>
        </form>
    </div>
</x-admin>
