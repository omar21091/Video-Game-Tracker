<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('profiles')->insert([
            [
                'user_id' => 1,
                'bio' => 'A passionate gamer and reviewer.',
                'avatar_url' => 'https://example.com/avatars/john.png',
                'total_reviews' => 1,
                'total_wishlist' => 2,
                'total_games_reviewed' => 1,
            ],
            [
                'user_id' => 2,
                'bio' => 'Loves RPGs and story-driven games.',
                'avatar_url' => 'https://example.com/avatars/jane.png',
                'total_reviews' => 1,
                'total_wishlist' => 1,
                'total_games_reviewed' => 1,
            ],
        ]);
    }
}
