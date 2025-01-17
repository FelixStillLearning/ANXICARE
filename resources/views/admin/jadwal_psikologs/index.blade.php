<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Jadwal Psikolog') }}
        </h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/table-styles.css') }}">

    <div class="flex">
        <x-sidebar />
        <div class="flex-1 p-6">
            <div class="main-container">
                <div class="pd-ltr-20">
                    <div class="mb-4">
                        <a href="{{ route('admin.jadwal_psikologs.create') }}" class="bg-gray-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Tambah Jadwal Psikolog
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Psikolog</th>
                                    <th>Hari</th>
                                    <th>Jam Mulai</th>
                                    <th>Jam Selesai</th>
                                    <th>Kuota</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jadwal_psikologs as $jadwal)
                                <tr>
                                    <td class="px-6 py-4">{{ $jadwal->id }}</td>
                                    <td class="px-6 py-4">{{ $jadwal->psikolog->user->name }}</td>
                                    <td class="px-6 py-4">{{ $jadwal->hari }}</td>
                                    <td class="px-6 py-4">{{ $jadwal->jam_mulai }}</td>
                                    <td class="px-6 py-4">{{ $jadwal->jam_selesai }}</td>
                                    <td class="px-6 py-4">{{ $jadwal->kuota }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.jadwal_psikologs.edit', $jadwal) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        <form class="inline-block ml-2" action="{{ route('admin.jadwal_psikologs.destroy', $jadwal) }}" method="POST">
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