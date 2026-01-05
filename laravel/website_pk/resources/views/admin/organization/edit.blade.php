<x-admin>
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6">Add New Member</h2>

        <form action="{{ route('organization-members.update') }}" method="PUT" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Division</label>
                <select name="division_id"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-200">
                    @foreach ($divisions as $division)
                        <option value="{{ $division->id }}">{{ $division->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Full Name</label>
                <input type="text" name="name"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-200"
                    value="{{ $organizationMember->name }}" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Position</label>
                <input type="text" name="position" placeholder="e.g. Chairperson, Secretary"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-200"
                    value="{{ $organizationMember->position }}" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Photo</label>
                <input type="file" name="photo"
                    class="block w-full text-sm text-gray-500
                  file:mr-4 file:py-2 file:px-4
                  file:rounded-full file:border-0
                  file:text-sm file:font-semibold
                  file:bg-primary-50 file:text-primary-700
                  hover:file:bg-primary-100
                " />
                <p class="text-xs text-gray-500 mt-1">Recommended: Square ratio (1:1), max 2MB.</p>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Display Order</label>
                <input type="number" name="order" value="0" class="w-24 border-gray-300 rounded-md shadow-sm">
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="bg-primary-600 text-white px-6 py-2 rounded hover:bg-primary-700 transition">
                    Save Member
                </button>
            </div>
        </form>
    </div>
</x-admin>
