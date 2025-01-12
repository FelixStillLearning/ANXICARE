<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Payments') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <a href="{{ route('admin.payments.create') }}" class="bg-gray-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Add New Payment
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-gray-50 text-left">Konsultasi</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left">Nomor Invoice</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left">Metode Pembayaran</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left">Jumlah Bayar</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left">Status Bayar</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left">Tanggal Bayar</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $payment)
                                <tr>
                                    <td class="px-6 py-4">{{ $payment->konsultasi->psikolog->user->name }} - {{ $payment->konsultasi->pasien->user->name }} - {{ $payment->konsultasi->tanggal_konsultasi }}</td>
                                    <td class="px-6 py-4">{{ $payment->nomor_invoice }}</td>
                                    <td class="px-6 py-4">{{ $payment->metode_pembayaran }}</td>
                                    <td class="px-6 py-4">{{ $payment->jumlah_bayar }}</td>
                                    <td class="px-6 py-4">{{ $payment->status_bayar }}</td>
                                    <td class="px-6 py-4">{{ $payment->tanggal_bayar }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.payments.edit', $payment) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        <form class="inline-block ml-2" action="{{ route('admin.payments.destroy', $payment) }}" method="POST">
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