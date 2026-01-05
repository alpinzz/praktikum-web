<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Pendaftaran Berhasil! Terima kasih telah mendaftar. Sebelum masuk, mohon periksa kotak masuk email Anda untuk menemukan tautan verifikasi.') }}
        <p class="mt-2 font-semibold text-gray-800">
            Anda hanya bisa masuk setelah email diverifikasi.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('Tautan verifikasi baru telah berhasil dikirimkan ke alamat email yang Anda berikan.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Kirim Ulang Email Verifikasi') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit"
                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ __('Kembali ke Halaman Login') }}
            </button>
        </form>
    </div>
</x-guest-layout>
