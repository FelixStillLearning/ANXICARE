@extends('templates.layout')

@section('container')
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <!-- Main Box -->
        <div class="w-full max-w-screen-2xl h-[1200px] bg-white shadow-lg rounded-lg overflow-hidden flex">
            <!-- Left Section - Login Form -->
            <div class="w-1/2 p-8 flex items-center justify-center">
                
                <div class="w-[400px]">

                    <h2 class="text-2xl font-semibold text-teal-800 mb-8">Masuk</h2>
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email -->
                        <div class="mb-6">
                            <label for="email" class="block text-gray-700 mb-2">Email</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-teal-500" 
                                placeholder="Masukkan email"
                            />
                        </div>

                        <!-- Password -->
                        <div class="mb-2">
                            <label for="password" class="block text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-teal-500" 
                                    placeholder="Masukkan password"
                                />
                                <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">Harus berupa kombinasi minimal 8 huruf, angka, dan simbol.</p>
                        </div>

                        <!-- Remember Me and Forgot Password -->
                        <div class="flex justify-between items-center mb-6">
                            <div class="flex items-center">
                                <input 
                                    type="checkbox" 
                                    id="remember_me" 
                                    class="w-4 h-4 border-gray-300 rounded text-teal-600 focus:ring-teal-500"
                                />
                                <label for="remember_me" class="ml-2 text-sm text-gray-600">
                                    Ingat saya
                                </label>
                            </div>
                            <a href="{{ route('password.request') }}" class="text-sm text-teal-600 hover:text-teal-500">
                                Lupa Password?
                            </a>
                        </div>

                        <!-- Login Button -->
                        <button type="submit" class="w-full bg-teal-500 text-white py-2 rounded-lg hover:bg-teal-600 transition-colors">
                            Masuk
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

                    <!-- Register Link -->
                    <div class="mt-6 text-center text-sm">
                        <span class="text-gray-600">Belum punya akun?</span>
                        <a href="{{ route('register') }}" class="text-teal-600 hover:text-teal-500 ml-1">
                            Daftar
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Section - Welcome Illustration -->
            <div class="w-1/2 bg-teal-50 flex items-center justify-center">
                <div class="w-full h-full relative">
                    <h1 class="absolute top-8 left-8 text-3xl font-bold text-teal-800 z-10">
                        Halo, selamat datang kembali di Anxicare!
                    </h1>
                    <img 
                        src="{{ asset('img/loginNih.png') }}" 
                        alt="Welcome Illustration" 
                        class="absolute inset-0 w-full h-full object-cover"
                    />
                </div>
            </div>
        </div>
    </div>
@endsection
