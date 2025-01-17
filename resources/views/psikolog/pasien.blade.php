@extends('templates.layout')

@section('content')
<div class="space-y-6 py-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-[#0C6D7A]">Daftar Pasien</h1>
    </div>

    <!-- Patient List Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-[#57C5B6]">
                        <th class="px-6 py-3 text-left text-sm font-medium text-white">No.</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-white">Nama Pasien</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-white">Jenis Kelamin</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-white">Alamat</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-white">Email</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-white">Kontak</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-white">Riwayat Penyakit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-[#E2F6F6]">
                    @forelse($patients as $index => $patient)
                    <tr class="hover:bg-[#d5f0f0] transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $patient->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $patient->gender }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $patient->address }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $patient->email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $patient->phone }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $patient->medical_history }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada data pasien yang tersedia
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($patients->hasPages())
        <div class="px-6 py-4 bg-white border-t border-gray-200">
            {{ $patients->links() }}
        </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    /* Custom styles for hover effect */
    .hover\:bg-\[#d5f0f0\]:hover {
        background-color: #d5f0f0;
    }
</style>
@endpush
@endsection