@extends('templates.layout')

@section('container')
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <!-- Container -->
        <div class="w-full max-w-screen-xl bg-white shadow-lg rounded-lg overflow-hidden flex">
            <!-- Left Section - Illustration -->
            <div class="w-1/2 bg-teal-50 p-12 flex flex-col justify-center items-center">
                <h1 class="text-3xl font-bold text-teal-800 mb-4">Mari kita mulai!</h1>
                <img 
                    src="{{ asset('img/welcome-illustration.png') }}" 
                    alt="Illustration" 
                    class="w-80 h-auto"
                />
            </div>

            <!-- Right Section - Form -->
            <div class="w-1/2 p-12">
                <h2 class="text-2xl font-semibold text-teal-800 mb-8">Daftar</h2>
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nama -->
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                        <input id="name" class="block mt-1 w-full rounded-md border-gray-300" type="text" name="name" value="{{ old('name') }}" required autofocus />
                        @error('name')
                            <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="mb-4">
                        <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="block mt-1 w-full border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- No HP -->
                    <div class="mb-4">
                        <label for="no_hp" class="block text-sm font-medium text-gray-700">Nomor HP</label>
                        <input id="no_hp" class="block mt-1 w-full rounded-md border-gray-300" type="text" name="no_hp" value="{{ old('no_hp') }}" required />
                        @error('no_hp')
                            <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input id="email" class="block mt-1 w-full rounded-md border-gray-300" type="email" name="email" value="{{ old('email') }}" required />
                        @error('email')
                            <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input id="password" class="block mt-1 w-full rounded-md border-gray-300" type="password" name="password" required />
                        <p class="text-sm text-gray-500 mt-1">Harus berupa kombinasi minimal 8 huruf, angka, dan simbol.</p>
                        @error('password')
                            <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
                        @enderror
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
@endsection
