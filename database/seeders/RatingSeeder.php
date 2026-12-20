<?php

namespace Database\Seeders;

use App\Models\Rating;
use Illuminate\Database\Seeder;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ratings = [
            [
                'id_konsultasi' => 1,
                'rating' => 1,
                'komentar' => 'Tidak membantu.',
            ],
        ];

        foreach ($ratings as $rating) {
            Rating::create($rating);
        }
    }
}