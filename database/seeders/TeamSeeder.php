<?php

namespace Database\Seeders;

use App\Enums\Group;
use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    private array $teamsByGroup = [
        Group::A->value => [
            ['name' => 'Mexico', 'code' => 'MEX'],
            ['name' => 'Czechia', 'code' => 'CZE'],
            ['name' => 'Korea Republic', 'code' => 'KOR'],
            ['name' => 'South Africa', 'code' => 'RSA'],
        ],
        Group::B->value => [
            ['name' => 'Canada', 'code' => 'CAN'],
            ['name' => 'Bosnia and Herzegovina', 'code' => 'BIH'],
            ['name' => 'Qatar', 'code' => 'QAT'],
            ['name' => 'Switzerland', 'code' => 'SUI'],
        ],
        Group::C->value => [
            ['name' => 'Brazil', 'code' => 'BRA'],
            ['name' => 'Haiti', 'code' => 'HAI'],
            ['name' => 'Morocco', 'code' => 'MAR'],
            ['name' => 'Scotland', 'code' => 'SCO'],
        ],
        Group::D->value => [
            ['name' => 'USA', 'code' => 'USA'],
            ['name' => 'Australia', 'code' => 'AUS'],
            ['name' => 'Paraguay', 'code' => 'PAR'],
            ['name' => 'Türkiye', 'code' => 'TUR'],
        ],
        Group::E->value => [
            ['name' => "Côte d'Ivoire", 'code' => 'CIV'],
            ['name' => 'Curaçao', 'code' => 'CUW'],
            ['name' => 'Ecuador', 'code' => 'ECU'],
            ['name' => 'Germany', 'code' => 'GER'],
        ],
        Group::F->value => [
            ['name' => 'Japan', 'code' => 'JPN'],
            ['name' => 'Netherlands', 'code' => 'NED'],
            ['name' => 'Sweden', 'code' => 'SWE'],
            ['name' => 'Tunisia', 'code' => 'TUN'],
        ],
        Group::G->value => [
            ['name' => 'Belgium', 'code' => 'BEL'],
            ['name' => 'Egypt', 'code' => 'EGY'],
            ['name' => 'IR Iran', 'code' => 'IRN'],
            ['name' => 'New Zealand', 'code' => 'NZL'],
        ],
        Group::H->value => [
            ['name' => 'Cabo Verde', 'code' => 'CPV'],
            ['name' => 'Saudi Arabia', 'code' => 'KSA'],
            ['name' => 'Spain', 'code' => 'ESP'],
            ['name' => 'Uruguay', 'code' => 'URU'],
        ],
        Group::I->value => [
            ['name' => 'France', 'code' => 'FRA'],
            ['name' => 'Iraq', 'code' => 'IRQ'],
            ['name' => 'Norway', 'code' => 'NOR'],
            ['name' => 'Senegal', 'code' => 'SEN'],
        ],
        Group::J->value => [
            ['name' => 'Algeria', 'code' => 'ALG'],
            ['name' => 'Argentina', 'code' => 'ARG'],
            ['name' => 'Austria', 'code' => 'AUT'],
            ['name' => 'Jordan', 'code' => 'JOR'],
        ],
        Group::K->value => [
            ['name' => 'Colombia', 'code' => 'COL'],
            ['name' => 'Congo DR', 'code' => 'COD'],
            ['name' => 'Portugal', 'code' => 'POR'],
            ['name' => 'Uzbekistan', 'code' => 'UZB'],
        ],
        Group::L->value => [
            ['name' => 'Croatia', 'code' => 'CRO'],
            ['name' => 'England', 'code' => 'ENG'],
            ['name' => 'Ghana', 'code' => 'GHA'],
            ['name' => 'Panama', 'code' => 'PAN'],
        ],
    ];

    public function run(): void
    {
        foreach ($this->teamsByGroup as $group => $teams) {
            foreach ($teams as $team) {
                Team::create([...$team, 'group' => $group]);
            }
        }
    }
}
