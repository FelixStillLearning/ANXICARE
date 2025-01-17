@extends('templates.layout')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-semibold text-center text-gray-800 mb-8">Edit Profil</h1>

    <div class="flex justify-center mb-8">
        <div class="relative">
            <img src="{{ auth()->user()->avatar ?? asset('images/default-avatar.png') }}" 
                    alt="Profile picture" 
                    class="w-24 h-24 rounded-full object-cover border-4 border-white shadow">
            <button class="absolute bottom-0 right-0 bg-teal-500 text-white rounded-full p-2 hover:bg-teal-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                </svg>
            </button>
        </div>
    </div>

    <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="space-y-2">
            <label for="name" class="block text-sm text-gray-600">Nama</label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                value="{{ auth()->user()->name }}" 
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#57C5B6] focus:border-transparent"
            >
        </div>

        <div class="space-y-2">
            <label for="email" class="block text-sm text-gray-600">Email</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="{{ auth()->user()->email }}" 
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#57C5B6] focus:border-transparent"
            >
        </div>

        <div class="space-y-2">
            <label for="phone" class="block text-sm text-gray-600">No. Handphone</label>
            <input 
                type="text" 
                id="phone" 
                name="phone" 
                value="{{ auth()->user()->phone }}" 
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#57C5B6] focus:border-transparent"
            >
        </div>

        <div class="space-y-2">
            <label for="address" class="block text-sm text-gray-600">Alamat</label>
            <input 
                type="text" 
                id="address" 
                name="address" 
                value="{{ auth()->user()->address }}" 
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#57C5B6] focus:border-transparent"
            >
        </div>

        <div class="space-y-2">
            <label for="bio" class="block text-sm text-gray-600">Bio</label>
            <textarea 
                id="bio" 
                name="bio" 
                rows="4" 
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#57C5B6] focus:border-transparent"
            >{{ auth()->user()->bio }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-[#57C5B6] text-white px-4 py-2 rounded-md hover:bg-[#45a898] transition-colors duration-200">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection