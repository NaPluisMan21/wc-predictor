<?php

namespace Database\Seeders;

use App\Models\Fixture;
use App\Models\Prediction;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ReferenceDataSeeder::class);

        User::factory()->admin()->create([
            'username' => 'admin',
            'email' => 'admin@example.com',
        ]);

        $aiUsers = collect([
            ['username' => 'ChatGPT', 'email' => 'chatgpt@ai.local'],
            ['username' => 'Claude', 'email' => 'claude@ai.local'],
        ])->map(fn (array $attributes) => User::factory()->ai()->create($attributes));

        $fixtureIds = Fixture::pluck('id');
        foreach ($aiUsers as $aiUser) {
            foreach ($fixtureIds as $fixtureId) {
                Prediction::factory()->create([
                    'user_id' => $aiUser->id,
                    'fixture_id' => $fixtureId,
                ]);
            }
        }
    }
}
