<?php

namespace Database\Seeders;

use App\Models\JadwalPsikolog;
use Illuminate\Database\Seeder;

class JadwalPsikologSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jadwal_psikologs = [
            [
                'id_psikolog' => 1,
                'hari' => 'Senin',
                'jam_mulai' => '09:00',
                'jam_selesai' => '17:00',
            ],
            [
                'id_psikolog' => 2,
                'hari' => 'Selasa',
                'jam_mulai' => '10:00',
                'jam_selesai' => '18:00',
            ],
            [
                'id_psikolog' => 3,
                'hari' => 'Rabu',
                'jam_mulai' => '08:00',
                'jam_selesai' => '16:00',
            ],
            [
                'id_psikolog' => 4,
                'hari' => 'Kamis',
                'jam_mulai' => '09:00',
                'jam_selesai' => '17:00',
            ],
            [
                'id_psikolog' => 5,
                'hari' => 'Jumat',
                'jam_mulai' => '10:00',
                'jam_selesai' => '18:00',
            ],
            [
                'id_psikolog' => 6,
                'hari' => 'Sabtu',
                'jam_mulai' => '09:00',
                'jam_selesai' => '15:00',
            ],
            [
                'id_psikolog' => 7,
                'hari' => 'Minggu',
                'jam_mulai' => '10:00',
                'jam_selesai' => '14:00',
            ],
            [
                'id_psikolog' => 8,
                'hari' => 'Senin',
                'jam_mulai' => '08:00',
                'jam_selesai' => '16:00',
            ],
            [
                'id_psikolog' => 9,
                'hari' => 'Selasa',
                'jam_mulai' => '09:00',
                'jam_selesai' => '17:00',
            ],
            [
                'id_psikolog' => 10,
                'hari' => 'Rabu',
                'jam_mulai' => '10:00',
                'jam_selesai' => '18:00',
            ],
        ];

        foreach ($jadwal_psikologs as $jadwal) {
            JadwalPsikolog::create($jadwal);
        }
    }
}