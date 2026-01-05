<x-admin>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Homepage Sliders</h2>
        <a href="{{ route('sliders.create') }}"
            class="bg-primary-600 text-white px-4 py-2 rounded hover:bg-primary-700 transition">
            + Add Slide
        </a>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($sliders as $slider)
                        <tr>
                            <td class="px-6 py-4">
                                <img src="{{ asset($slider->image) }}"
                                    class="h-16 w-24 object-cover rounded border border-gray-200">
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $slider->title ?? 'No Title' }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $slider->order }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $slider->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $slider->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <a href="{{ route('sliders.edit', $slider->id) }}"
                                    class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                <form action="{{ route('sliders.destroy', $slider->id) }}" method="POST"
                                    class="inline-block" onsubmit="return confirm('Delete this slide?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $sliders->links() }}</div>
    </div>
</x-admin>
