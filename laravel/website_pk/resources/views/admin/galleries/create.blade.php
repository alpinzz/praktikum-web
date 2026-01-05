<x-admin>
    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6">Upload Photo</h2>

        <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Select Image</label>
                <input type="file" name="image" required
                    class="block w-full text-sm text-gray-500
                  file:mr-4 file:py-2 file:px-4
                  file:rounded-full file:border-0
                  file:text-sm file:font-semibold
                  file:bg-primary-50 file:text-primary-700
                  hover:file:bg-primary-100" />
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Caption (Optional)</label>
                <input type="text" name="caption"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500">
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="bg-primary-600 text-white px-6 py-2 rounded hover:bg-primary-700 transition">
                    Upload
                </button>
            </div>
        </form>
    </div>
</x-admin>
