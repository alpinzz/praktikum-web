{{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}" x-data="{ selectedRole: {{ old('role_id', 2) }} }">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="role_id" :value="__('Role')" />
            <select name="role_id" id="role_id" x-model.number="selectedRole"
                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-400">
                @foreach ($roles as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
            @error('role_id')
                <p class="text-sm text-red-600 mt-1"{{ $message }}></p>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="mt-4" x-show="{ selectedRole === 1 }">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>



        <div class="mt-4" x-show="selectedRole === 2">
            <x-input-label for="division_id" :value="__('Nama Bidang')" />
            <select name="division_id" id="division_id"
                class="block w-full border-gray-300 rounded-md focus:border-primary-500 focus:ring-primary-500">
                <option value="">-- Pilih Bidang --</option>
                @foreach ($divisions as $division)
                    <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>
                        {{ $division->name }}</option>
                @endforeach
            </select>
            @error('division_id')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-hidden focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}

<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" x-data="{ selectedRole: {{ old('role_id', 2) }} }">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="role_id" :value="__('Role')" />
            <select name="role_id" id="role_id" x-model.number="selectedRole"
                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-400">
                @foreach ($roles as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
            @error('role_id')
                <p class="text-sm text-red-600 mt-1"{{ $message }}></p>
            @enderror
        </div>

        <div class="mt-4" x-show="selectedRole === 1"> <x-input-label for="email" :value="__('Email (Wajib untuk Admin)')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                autocomplete="username" /> <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>


        <div class="mt-4" x-show="selectedRole === 2">
            <x-input-label for="division_id" :value="__('Nama Bidang')" />
            <select name="division_id" id="division_id"
                class="block w-full border-gray-300 rounded-md focus:border-primary-500 focus:ring-primary-500">
                <option value="">-- Pilih Bidang --</option>
                @foreach ($divisions as $division)
                    <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>
                        {{ $division->name }}</option>
                @endforeach
            </select>
            @error('division_id')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-hidden focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
