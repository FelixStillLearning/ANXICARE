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
                'rating' => 5,
                'komentar' => 'Sangat membantu dan profesional.',
            ],
            [
                'id_konsultasi' => 2,
                'rating' => 4,
                'komentar' => 'Konsultasi yang baik, tetapi bisa lebih baik lagi.',
            ],
            [
                'id_konsultasi' => 3,
                'rating' => 5,
                'komentar' => 'Psikolog sangat ramah dan mengerti masalah saya.',
            ],
            [
                'id_konsultasi' => 4,
                'rating' => 3,
                'komentar' => 'Cukup membantu, tetapi ada beberapa hal yang kurang jelas.',
            ],
            [
                'id_konsultasi' => 5,
                'rating' => 4,
                'komentar' => 'Konsultasi yang baik dan informatif.',
            ],
            [
                'id_konsultasi' => 6,
                'rating' => 5,
                'komentar' => 'Sangat puas dengan hasil konsultasi.',
            ],
            [
                'id_konsultasi' => 7,
                'rating' => 4,
                'komentar' => 'Psikolog sangat membantu dan memberikan solusi yang baik.',
            ],
            [
                'id_konsultasi' => 8,
                'rating' => 3,
                'komentar' => 'Konsultasi cukup baik, tetapi bisa lebih mendalam.',
            ],
            [
                'id_konsultasi' => 9,
                'rating' => 5,
                'komentar' => 'Sangat membantu dan memberikan banyak wawasan.',
            ],
            [
                'id_konsultasi' => 10,
                'rating' => 4,
                'komentar' => 'Konsultasi yang baik dan memberikan solusi yang tepat.',
            ],
        ];

        foreach ($ratings as $rating) {
            Rating::create($rating);
        }
    }
}