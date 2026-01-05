<div class="mission-item flex items-center space-x-3" data-index="{{ $index }}">
    <input type="text" name="mission_items[{{ $index }}]" value="{{ $value }}"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Masukkan poin misi" required
        maxlength="255" />
    <button type="button" class="remove-mission-item text-red-600 hover:text-red-800 text-sm font-semibold p-2">
        Hapus
    </button>
</div>
