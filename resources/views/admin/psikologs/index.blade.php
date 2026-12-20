<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Psikolog') }}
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
                        <a href="{{ route('admin.psikologs.create') }}" class="bg-gray-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Tambah Psikolog
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No HP</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Alamat</th>
                                    <th>Foto</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Spesialisasi</th>
                                    <th>Pengalaman (Tahun)</th>
                                    <th>Gelar</th>
                                    <th>Biaya Konsultasi</th>
                                    <th>Status Aktif</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($psikologs as $psikolog)
                                <tr>
                                    <td class="px-6 py-4">{{ $psikolog->id }}</td>
                                    <td class="px-6 py-4">{{ $psikolog->user->name }}</td>
                                    <td class="px-6 py-4">{{ $psikolog->user->email }}</td>
                                    <td class="px-6 py-4">{{ $psikolog->user->no_hp }}</td>
                                    <td class="px-6 py-4">{{ $psikolog->user->jenis_kelamin }}</td>
                                    <td class="px-6 py-4">{{ $psikolog->alamat }}</td>
                                    <td class="px-6 py-4"><img src="{{ $psikolog->foto }}" alt="Foto" width="50"></td>
                                    <td class="px-6 py-4">{{ $psikolog->tanggal_lahir }}</td>
                                    <td class="px-6 py-4">{{ $psikolog->spesialisasi }}</td>
                                    <td class="px-6 py-4">{{ $psikolog->pengalaman_tahun }}</td>
                                    <td class="px-6 py-4">{{ $psikolog->gelar }}</td>
                                    <td class="px-6 py-4">{{ $psikolog->biaya_konsultasi }}</td>
                                    <td class="px-6 py-4">{{ $psikolog->status_aktif ? 'Aktif' : 'Tidak Aktif' }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.psikologs.edit', $psikolog->id) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                        <form action="{{ route('admin.psikologs.destroy', $psikolog->id) }}" method="POST" style="display:inline">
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