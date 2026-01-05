<x-admin>
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6">Edit Slide</h2>

        <form action="{{ route('sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Current Image</label>
                <img src="{{ asset($slider->image) }}" class="w-full h-48 object-cover rounded-lg border">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Change Image (Optional)</label>
                <input type="file" name="image"
                    class="block w-full text-sm text-gray-500
                  file:mr-4 file:py-2 file:px-4
                  file:rounded-full file:border-0
                  file:text-sm file:font-semibold
                  file:bg-primary-50 file:text-primary-700
                  hover:file:bg-primary-100" />
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Overlay Title</label>
                <input type="text" name="title" value="{{ $slider->title }}"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-200">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Order</label>
                    <input type="number" name="order" value="{{ $slider->order }}"
                        class="w-full border-gray-300 rounded-md shadow-sm">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                    <select name="is_active" class="w-full border-gray-300 rounded-md shadow-sm">
                        <option value="1" {{ $slider->is_active ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$slider->is_active ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="bg-primary-600 text-white px-6 py-2 rounded hover:bg-primary-700 transition">
                    Update Slide
                </button>
            </div>
        </form>
    </div>
</x-admin>
