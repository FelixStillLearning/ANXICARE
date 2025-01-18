@extends('templates.layout')

@section('content')
<div class="py-8">
    <div class="max-w-md mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-semibold text-center text-gray-800 mb-6">Edit Profil</h1>
                
                <div class="flex justify-center mb-6">
                    <div class="relative">
                        <img 
                            src="{{ auth()->user()->profile_photo ?? asset('images/default-avatar.png') }}" 
                            alt="Profile Photo" 
                            class="w-24 h-24 rounded-full object-cover"
                        >
                        <button 
                            class="absolute bottom-0 right-0 bg-teal-500 text-white rounded-full p-2 hover:bg-teal-600"
                            title="Update Photo"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l9-9a1.5 1.5 0 00-2.121-2.121l-9 9v3z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21H5a2 2 0 01-2-2V7a2 2 0 012-2h7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" name="name" id="name" value="{{ auth()->user()->name }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" value="{{ auth()->user()->email }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label for="phone" class="block text-sm font-medium text-gray-700">No. Handphone</label>
                        <input type="text" name="phone" id="phone" value="{{ auth()->user()->phone }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label for="address" class="block text-sm font-medium text-gray-700">Alamat</label>
                        <input type="text" name="address" id="address" value="{{ auth()->user()->address }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label for="bio" class="block text-sm font-medium text-gray-700">Bio</label>
                        <textarea name="bio" id="bio" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ auth()->user()->bio }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-[#57C5B6] text-white px-4 py-2 rounded-md hover:bg-[#45a898] transition-colors duration-200">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection