<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class GamePlatformSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('game_platform')->insert([
            ['game_id' => 1, 'platform_id' => 1], // Xenoblade Chronicles on PC
            ['game_id' => 1, 'platform_id' => 4], // Xenoblade Chronicles on Switch
        ]);
    }
}
