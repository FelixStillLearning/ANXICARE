<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Psikolog') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 relative overflow-x-auto">
                    <a href="{{ route('admin.psikologs.create') }}" class="btn btn-primary mb-4">Tambah Psikolog</a>
                    <table class="table">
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
                                <th>Pengalaman Tahun</th>
                                <th>Gelar</th>
                                <th>Biaya Konsultasi</th>
                                <th>Status Aktif</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($psikologs as $psikolog)
                                <tr>
                                    <td>{{ $psikolog->id }}</td>
                                    <td>{{ $psikolog->user->name }}</td>
                                    <td>{{ $psikolog->user->email }}</td>
                                    <td>{{ $psikolog->user->no_hp }}</td>
                                    <td>{{ $psikolog->user->jenis_kelamin }}</td>
                                    <td>{{ $psikolog->alamat }}</td>
                                    <td>{{ $psikolog->foto }}</td>
                                    <td>{{ $psikolog->tanggal_lahir }}</td>
                                    <td>{{ $psikolog->spesialisasi }}</td>
                                    <td>{{ $psikolog->pengalaman_tahun }}</td>
                                    <td>{{ $psikolog->gelar }}</td>
                                    <td>{{ $psikolog->biaya_konsultasi }}</td>
                                    <td>{{ $psikolog->status_aktif ? 'Aktif' : 'Tidak Aktif' }}</td>
                                    <td>
                                        <a href="{{ route('admin.psikologs.edit', $psikolog) }}" class="btn btn-warning">Edit</a>
                                        <form action="{{ route('admin.psikologs.destroy', $psikolog) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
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
</x-app-layout>