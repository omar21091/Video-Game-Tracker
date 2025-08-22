<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class WishlistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('wishlist')->insert([
            ['user_id' => 1, 'game_id' => 1],
            ['user_id' => 1, 'game_id' => 2],
            ['user_id' => 2, 'game_id' => 1],
        ]);
    }
}
