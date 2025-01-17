{{-- resources/views/psikolog/edit-profile.blade.php --}}
<x-app-layout>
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('psikolog.profile.update') }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                            <input 
                                type="text" 
                                name="nama" 
                                id="nama" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500"
                                placeholder="Masukkan nama"
                                value="{{ old('nama', auth()->user()->nama) }}"
                            >
                        </div>

                        <div>
                            <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700">Tanggal lahir</label>
                            <input 
                                type="date" 
                                name="tanggal_lahir" 
                                id="tanggal_lahir" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500"
                                value="{{ old('tanggal_lahir', auth()->user()->tanggal_lahir) }}"
                            >
                        </div>

                        <div>
                            <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                            <select 
                                name="jenis_kelamin" 
                                id="jenis_kelamin" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500"
                            >
                                <option value="">Masukkan jenis kelamin</option>
                                <option value="L" {{ old('jenis_kelamin', auth()->user()->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', auth()->user()->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                            <textarea 
                                name="alamat" 
                                id="alamat" 
                                rows="3" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500"
                                placeholder="Masukkan alamat"
                            >{{ old('alamat', auth()->user()->alamat) }}</textarea>
                        </div>

                        <div>
                            <label for="no_handphone" class="block text-sm font-medium text-gray-700">No. Handphone</label>
                            <input 
                                type="tel" 
                                name="no_handphone" 
                                id="no_handphone" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500"
                                placeholder="Masukkan no. handphone"
                                value="{{ old('no_handphone', auth()->user()->no_handphone) }}"
                            >
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500"
                                placeholder="Masukkan email"
                                value="{{ old('email', auth()->user()->email) }}"
                            >
                        </div>

                        <div>
                            <label for="spesialisasi" class="block text-sm font-medium text-gray-700">Spesialisasi</label>
                            <input 
                                type="text" 
                                name="spesialisasi" 
                                id="spesialisasi" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500"
                                placeholder="Masukkan riwayat penyakit"
                                value="{{ old('spesialisasi', auth()->user()->spesialisasi) }}"
                            >
                        </div>

                        <div class="flex justify-end">
                            <button 
                                type="submit"
                                class="px-4 py-2 bg-teal-500 text-white rounded-md hover:bg-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2"
                            >
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>