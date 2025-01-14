<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Pasien') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 relative overflow-x-auto">
                    <a href="{{ route('admin.pasiens.create') }}" class="btn btn-primary mb-4">Tambah Pasien</a>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No HP</th>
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
                                <th>Jumlah Sesi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pasiens as $pasien)
                                <tr>
                                    <td>{{ $pasien->id }}</td>
                                    <td>{{ $pasien->user->name }}</td>
                                    <td>{{ $pasien->user->email }}</td>
                                    <td>{{ $pasien->user->no_hp }}</td>
                                    <td>{{ $pasien->user->jenis_kelamin }}</td>
                                    <td>{{ $pasien->tanggal_lahir }}</td>
                                    <td>{{ $pasien->alamat }}</td>
                                    <td>{{ $pasien->foto }}</td>
                                    <td>{{ $pasien->riwayat_penyakit }}</td>
                                    <td>{{ $pasien->tingkat_kecemasan }}</td>
                                    <td>{{ $pasien->gejala }}</td>
                                    <td>{{ $pasien->preferensi_psikolog }}</td>
                                    <td>{{ $pasien->status_pernikahan }}</td>
                                    <td>{{ $pasien->pekerjaan }}</td>
                                    <td>{{ $pasien->kontak_darurat }}</td>
                                    <td>{{ $pasien->catatan_psikolog }}</td>
                                    <td>{{ $pasien->skor_kesehatan_mental }}</td>
                                    <td>{{ $pasien->terakhir_login }}</td>
                                    <td>{{ $pasien->jumlah_sesi }}</td>
                                    <td>
                                        <a href="{{ route('admin.pasiens.edit', $pasien) }}" class="btn btn-warning">Edit</a>
                                        <form action="{{ route('admin.pasiens.destroy', $pasien) }}" method="POST" style="display:inline;">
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