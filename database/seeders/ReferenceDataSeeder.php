<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            StageSeeder::class,
            TeamSeeder::class,
            PlayerSeeder::class,
            FixtureSeeder::class,
            QuestionSeeder::class,
        ]);
    }
}
