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
                'id_pasien' => 3,
                'tanggal_konsultasi' => '2023-10-01 10:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Merasa cemas berlebihan',
                'durasi' => 60,
            ],
            [
                'id_psikolog' => 2,
                'id_pasien' => 4,
                'tanggal_konsultasi' => '2023-10-02 11:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Mengalami kesulitan tidur',
                'durasi' => 60,
            ],
            [
                'id_psikolog' => 3,
                'id_pasien' => 5,
                'tanggal_konsultasi' => '2023-10-03 09:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Merasa depresi',
                'durasi' => 60,
            ],
            [
                'id_psikolog' => 4,
                'id_pasien' => 6,
                'tanggal_konsultasi' => '2023-10-04 14:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Mengalami gangguan makan',
                'durasi' => 60,
            ],
            [
                'id_psikolog' => 5,
                'id_pasien' => 7,
                'tanggal_konsultasi' => '2023-10-05 15:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Merasa stres di tempat kerja',
                'durasi' => 60,
            ],
            [
                'id_psikolog' => 6,
                'id_pasien' => 8,
                'tanggal_konsultasi' => '2023-10-06 13:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Mengalami kecemasan sosial',
                'durasi' => 60,
            ],
            [
                'id_psikolog' => 7,
                'id_pasien' => 9,
                'tanggal_konsultasi' => '2023-10-07 10:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Mengalami gangguan panik',
                'durasi' => 60,
            ],
            [
                'id_psikolog' => 8,
                'id_pasien' => 10,
                'tanggal_konsultasi' => '2023-10-08 11:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Mengalami gangguan tidur',
                'durasi' => 60,
            ],
            [
                'id_psikolog' => 9,
                'id_pasien' => 10,
                'tanggal_konsultasi' => '2023-10-09 09:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Merasa cemas berlebihan',
                'durasi' => 60,
            ],
            [
                'id_psikolog' => 10,
                'id_pasien' => 10,
                'tanggal_konsultasi' => '2023-10-10 14:00:00',
                'status_konsultasi' => 'terjadwal',
                'keluhan_awal' => 'Mengalami depresi',
                'durasi' => 60,
            ],
        ];

        foreach ($konsultasis as $konsultasi) {
            Konsultasi::create($konsultasi);
        }
    }
}