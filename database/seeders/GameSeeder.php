<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('games')->insert([
            [
                'title' => 'Xenoblade Chronicles',
                'year' => 2010,
                'company' => 'Monolith Soft',
                'description' => 'The story of Xenoblade Chronicles starts off by showing the battle between Mechonis and Bionis, two gods fighting for all eternity.',
                'user_id' => 1, // Matches user with ID 1
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
            [
                'title' => 'The Legend of Zelda: Breath of the Wild',
                'year' => 2017,
                'company' => 'Nintendo',
                'description' => 'An open-world action-adventure game that redefines the Zelda series with freedom and exploration.',
                'user_id' => 2, // Matches user with ID 2
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
            [
                'title' => 'Super Mario Odyssey',
                'year' => 2017,
                'company' => 'Nintendo',
                'description' => 'A 3D platformer where Mario explores worlds to rescue Princess Peach from Bowser.',
                'user_id' => 1, // Matches user with ID 1
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
            [
                'title' => 'Elden Ring',
                'year' => 2022,
                'company' => 'FromSoftware',
                'description' => 'An action role-playing game in a vast open world with a dark fantasy setting.',
                'user_id' => 2, // Matches user with ID 2
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
         
        ]);
    }
}
