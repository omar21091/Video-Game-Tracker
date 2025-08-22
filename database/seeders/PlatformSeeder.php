<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class PlatformSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('platforms')->insert([
            ['name' => 'PlayStation 1'],
            ['name' => 'PlayStation 2'],
            ['name' => 'PlayStation 3'],
            ['name' => 'PlayStation 4'],
            ['name' => 'PlayStation 5'],
            ['name' => 'Xbox'],
            ['name' => 'Xbox 360'],
            ['name' => 'Xbox One'],
            ['name' => 'Xbox Series X'],
            ['name' => 'Xbox Series S'],
            ['name' => 'Nintendo 64'],
            ['name' => 'Nintendo GameCube'],
            ['name' => 'Nintendo Wii'],
            ['name' => 'Nintendo Wii U'],
            ['name' => 'Nintendo Switch'],
            ['name' => 'PC'],
            ['name' => 'Sega Dreamcast'],
            ['name' => 'Sega Genesis'],
            ['name' => 'PlayStation Portable (PSP)'],
            ['name' => 'PlayStation Vita'],
            ['name' => 'Super Nintendo Entertainment System (SNES)'],
            ['name' => 'Nintendo Entertainment System (NES)'],
            ['name' => 'Game Boy'],
            ['name' => 'Game Boy Advance'],
            ['name' => 'Game Boy Color'],
        ]);
    }
}
