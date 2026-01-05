<x-admin>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Inbox Messages</h2>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sender</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Message</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($messages as $msg)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900">{{ $msg->name }}</div>
                                <div class="text-xs text-gray-500">{{ $msg->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-700 max-w-lg truncate">{{ $msg->message }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $msg->created_at->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('messages.destroy', $msg->id) }}" method="POST"
                                    onsubmit="return confirm('Delete message?');">
                                    @csrf @method('DELETE')
                                    <button
                                        class="text-red-600 hover:text-red-900 text-xs font-bold uppercase">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $messages->links() }}</div>
    </div>
</x-admin>
