<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Payments') }}
        </h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/table-styles.css') }}">

    <div class="flex">
        <x-sidebar />

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th>Konsultasi</th>
                                        <th>Nomor Invoice</th>
                                        <th>Metode Pembayaran</th>
                                        <th>Jumlah Bayar</th>
                                        <th>Status Bayar</th>
                                        <th>Tanggal Bayar</th>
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