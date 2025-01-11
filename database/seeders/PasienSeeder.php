<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pasien;
use App\Models\User;
use Faker\Factory as Faker;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $userIds = User::pluck('id')->toArray();

        for ($i = 0; $i < 2; $i++) {
            Pasien::create([
                'id_user' => $faker->randomElement($userIds),
                'tanggal_lahir' => $faker->date(),
                'alamat' => $faker->address,
                'foto' => $faker->imageUrl(),
                'riwayat_penyakit' => $faker->sentence,
                'tingkat_kecemasan' => $faker->randomElement(['ringan', 'sedang', 'berat']),
                'gejala' => $faker->sentence,
                'preferensi_psikolog' => $faker->randomElement(['pria', 'wanita', 'tidak_peduli']),
                'status_pernikahan' => $faker->randomElement(['Belum Menikah', 'Menikah']),
                'pekerjaan' => $faker->jobTitle,
                'kontak_darurat' => $faker->phoneNumber,
                'catatan_psikolog' => $faker->paragraph,
                'skor_kesehatan_mental' => $faker->numberBetween(1, 100),
                'terakhir_login' => $faker->dateTime,
                'jumlah_sesi' => $faker->numberBetween(0, 10),
            ]);
        }
    }
}