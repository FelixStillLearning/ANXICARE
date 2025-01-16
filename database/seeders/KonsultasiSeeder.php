<?php

namespace Database\Seeders;

use App\Models\Konsultasi;
use Illuminate\Database\Seeder;

class KonsultasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $konsultasis = [
            [
                'id_psikolog' => 1,
                'id_pasien' => 1,
                'tanggal_konsultasi' => '2023-10-01 10:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Merasa cemas berlebihan',
                'durasi' => 60,
            ],
            [
                'id_psikolog' => 2,
                'id_pasien' => 2,
                'tanggal_konsultasi' => '2023-10-02 11:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Mengalami kesulitan tidur',
                'durasi' => 60,
            ],
            [
                'id_psikolog' => 3,
                'id_pasien' => 3,
                'tanggal_konsultasi' => '2023-10-03 09:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Merasa depresi',
                'durasi' => 60,
            ],

        ];

        foreach ($konsultasis as $konsultasi) {
            Konsultasi::create($konsultasi);
        }
    }
}