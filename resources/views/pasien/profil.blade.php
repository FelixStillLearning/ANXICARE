@extends('templates.layout')

@section('content')
<div class="bg-teal-500 h-48"></div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-24">
    <div class="flex flex-col items-center">
        {{-- Profile Image and Name Section --}}
        <div class="flex flex-col items-center">
            <img 
                src="{{ auth()->user()->profile_photo ?? asset('images/default-avatar.png') }}" 
                alt="Profile Photo" 
                class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg"
            >
            <h1 class="mt-4 text-3xl font-semibold">{{ auth()->user()->nama }}</h1>
            <button 
                class="mt-4 px-6 py-2 bg-teal-500 text-white rounded-full hover:bg-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2"
            >
                Ubah Profil
            </button>
        </div>

        {{-- Profile Details Section --}}
        <div class="bg-white rounded-lg shadow p-6 mt-6 w-full">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Detail Profil</h2>
            <div class="grid grid-cols-1 gap-4">
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-gray-600">Nama</div>
                    <div class="col-span-2">: {{ auth()->user()->nama }}</div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-gray-600">Email</div>
                    <div class="col-span-2">: {{ auth()->user()->email }}</div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-gray-600">No. Handphone</div>
                    <div class="col-span-2">: {{ auth()->user()->phone }}</div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-gray-600">Alamat</div>
                    <div class="col-span-2">: {{ auth()->user()->address }}</div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-gray-600">Bio</div>
                    <div class="col-span-2">: {{ auth()->user()->bio }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection