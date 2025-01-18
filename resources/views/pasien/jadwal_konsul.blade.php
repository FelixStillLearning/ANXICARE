@extends('templates.layout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Daftar Konsultasi</h2>
    <table class="table table-striped">
        <thead class="table-light">
            <tr>
                <th>Tanggal Konsultasi</th>
                <th>Status Konsultasi</th>
                <th>Keluhan</th>
                <th>Durasi</th>
                @if ($user->role === 'psikolog')
                    <th>Pasien</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($konsultasi as $k)
                <tr>
                    <td>{{ $k->tanggal_konsultasi }}</td>
                    <td>{{ $k->status_konsultasi }}</td>
                    <td>{{ $k->keluhan_awal }}</td>
                    <td>{{ $k->durasi }} menit</td>
                    @if ($user->role === 'psikolog')
                        <td>{{ $k->pasien->name ?? 'Tidak diketahui' }}</td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $user->role === 'psikolog' ? 5 : 4 }}" class="text-center">
                        Tidak ada data konsultasi tersedia.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
