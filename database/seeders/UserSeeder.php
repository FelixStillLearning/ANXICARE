<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567890',
        ]);

        User::create([
            'name' => 'Regular pasien',
            'email' => 'pasien@example.com',
            'password' => Hash::make('password'),
            'role' => 'pasien',
            'jenis_kelamin' => 'P',
            'no_hp' => '081234567891',
        ]);

        User::create([
            'name' => 'Psikolog User',
            'email' => 'psikolog@example.com',
            'password' => Hash::make('password'),
            'role' => 'psikolog',
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567892',
        ]);
    }
}
