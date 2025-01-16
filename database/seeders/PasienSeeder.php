<?php

namespace Database\Seeders;

use App\Models\Pasien;
use Illuminate\Database\Seeder;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pasiens = [
            [
                'id_user' => 2,
                'tanggal_lahir' => '1985-05-15',
                'alamat' => 'Jl. Sudirman No. 45, Jakarta Selatan',
                'riwayat_penyakit' => 'Asma',
                'tingkat_kecemasan' => 'ringan',
                'gejala' => 'Sulit berkonsentrasi',
                'preferensi_psikolog' => 'pria',
                'status_pernikahan' => 'Menikah',
                'pekerjaan' => 'Pengusaha',
                'kontak_darurat' => '081234567813',
                'catatan_psikolog' => 'Kondisi stabil',
                'skor_kesehatan_mental' => 80,
                'terakhir_login' => now(),
                'jumlah_sesi' => 3,
            ],
            [
                'id_user' => 13,
                'tanggal_lahir' => '1985-05-15',
                'alamat' => 'Jl. Sudirman No. 45, Jakarta Selatan',
                'riwayat_penyakit' => 'Asma',
                'tingkat_kecemasan' => 'ringan',
                'gejala' => 'Sulit berkonsentrasi',
                'preferensi_psikolog' => 'pria',
                'status_pernikahan' => 'Menikah',
                'pekerjaan' => 'Pengusaha',
                'kontak_darurat' => '081234567813',
                'catatan_psikolog' => 'Kondisi stabil',
                'skor_kesehatan_mental' => 80,
                'terakhir_login' => now(),
                'jumlah_sesi' => 3,
            ],
            [
                'id_user' => 14,
                'tanggal_lahir' => '1985-05-15',
                'alamat' => 'Jl. Sudirman No. 45, Jakarta Selatan',
                'riwayat_penyakit' => 'Asma',
                'tingkat_kecemasan' => 'ringan',
                'gejala' => 'Sulit berkonsentrasi',
                'preferensi_psikolog' => 'pria',
                'status_pernikahan' => 'Menikah',
                'pekerjaan' => 'Pengusaha',
                'kontak_darurat' => '081234567813',
                'catatan_psikolog' => 'Kondisi stabil',
                'skor_kesehatan_mental' => 80,
                'terakhir_login' => now(),
                'jumlah_sesi' => 3,
            ]

        ];

        foreach ($pasiens as $pasien) {
            Pasien::create($pasien);
        }
    }
}