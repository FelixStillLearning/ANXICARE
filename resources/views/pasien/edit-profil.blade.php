@extends('layouts.app')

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
            <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
            <input type="text" 
                    id="nama" 
                    name="nama" 
                    value="{{ old('nama', auth()->user()->nama) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500"
                    placeholder="Masukkan nama">
        </div>

        <div class="space-y-2">
            <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700">Tanggal lahir</label>
            <input type="date" 
                    id="tanggal_lahir" 
                    name="tanggal_lahir"
                    value="{{ old('tanggal_lahir', auth()->user()->tanggal_lahir) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500">
        </div>

        <div class="space-y-2">
            <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
            <select id="jenis_kelamin" 
                    name="jenis_kelamin"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500">
                <option value="">Pilih jenis kelamin</option>
                <option value="L" {{ old('jenis_kelamin', auth()->user()->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', auth()->user()->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div class="space-y-2">
            <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
            <textarea id="alamat" 
                        name="alamat" 
                        rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500"
                        placeholder="Masukkan alamat">{{ old('alamat', auth()->user()->alamat) }}</textarea>
        </div>

        <div class="space-y-2">
            <label for="no_handphone" class="block text-sm font-medium text-gray-700">No. Handphone</label>
            <input type="tel" 
                    id="no_handphone" 
                    name="no_handphone"
                    value="{{ old('no_handphone', auth()->user()->no_handphone) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500"
                    placeholder="Masukkan no. handphone">
        </div>

        <div class="space-y-2">
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" 
                    id="email" 
                    name="email"
                    value="{{ old('email', auth()->user()->email) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500"
                    placeholder="Masukkan email">
        </div>

        <div class="space-y-2">
            <label for="riwayat_penyakit" class="block text-sm font-medium text-gray-700">Riwayat Penyakit</label>
            <textarea id="riwayat_penyakit" 
                        name="riwayat_penyakit" 
                        rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500"
                        placeholder="Masukkan riwayat penyakit">{{ old('riwayat_penyakit', auth()->user()->riwayat_penyakit) }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" 
                    class="px-4 py-2 bg-teal-500 text-white rounded-md hover:bg-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection