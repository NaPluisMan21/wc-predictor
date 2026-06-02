<?php

namespace Database\Seeders;

use App\Enums\StageCode;
use App\Models\Stage;
use Illuminate\Database\Seeder;

class StageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (StageCode::cases() as $index => $code) {
            Stage::create([
                'code' => $code,
                'sort_order' => $index + 1,
            ]);
        }
    }
}
