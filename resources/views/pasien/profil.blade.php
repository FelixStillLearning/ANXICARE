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

        {{-- Profile Details Card --}}
        <div class="w-full mt-8 bg-[#EBF7F7] rounded-lg p-6">
            <h2 class="text-xl font-semibold text-teal-800 mb-4">Profil Saya</h2>
            <div class="space-y-3">
                <div class="grid grid-cols-2 gap-4">
                    <p class="text-gray-600">Nama lengkap</p>
                    <p class="text-gray-800">: {{ auth()->user()->nama }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <p class="text-gray-600">Tanggal lahir</p>
                    <p class="text-gray-800">: {{ auth()->user()->tanggal_lahir }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <p class="text-gray-600">Jenis Kelamin</p>
                    <p class="text-gray-800">: {{ auth()->user()->jenis_kelamin }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <p class="text-gray-600">Alamat</p>
                    <p class="text-gray-800">: {{ auth()->user()->alamat }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <p class="text-gray-600">No. Handphone</p>
                    <p class="text-gray-800">: {{ auth()->user()->no_handphone }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <p class="text-gray-600">Email</p>
                    <p class="text-gray-800">: {{ auth()->user()->email }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <p class="text-gray-600">Riwayat Penyakit</p>
                    <p class="text-gray-800">: {{ auth()->user()->riwayat_penyakit }}</p>
                </div>
            </div>
        </div>

        {{-- Payment Status Card --}}
        <div class="w-full mt-6 bg-[#EBF7F7] rounded-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-teal-800">Status Pembayaran</h2>
                <a href="#" class="text-teal-500 hover:text-teal-600 text-sm">Lihat Rincian</a>
            </div>
            <div class="space-y-3">
                <div class="grid grid-cols-2 gap-4">
                    <p class="text-gray-600">Virtual Account</p>
                    <p class="text-gray-800">: {{ auth()->user()->virtual_account }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <p class="text-gray-600">Tanggal Pembayaran</p>
                    <p class="text-gray-800">: {{ auth()->user()->tanggal_pembayaran }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <p class="text-gray-600">Bank</p>
                    <p class="text-gray-800">: {{ auth()->user()->bank }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <p class="text-gray-600">Status</p>
                    <p class="text-green-600 font-medium">: {{ auth()->user()->status_pembayaran }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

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