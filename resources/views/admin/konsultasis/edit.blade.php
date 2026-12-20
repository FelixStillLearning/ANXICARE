<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Konsultasis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.konsultasis.update', $konsultasi) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="id_psikolog" class="block text-sm font-medium text-gray-700">Psikolog</label>
                            <select name="id_psikolog" id="id_psikolog" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @foreach($psikologs as $psikolog)
                                    <option value="{{ $psikolog->id }}" {{ $konsultasi->id_psikolog == $psikolog->id ? 'selected' : '' }}>{{ $psikolog->user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="id_pasien" class="block text-sm font-medium text-gray-700">Pasien</label>
                            <select name="id_pasien" id="id_pasien" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @foreach($pasiens as $pasien)
                                    <option value="{{ $pasien->id }}" {{ $konsultasi->id_pasien == $pasien->id ? 'selected' : '' }}>{{ $pasien->user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_konsultasi" class="block text-sm font-medium text-gray-700">Tanggal Konsultasi</label>
                            <input type="datetime-local" name="tanggal_konsultasi" id="tanggal_konsultasi" class="mt-1 block w-full rounded-md border-gray-300" value="{{ $konsultasi->tanggal_konsultasi }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="status_konsultasi" class="block text-sm font-medium text-gray-700">Status Konsultasi</label>
                            <select name="status_konsultasi" id="status_konsultasi" class="mt-1 block w-full rounded-md border-gray-300" required>
                                <option value="terjadwal" {{ $konsultasi->status_konsultasi == 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                                <option value="berlangsung" {{ $konsultasi->status_konsultasi == 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                                <option value="selesai" {{ $konsultasi->status_konsultasi == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ $konsultasi->status_konsultasi == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="keluhan_awal" class="block text-sm font-medium text-gray-700">Keluhan Awal</label>
                            <textarea name="keluhan_awal" id="keluhan_awal" class="mt-1 block w-full rounded-md border-gray-300">{{ $konsultasi->keluhan_awal }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="durasi" class="block text-sm font-medium text-gray-700">Durasi (menit)</label>
                            <input type="number" name="durasi" id="durasi" class="mt-1 block w-full rounded-md border-gray-300" value="{{ $konsultasi->durasi }}" required>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="bg-gray-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Konsultasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>