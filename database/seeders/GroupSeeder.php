<?php

namespace Database\Seeders;

use App\Models\Group;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public function run(): void
    {
        foreach (range('A', 'L') as $name) {
            Group::create(['name' => $name]);
        }
    }
}
