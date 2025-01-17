<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pasiens') }}
        </h2>
    </x-slot>
    <!-- Link to the external CSS file -->
    <link rel="stylesheet" href="{{ asset('css/table-styles.css') }}">

    <div class="flex">
        <x-sidebar />

        <div class="flex-1 p-6">
            <div class="main-container">
                <div class="pd-ltr-20">
                    <div class="mb-4">
                        <a href="{{ route('admin.pasiens.create') }}" class="bg-gray-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Add New Pasien
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Alamat</th>
                                    <th>Foto</th>
                                    <th>Riwayat Penyakit</th>
                                    <th>Tingkat Kecemasan</th>
                                    <th>Gejala</th>
                                    <th>Preferensi Psikolog</th>
                                    <th>Status Pernikahan</th>
                                    <th>Pekerjaan</th>
                                    <th>Kontak Darurat</th>
                                    <th>Catatan Psikolog</th>
                                    <th>Skor Kesehatan Mental</th>
                                    <th>Terakhir Login</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pasiens as $pasien)
                                <tr>
                                    <td class="px-6 py-4">{{ $pasien->user->name }}</td>
                                    <td class="px-6 py-4">{{ $pasien->user->email }}</td>
                                    <td class="px-6 py-4">{{ $pasien->user->jenis_kelamin }}</td>
                                    <td class="px-6 py-4">{{ $pasien->tanggal_lahir }}</td>
                                    <td class="px-6 py-4">{{ $pasien->alamat }}</td>
                                    <td class="px-6 py-4"><img src="{{ $pasien->foto }}" alt="Foto" width="50"></td>
                                    <td class="px-6 py-4">{{ $pasien->riwayat_penyakit }}</td>
                                    <td class="px-6 py-4">{{ $pasien->tingkat_kecemasan }}</td>
                                    <td class="px-6 py-4">{{ $pasien->gejala }}</td>
                                    <td class="px-6 py-4">{{ $pasien->preferensi_psikolog }}</td>
                                    <td class="px-6 py-4">{{ $pasien->status_pernikahan }}</td>
                                    <td class="px-6 py-4">{{ $pasien->pekerjaan }}</td>
                                    <td class="px-6 py-4">{{ $pasien->kontak_darurat }}</td>
                                    <td class="px-6 py-4">{{ $pasien->catatan_psikolog }}</td>
                                    <td class="px-6 py-4">{{ $pasien->skor_kesehatan_mental }}</td>
                                    <td class="px-6 py-4">{{ $pasien->terakhir_login }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.pasiens.edit', $pasien->id) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                        <form action="{{ route('admin.pasiens.destroy', $pasien->id) }}" method="POST" style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>