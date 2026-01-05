<x-admin>
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6">General Settings</h2>

        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Organization Name</label>
                <input type="text" name="site_name" value="{{ \App\Models\Setting::get('site_name') }}"
                    class="w-full border-gray-300 rounded-md shadow-sm">
            </div>

            @if (\App\Models\Setting::get('organization_logo'))
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Current Logo</label>
                    <img src="{{ asset('storage/' . \App\Models\Setting::get('organization_logo')) }}"
                        class="h-20 object-contain border p-2 rounded">
                </div>
            @endif

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Update Main Logo</label>
                <input type="file" name="organization_logo"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100" />
            </div>

            <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded hover:bg-primary-700 transition">
                Save Settings
            </button>
        </form>
    </div>
</x-admin>
