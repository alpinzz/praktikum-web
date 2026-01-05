<x-admin>
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6">Write News</h2>

        <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-3 gap-6">
                <div class="col-span-2 space-y-6">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                        <input type="text" name="title"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Content</label>
                        <textarea name="content" rows="15" class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500"
                            required></textarea>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Category</label>
                        <select name="category_id" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Featured Image</label>
                        <input type="file" name="image"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100"
                            required />
                        <p class="text-xs text-gray-500 mt-2">Required. Max 2MB.</p>
                    </div>

                    <div class="pt-6 border-t">
                        <button type="submit"
                            class="w-full bg-primary-600 text-white py-3 rounded hover:bg-primary-700 transition font-bold">
                            Publish News
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-admin>
