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
                'nomor_invoice' => Str::random(10),
                'metode_pembayaran' => 'transfer',
                'jumlah_bayar' => 350000.00,
                'status_bayar' => 'sukses',
                'tanggal_bayar' => '2023-10-01 10:00:00',
                'bukti_pembayaran' => 'bukti_transfer_1.jpg',
            ],
        ];

        foreach ($payments as $payment) {
            Payment::create($payment);
        }
    }
}