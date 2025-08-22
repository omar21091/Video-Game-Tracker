<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('reviews')->insert([
            [
                'user_id' => 1,
                'game_id' => 1,
                'rating' => 5,
                'review_text' => 'An absolutely amazing game with an incredible story.',
            ],
            [
                'user_id' => 2,
                'game_id' => 1,
                'rating' => 4,
                'review_text' => 'Great gameplay and music, but the pacing could be better.',
            ],
        ]);
    }
}
