<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <!-- Container -->
        <div class="w-full max-w-screen-xl bg-white shadow-lg rounded-lg overflow-hidden flex">
            <!-- Left Section - Illustration -->
            <div class="w-1/2 bg-teal-50 p-12 flex flex-col justify-center items-center">
                <h1 class="text-3xl font-bold text-teal-800 mb-4">Mari kita mulai!</h1>
                <img 
                    src="{{ asset('img/welcome-illustration.png') }}" 
                    alt="Illustration" 
                    class="w-full h-full object-cover" 
                    style="object-fit: cover; width: 100%; height: 100%;">
                />
            </div>

            <!-- Right Section - Form -->
            <div class="w-1/2 p-12">
                <h2 class="text-2xl font-semibold text-teal-800 mb-8">Daftar</h2>
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nama -->
                    <div class="mb-4">
                        <x-input-label for="name" :value="__('Nama')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="mb-4">
                        <x-input-label for="jenis_kelamin" :value="__('Jenis Kelamin')" />
                        <select id="jenis_kelamin" name="jenis_kelamin" class="block mt-1 w-full border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
                    </div>

                    <!-- No HP -->
                    <div class="mb-4">
                        <x-input-label for="no_hp" :value="__('Nomor HP')" />
                        <x-text-input id="no_hp" class="block mt-1 w-full" type="text" name="no_hp" :value="old('no_hp')" required />
                        <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
                        <p class="text-sm text-gray-500 mt-1">Harus berupa kombinasi minimal 8 huruf, angka, dan simbol.</p>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-teal-500 text-white py-2 rounded-lg hover:bg-teal-600 transition-colors">
                        Daftar
                    </button>
                </form>

                <!-- Divider -->
                <div class="mt-6 text-center relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative">
                        <span class="px-4 text-sm text-gray-500 bg-white">Atau</span>
                    </div>
                </div>

                <!-- Login Link -->
                <div class="mt-6 text-center text-sm">
                    <span class="text-gray-600">Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="text-teal-600 hover:text-teal-500 ml-1">
                        Masuk
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
