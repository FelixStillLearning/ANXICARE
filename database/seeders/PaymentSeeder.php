<?php

namespace Database\Seeders;

use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payments = [
            [
                'id_konsultasi' => 1,
                'nomor_invoice' => Str::uuid(),
                'metode_pembayaran' => 'Transfer Bank',
                'jumlah_bayar' => 350000.00,
                'status_bayar' => 'sukses',
                'tanggal_bayar' => '2023-10-01 10:00:00',
                'bukti_pembayaran' => 'bukti_transfer_1.jpg',
            ],
            [
                'id_konsultasi' => 2,
                'nomor_invoice' => Str::uuid(),
                'metode_pembayaran' => 'Transfer Bank',
                'jumlah_bayar' => 350000.00,
                'status_bayar' => 'sukses',
                'tanggal_bayar' => '2023-10-02 11:00:00',
                'bukti_pembayaran' => 'bukti_transfer_2.jpg',
            ],
            [
                'id_konsultasi' => 3,
                'nomor_invoice' => Str::uuid(),
                'metode_pembayaran' => 'Transfer Bank',
                'jumlah_bayar' => 350000.00,
                'status_bayar' => 'sukses',
                'tanggal_bayar' => '2023-10-03 09:00:00',
                'bukti_pembayaran' => 'bukti_transfer_3.jpg',
            ],
            [
                'id_konsultasi' => 4,
                'nomor_invoice' => Str::uuid(),
                'metode_pembayaran' => 'Transfer Bank',
                'jumlah_bayar' => 350000.00,
                'status_bayar' => 'sukses',
                'tanggal_bayar' => '2023-10-04 14:00:00',
                'bukti_pembayaran' => 'bukti_transfer_4.jpg',
            ],
            [
                'id_konsultasi' => 5,
                'nomor_invoice' => Str::uuid(),
                'metode_pembayaran' => 'Transfer Bank',
                'jumlah_bayar' => 350000.00,
                'status_bayar' => 'sukses',
                'tanggal_bayar' => '2023-10-05 15:00:00',
                'bukti_pembayaran' => 'bukti_transfer_5.jpg',
            ],
            [
                'id_konsultasi' => 6,
                'nomor_invoice' => Str::uuid(),
                'metode_pembayaran' => 'Transfer Bank',
                'jumlah_bayar' => 350000.00,
                'status_bayar' => 'sukses',
                'tanggal_bayar' => '2023-10-06 13:00:00',
                'bukti_pembayaran' => 'bukti_transfer_6.jpg',
            ],
            [
                'id_konsultasi' => 7,
                'nomor_invoice' => Str::uuid(),
                'metode_pembayaran' => 'Transfer Bank',
                'jumlah_bayar' => 350000.00,
                'status_bayar' => 'sukses',
                'tanggal_bayar' => '2023-10-07 10:00:00',
                'bukti_pembayaran' => 'bukti_transfer_7.jpg',
            ],
            [
                'id_konsultasi' => 8,
                'nomor_invoice' => Str::uuid(),
                'metode_pembayaran' => 'Transfer Bank',
                'jumlah_bayar' => 350000.00,
                'status_bayar' => 'sukses',
                'tanggal_bayar' => '2023-10-08 11:00:00',
                'bukti_pembayaran' => 'bukti_transfer_8.jpg',
            ],
            [
                'id_konsultasi' => 9,
                'nomor_invoice' => Str::uuid(),
                'metode_pembayaran' => 'Transfer Bank',
                'jumlah_bayar' => 350000.00,
                'status_bayar' => 'sukses',
                'tanggal_bayar' => '2023-10-09 09:00:00',
                'bukti_pembayaran' => 'bukti_transfer_9.jpg',
            ],
            [
                'id_konsultasi' => 10,
                'nomor_invoice' => Str::uuid(),
                'metode_pembayaran' => 'Transfer Bank',
                'jumlah_bayar' => 350000.00,
                'status_bayar' => 'sukses',
                'tanggal_bayar' => '2023-10-10 14:00:00',
                'bukti_pembayaran' => 'bukti_transfer_10.jpg',
            ],
        ];

        foreach ($payments as $payment) {
            Payment::create($payment);
        }
    }
}