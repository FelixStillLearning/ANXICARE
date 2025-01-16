<?php

namespace Database\Seeders;

use App\Models\Psikolog;
use Illuminate\Database\Seeder;

class PsikologSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $psikologs = [
            [
                'id_user' => 2,
                'alamat' => 'Jl. Menteng Raya No. 15, Jakarta Pusat',
                'tanggal_lahir' => '1985-06-15',
                'spesialisasi' => 'Stress & Anxiety, Relationship, dan Gangguan Kepribadian',
                'pengalaman_tahun' => 12,
                'gelar' => 'M.Psi., Psikolog',
                'biaya_konsultasi' => 350000.00,
                'status_aktif' => 1,
            ],
            [
                'id_user' => 3,
                'alamat' => 'Jl. Sudirman No. 45, Jakarta Selatan',
                'tanggal_lahir' => '1980-04-20',
                'spesialisasi' => 'Depresi, Trauma, dan Kecemasan',
                'pengalaman_tahun' => 15,
                'gelar' => 'M.Psi., Psikolog',
                'biaya_konsultasi' => 400000.00,
                'status_aktif' => 1,
            ],
            [
                'id_user' => 4,
                'alamat' => 'Jl. Thamrin No. 10, Jakarta Pusat',
                'tanggal_lahir' => '1975-08-10',
                'spesialisasi' => 'Keluarga, Anak, dan Remaja',
                'pengalaman_tahun' => 20,
                'gelar' => 'M.Psi., Psikolog',
                'biaya_konsultasi' => 450000.00,
                'status_aktif' => 1,
            ],
            [
                'id_user' => 5,
                'alamat' => 'Jl. Gatot Subroto No. 25, Jakarta Barat',
                'tanggal_lahir' => '1988-12-05',
                'spesialisasi' => 'Kecemasan, Depresi, dan OCD',
                'pengalaman_tahun' => 10,
                'gelar' => 'M.Psi., Psikolog',
                'biaya_konsultasi' => 350000.00,
                'status_aktif' => 1,
            ],
            [
                'id_user' => 6,
                'alamat' => 'Jl. Kebon Jeruk No. 30, Jakarta Barat',
                'tanggal_lahir' => '1982-03-15',
                'spesialisasi' => 'Trauma, PTSD, dan Bipolar',
                'pengalaman_tahun' => 14,
                'gelar' => 'M.Psi., Psikolog',
                'biaya_konsultasi' => 400000.00,
                'status_aktif' => 1,
            ],
            [
                'id_user' => 7,
                'alamat' => 'Jl. Senopati No. 50, Jakarta Selatan',
                'tanggal_lahir' => '1990-07-25',
                'spesialisasi' => 'Stress, Kecemasan, dan Depresi',
                'pengalaman_tahun' => 8,
                'gelar' => 'M.Psi., Psikolog',
                'biaya_konsultasi' => 300000.00,
                'status_aktif' => 1,
            ],
            [
                'id_user' => 8,
                'alamat' => 'Jl. Kemang Raya No. 75, Jakarta Selatan',
                'tanggal_lahir' => '1987-11-30',
                'spesialisasi' => 'Keluarga, Anak, dan Remaja',
                'pengalaman_tahun' => 11,
                'gelar' => 'M.Psi., Psikolog',
                'biaya_konsultasi' => 350000.00,
                'status_aktif' => 1,
            ],
            [
                'id_user' => 9,
                'alamat' => 'Jl. Cikini No. 20, Jakarta Pusat',
                'tanggal_lahir' => '1983-09-10',
                'spesialisasi' => 'Depresi, Trauma, dan Kecemasan',
                'pengalaman_tahun' => 13,
                'gelar' => 'M.Psi., Psikolog',
                'biaya_konsultasi' => 400000.00,
                'status_aktif' => 1,
            ],
            [
                'id_user' => 10,
                'alamat' => 'Jl. Tebet Raya No. 40, Jakarta Selatan',
                'tanggal_lahir' => '1981-05-20',
                'spesialisasi' => 'Kecemasan, Depresi, dan OCD',
                'pengalaman_tahun' => 15,
                'gelar' => 'M.Psi., Psikolog',
                'biaya_konsultasi' => 450000.00,
                'status_aktif' => 1,
            ],
            [
                'id_user' => 11,
                'alamat' => 'Jl. Kuningan No. 60, Jakarta Selatan',
                'tanggal_lahir' => '1986-02-25',
                'spesialisasi' => 'Trauma, PTSD, dan Bipolar',
                'pengalaman_tahun' => 12,
                'gelar' => 'M.Psi., Psikolog',
                'biaya_konsultasi' => 350000.00,
                'status_aktif' => 1,
            ],
        ];

        foreach ($psikologs as $psikolog) {
            Psikolog::create($psikolog);
        }
    }
}