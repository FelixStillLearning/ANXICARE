<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Psikolog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PsikologSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user dummy untuk psikolog
        $user = User::create([
            'name' => 'Psikolog Dummy',
            'email' => 'psikologdummy@example.com',
            'no_hp' => '081234567890',
            'jenis_kelamin' => 'P',
            'password' => Hash::make('password'),
        ]);

        // Buat data psikolog dummy
        Psikolog::create([
            'user_id' => $user->id,
            'alamat' => 'Jl. Dummy No. 123, Jakarta',
            'foto' => 'https://via.placeholder.com/150',
            'tanggal_lahir' => '1980-01-01',
            'spesialisasi' => 'Psikologi Klinis',
            'pengalaman_tahun' => 10,
            'gelar' => 'Dr. Psikologi',
            'biaya_konsultasi' => 500000.00,
            'status_aktif' => true,
        ]);
    }
}