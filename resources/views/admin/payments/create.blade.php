<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Payment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.payments.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="id_konsultasi" class="block text-sm font-medium text-gray-700">Konsultasi</label>
                            <select name="id_konsultasi" id="id_konsultasi" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @foreach($konsultasis as $konsultasi)
                                    <option value="{{ $konsultasi->id }}">{{ $konsultasi->psikolog->user->name }} - {{ $konsultasi->pasien->user->name }} - {{ $konsultasi->tanggal_konsultasi }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="nomor_invoice" class="block text-sm font-medium text-gray-700">Nomor Invoice</label>
                            <input type="text" name="nomor_invoice" id="nomor_invoice" class="mt-1 block w-full rounded-md border-gray-300" required maxlength="50">
                        </div>

                        <div class="mb-4">
                            <label for="metode_pembayaran" class="block text-sm font-medium text-gray-700">Metode Pembayaran</label>
                            <input type="text" name="metode_pembayaran" id="metode_pembayaran" class="mt-1 block w-full rounded-md border-gray-300" required maxlength="50">
                        </div>

                        <div class="mb-4">
                            <label for="jumlah_bayar" class="block text-sm font-medium text-gray-700">Jumlah Bayar</label>
                            <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="mt-1 block w-full rounded-md border-gray-300" required step="0.01">
                        </div>

                        <div class="mb-4">
                            <label for="status_bayar" class="block text-sm font-medium text-gray-700">Status Bayar</label>
                            <select name="status_bayar" id="status_bayar" class="mt-1 block w-full rounded-md border-gray-300" required>
                                <option value="pending">Pending</option>
                                <option value="sukses">Sukses</option>
                                <option value="gagal">Gagal</option>
                                <option value="refund">Refund</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_bayar" class="block text-sm font-medium text-gray-700">Tanggal Bayar</label>
                            <input type="datetime-local" name="tanggal_bayar" id="tanggal_bayar" class="mt-1 block w-full rounded-md border-gray-300" required>
                        </div>

                        <div class="mb-4">
                            <label for="bukti_pembayaran" class="block text-sm font-medium text-gray-700">Bukti Pembayaran</label>
                            <input type="text" name="bukti_pembayaran" id="bukti_pembayaran" class="mt-1 block w-full rounded-md border-gray-300" maxlength="255">
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="bg-gray-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Create Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>