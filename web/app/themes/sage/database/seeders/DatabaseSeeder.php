<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Database\Seeders\MatchSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MatchSeeder::class,
        ]);
    }
}