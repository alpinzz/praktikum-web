<x-admin>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Vision & Mission') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                        role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('settings.vision-mission.update') }}">
                    @csrf
                    @method('PATCH')

                    <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Our Vision (V)</h3>

                    <div class="mb-6">
                        <label for="vision_content" class="block font-medium text-sm text-gray-700">Isi Visi
                            (Paragraf)</label>
                        <textarea name="vision_content" id="vision_content" rows="4"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('vision_content', $settings['vision_content']) }}</textarea>
                        @error('vision_content')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Our Mission (M)</h3>

                    <div id="mission-items-container" class="space-y-4 mb-6">
                        @php
                            $missionItems = $settings['mission_items'];
                        @endphp

                        {{-- Looping untuk menampilkan input field --}}
                        @foreach ($missionItems as $index => $item)
                            {{-- Jika Anda menggunakan partials, panggil seperti ini: --}}
                            @include('admin.settings.partials.mission-item', [
                                'value' => old("mission_items.$index", $item),
                                'index' => $loop->index, // Gunakan $loop->index sebagai indeks yang dinamis
                            ])
                        @endforeach
                    </div>

                    <button type="button" id="add-mission-item"
                        class="inline-flex items-center px-4 py-2 bg-gray-200 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 transition ease-in-out duration-150">
                        + Tambah Poin Misi
                    </button>

                    <div class="flex justify-end mt-8">
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Save Vision & Mission') }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- Script JS untuk Logika Dinamis --}}
    {{-- @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const container = document.getElementById('mission-items-container');
                const addButton = document.getElementById('add-mission-item');
                let itemIndex = container.children.length;

                // Template untuk item misi baru
                const itemTemplate = (index, value = '') => `
                <div class="mission-item flex items-center space-x-3" data-index="${index}">
                    <input type="text" name="mission_items[${index}]" value="${value}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                           placeholder="Masukkan poin misi baru" required maxlength="255" />
                    <button type="button" class="remove-mission-item text-red-600 hover:text-red-800 text-sm font-semibold p-2">
                        Hapus
                    </button>
                </div>
            `;

                // Fungsi untuk menambahkan item
                addButton.addEventListener('click', function() {
                    const newItem = document.createElement('div');
                    newItem.innerHTML = itemTemplate(itemIndex++);
                    container.appendChild(newItem.firstChild);
                });

                // Fungsi untuk menghapus item
                container.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remove-mission-item')) {
                        // Pastikan setidaknya ada satu item yang tersisa
                        if (container.children.length > 1) {
                            e.target.closest('.mission-item').remove();
                        } else {
                            alert('Minimal harus ada satu poin Misi.');
                        }

                    }
                });

                // Inisialisasi: Hapus tombol Hapus jika hanya ada satu item saat dimuat
                if (container.children.length === 1) {
                    container.querySelector('.remove-mission-item').style.display = 'none';
                }
                // (Note: Dalam implementasi penuh, Anda mungkin perlu mengatur ulang indeks saat menghapus)
            });
        </script>
    @endpush --}}

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // --- DEBUGGING: Langkah 1 ---
                console.log("Script Visi & Misi berjalan.");

                const container = document.getElementById('mission-items-container');
                const addButton = document.getElementById('add-mission-item');

                // --- DEBUGGING: Langkah 2 (PENTING) ---
                if (!addButton) {
                    console.error("ERROR KRITIS: Tombol dengan ID 'add-mission-item' tidak ditemukan di DOM!");
                    return; // Hentikan eksekusi script jika tombol tidak ditemukan
                }
                // Jika kode sampai sini, berarti tombol sudah ditemukan.
                console.log("Tombol Tambah Misi berhasil ditemukan.");

                // Dapatkan indeks awal dari jumlah item yang ada (gunakan childElementCount untuk kehati-hatian)
                let itemIndex = container.childElementCount;

                // Template HTML untuk item misi baru
                const itemTemplate = (index, value = '') => {
                    return `
                <div class="mission-item flex items-center space-x-3" data-index="${index}">
                    <input type="text" name="mission_items[${index}]" value="${value}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                           placeholder="Masukkan poin misi baru" required maxlength="255" />
                    <button type="button" class="remove-mission-item text-red-600 hover:text-red-800 text-sm font-semibold p-2" title="Hapus">
                        Hapus
                    </button>
                </div>
            `;
                };

                // Fungsi untuk mengupdate visibilitas tombol Hapus
                function updateRemoveButtons() {
                    const items = container.querySelectorAll('.mission-item');
                    if (items.length <= 1) {
                        items.forEach(item => {
                            const removeBtn = item.querySelector('.remove-mission-item');
                            if (removeBtn) removeBtn.style.display = 'none';
                        });
                    } else {
                        items.forEach(item => {
                            const removeBtn = item.querySelector('.remove-mission-item');
                            if (removeBtn) removeBtn.style.display = 'block';
                        });
                    }
                }

                // FUNGSI UNTUK MENAMBAH ITEM
                addButton.addEventListener('click', function() {
                    // --- DEBUGGING: Langkah 3 ---
                    console.log("Tombol Tambah Misi diklik dan fungsi berjalan.");

                    const newItem = document.createElement('div');
                    newItem.innerHTML = itemTemplate(itemIndex++);
                    container.appendChild(newItem.firstChild);
                    updateRemoveButtons();
                });

                // FUNGSI UNTUK MENGHAPUS ITEM
                container.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remove-mission-item')) {
                        if (container.children.length > 1) {
                            e.target.closest('.mission-item').remove();
                            updateRemoveButtons();
                        } else {
                            alert('Minimal harus ada satu poin Misi.');
                        }
                    }
                });

                // Panggil saat pertama kali dimuat
                updateRemoveButtons();
            });
        </script>
    @endpush


</x-admin>

{{-- Catatan: Anda perlu menyertakan file partials.mission-item.blade.php untuk render awal --}}
