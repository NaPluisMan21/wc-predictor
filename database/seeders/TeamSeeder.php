<?php

namespace Database\Seeders;

use App\Models\Group;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    private array $teamsByGroup = [
        'A' => [
            ['name' => 'Mexico', 'code' => 'MEX'],
            ['name' => 'Czechia', 'code' => 'CZE'],
            ['name' => 'Korea Republic', 'code' => 'KOR'],
            ['name' => 'South Africa', 'code' => 'RSA'],
        ],
        'B' => [
            ['name' => 'Canada', 'code' => 'CAN'],
            ['name' => 'Bosnia and Herzegovina', 'code' => 'BIH'],
            ['name' => 'Qatar', 'code' => 'QAT'],
            ['name' => 'Switzerland', 'code' => 'SUI'],
        ],
        'C' => [
            ['name' => 'Brazil', 'code' => 'BRA'],
            ['name' => 'Haiti', 'code' => 'HAI'],
            ['name' => 'Morocco', 'code' => 'MAR'],
            ['name' => 'Scotland', 'code' => 'SCO'],
        ],
        'D' => [
            ['name' => 'USA', 'code' => 'USA'],
            ['name' => 'Australia', 'code' => 'AUS'],
            ['name' => 'Paraguay', 'code' => 'PAR'],
            ['name' => 'Türkiye', 'code' => 'TUR'],
        ],
        'E' => [
            ['name' => "Côte d'Ivoire", 'code' => 'CIV'],
            ['name' => 'Curaçao', 'code' => 'CUW'],
            ['name' => 'Ecuador', 'code' => 'ECU'],
            ['name' => 'Germany', 'code' => 'GER'],
        ],
        'F' => [
            ['name' => 'Japan', 'code' => 'JPN'],
            ['name' => 'Netherlands', 'code' => 'NED'],
            ['name' => 'Sweden', 'code' => 'SWE'],
            ['name' => 'Tunisia', 'code' => 'TUN'],
        ],
        'G' => [
            ['name' => 'Belgium', 'code' => 'BEL'],
            ['name' => 'Egypt', 'code' => 'EGY'],
            ['name' => 'IR Iran', 'code' => 'IRN'],
            ['name' => 'New Zealand', 'code' => 'NZL'],
        ],
        'H' => [
            ['name' => 'Cabo Verde', 'code' => 'CPV'],
            ['name' => 'Saudi Arabia', 'code' => 'KSA'],
            ['name' => 'Spain', 'code' => 'ESP'],
            ['name' => 'Uruguay', 'code' => 'URU'],
        ],
        'I' => [
            ['name' => 'France', 'code' => 'FRA'],
            ['name' => 'Iraq', 'code' => 'IRQ'],
            ['name' => 'Norway', 'code' => 'NOR'],
            ['name' => 'Senegal', 'code' => 'SEN'],
        ],
        'J' => [
            ['name' => 'Algeria', 'code' => 'ALG'],
            ['name' => 'Argentina', 'code' => 'ARG'],
            ['name' => 'Austria', 'code' => 'AUT'],
            ['name' => 'Jordan', 'code' => 'JOR'],
        ],
        'K' => [
            ['name' => 'Colombia', 'code' => 'COL'],
            ['name' => 'Congo DR', 'code' => 'COD'],
            ['name' => 'Portugal', 'code' => 'POR'],
            ['name' => 'Uzbekistan', 'code' => 'UZB'],
        ],
        'L' => [
            ['name' => 'Croatia', 'code' => 'CRO'],
            ['name' => 'England', 'code' => 'ENG'],
            ['name' => 'Ghana', 'code' => 'GHA'],
            ['name' => 'Panama', 'code' => 'PAN'],
        ],
    ];

    public function run(): void
    {
        foreach ($this->teamsByGroup as $groupName => $teams) {
            $group = Group::where('name', $groupName)->firstOrFail();

            foreach ($teams as $team) {
                $group->teams()->create($team);
            }
        }
    }
}
