<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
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
            'name' => 'Regular Pasien',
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

        // Tambahkan data user untuk psikolog lainnya
        $psikologUsers = [
            [
                'name' => 'Dr. Andi Wijaya',
                'email' => 'andi.wijaya@example.com',
                'password' => Hash::make('password'),
                'role' => 'psikolog',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567893',
            ],
            [
                'name' => 'Dr. Siti Nurhaliza',
                'email' => 'siti.nurhaliza@example.com',
                'password' => Hash::make('password'),
                'role' => 'psikolog',
                'jenis_kelamin' => 'P',
                'no_hp' => '081234567894',
            ],
            [
                'name' => 'Dr. Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'password' => Hash::make('password'),
                'role' => 'psikolog',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567895',
            ],
            [
                'name' => 'Dr. Rina Sari',
                'email' => 'rina.sari@example.com',
                'password' => Hash::make('password'),
                'role' => 'psikolog',
                'jenis_kelamin' => 'P',
                'no_hp' => '081234567896',
            ],
            [
                'name' => 'Dr. Agus Pratama',
                'email' => 'agus.pratama@example.com',
                'password' => Hash::make('password'),
                'role' => 'psikolog',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567897',
            ],
            [
                'name' => 'Dr. Dewi Lestari',
                'email' => 'dewi.lestari@example.com',
                'password' => Hash::make('password'),
                'role' => 'psikolog',
                'jenis_kelamin' => 'P',
                'no_hp' => '081234567898',
            ],
            [
                'name' => 'Dr. Joko Widodo',
                'email' => 'joko.widodo@example.com',
                'password' => Hash::make('password'),
                'role' => 'psikolog',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567899',
            ],
            [
                'name' => 'Dr. Mega Putri',
                'email' => 'mega.putri@example.com',
                'password' => Hash::make('password'),
                'role' => 'psikolog',
                'jenis_kelamin' => 'P',
                'no_hp' => '081234567800',
            ],
            [
                'name' => 'Dr. Bambang Hartono',
                'email' => 'bambang.hartono@example.com',
                'password' => Hash::make('password'),
                'role' => 'psikolog',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567801',
            ],
        ];

        foreach ($psikologUsers as $user) {
            User::create($user);
        }

        // Tambahkan data user untuk pasien lainnya
        $pasienUsers = [
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@example.com',
                'password' => Hash::make('password'),
                'role' => 'pasien',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567802',
            ],
            [
                'name' => 'Budi Hartono',
                'email' => 'budi.hartono@example.com',
                'password' => Hash::make('password'),
                'role' => 'pasien',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567803',
            ],
            [
                'name' => 'Citra Dewi',
                'email' => 'citra.dewi@example.com',
                'password' => Hash::make('password'),
                'role' => 'pasien',
                'jenis_kelamin' => 'P',
                'no_hp' => '081234567804',
            ],
            [
                'name' => 'Dewi Sartika',
                'email' => 'dewi.sartika@example.com',
                'password' => Hash::make('password'),
                'role' => 'pasien',
                'jenis_kelamin' => 'P',
                'no_hp' => '081234567805',
            ],
            [
                'name' => 'Eko Prasetyo',
                'email' => 'eko.prasetyo@example.com',
                'password' => Hash::make('password'),
                'role' => 'pasien',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567806',
            ],
            [
                'name' => 'Fitriani',
                'email' => 'fitriani@example.com',
                'password' => Hash::make('password'),
                'role' => 'pasien',
                'jenis_kelamin' => 'P',
                'no_hp' => '081234567807',
            ],
            [
                'name' => 'Gilang Ramadhan',
                'email' => 'gilang.ramadhan@example.com',
                'password' => Hash::make('password'),
                'role' => 'pasien',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567808',
            ],
            [
                'name' => 'Hesti Wulandari',
                'email' => 'hesti.wulandari@example.com',
                'password' => Hash::make('password'),
                'role' => 'pasien',
                'jenis_kelamin' => 'P',
                'no_hp' => '081234567809',
            ],
            [
                'name' => 'Indra Lesmana',
                'email' => 'indra.lesmana@example.com',
                'password' => Hash::make('password'),
                'role' => 'pasien',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567810',
            ],
            [
                'name' => 'Joko Susilo',
                'email' => 'joko.susilo@example.com',
                'password' => Hash::make('password'),
                'role' => 'pasien',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567811',
            ],
        ];

        foreach ($pasienUsers as $user) {
            User::create($user);
        }
    }
}