<?php

namespace Database\Seeders;

use App\Models\Psikolog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PsikologSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Psikolog::create([
            'user_id' => 2,
            'alamat' => 'Jl. Menteng Raya No. 15, Jakarta Pusat',
            'tanggal_lahir' => '1985-06-15',
            'spesialisasi' => 'Stress & Anxiety, Relationship, dan Gangguan Kepribadian',
            'pengalaman_tahun' => 12,
            'gelar' => 'M.Psi., Psikolog',
            'biaya_konsultasi' => 350000.00,
            'status_aktif' => 1,
        ]);
    }
}
