<?php

namespace Database\Seeders;

use App\Models\Fixture;
use App\Models\Prediction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            StageSeeder::class,
            TeamSeeder::class,
            FixtureSeeder::class,
        ]);

        User::factory()->admin()->create([
            'username' => 'admin',
            'email' => 'admin@example.com',
        ]);

        $aiUsers = collect([
            User::firstOrCreate(
                ['email' => 'chatgpt@ai.local'],
                [
                    'username' => 'ChatGPT',
                    'email_verified_at' => now(),
                    'is_ai' => true,
                ]
            ),
            User::firstOrCreate(
                ['email' => 'claude@ai.local'],
                [
                    'username' => 'Claude',
                    'email_verified_at' => now(),
                    'is_ai' => true,
                ]
            ),
        ]);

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
