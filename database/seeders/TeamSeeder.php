<?php

namespace Database\Seeders;

use App\Enums\TeamGroup;
use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    private array $teamsByGroup = [
        TeamGroup::A->value => [
            ['name' => 'Mexico', 'code' => 'MEX', 'iso_code' => 'mx'],
            ['name' => 'Czechia', 'code' => 'CZE', 'iso_code' => 'cz'],
            ['name' => 'Korea Republic', 'code' => 'KOR', 'iso_code' => 'kr'],
            ['name' => 'South Africa', 'code' => 'RSA', 'iso_code' => 'za'],
        ],
        TeamGroup::B->value => [
            ['name' => 'Canada', 'code' => 'CAN', 'iso_code' => 'ca'],
            ['name' => 'Bosnia and Herzegovina', 'code' => 'BIH', 'iso_code' => 'ba'],
            ['name' => 'Qatar', 'code' => 'QAT', 'iso_code' => 'qa'],
            ['name' => 'Switzerland', 'code' => 'SUI', 'iso_code' => 'ch'],
        ],
        TeamGroup::C->value => [
            ['name' => 'Brazil', 'code' => 'BRA', 'iso_code' => 'br'],
            ['name' => 'Haiti', 'code' => 'HAI', 'iso_code' => 'ht'],
            ['name' => 'Morocco', 'code' => 'MAR', 'iso_code' => 'ma'],
            ['name' => 'Scotland', 'code' => 'SCO', 'iso_code' => 'gb-sct'],
        ],
        TeamGroup::D->value => [
            ['name' => 'USA', 'code' => 'USA', 'iso_code' => 'us'],
            ['name' => 'Australia', 'code' => 'AUS', 'iso_code' => 'au'],
            ['name' => 'Paraguay', 'code' => 'PAR', 'iso_code' => 'py'],
            ['name' => 'Türkiye', 'code' => 'TUR', 'iso_code' => 'tr'],
        ],
        TeamGroup::E->value => [
            ['name' => "Côte d'Ivoire", 'code' => 'CIV', 'iso_code' => 'ci'],
            ['name' => 'Curaçao', 'code' => 'CUW', 'iso_code' => 'cw'],
            ['name' => 'Ecuador', 'code' => 'ECU', 'iso_code' => 'ec'],
            ['name' => 'Germany', 'code' => 'GER', 'iso_code' => 'de'],
        ],
        TeamGroup::F->value => [
            ['name' => 'Japan', 'code' => 'JPN', 'iso_code' => 'jp'],
            ['name' => 'Netherlands', 'code' => 'NED', 'iso_code' => 'nl'],
            ['name' => 'Sweden', 'code' => 'SWE', 'iso_code' => 'se'],
            ['name' => 'Tunisia', 'code' => 'TUN', 'iso_code' => 'tn'],
        ],
        TeamGroup::G->value => [
            ['name' => 'Belgium', 'code' => 'BEL', 'iso_code' => 'be'],
            ['name' => 'Egypt', 'code' => 'EGY', 'iso_code' => 'eg'],
            ['name' => 'IR Iran', 'code' => 'IRN', 'iso_code' => 'ir'],
            ['name' => 'New Zealand', 'code' => 'NZL', 'iso_code' => 'nz'],
        ],
        TeamGroup::H->value => [
            ['name' => 'Cabo Verde', 'code' => 'CPV', 'iso_code' => 'cv'],
            ['name' => 'Saudi Arabia', 'code' => 'KSA', 'iso_code' => 'sa'],
            ['name' => 'Spain', 'code' => 'ESP', 'iso_code' => 'es'],
            ['name' => 'Uruguay', 'code' => 'URU', 'iso_code' => 'uy'],
        ],
        TeamGroup::I->value => [
            ['name' => 'France', 'code' => 'FRA', 'iso_code' => 'fr'],
            ['name' => 'Iraq', 'code' => 'IRQ', 'iso_code' => 'iq'],
            ['name' => 'Norway', 'code' => 'NOR', 'iso_code' => 'no'],
            ['name' => 'Senegal', 'code' => 'SEN', 'iso_code' => 'sn'],
        ],
        TeamGroup::J->value => [
            ['name' => 'Algeria', 'code' => 'ALG', 'iso_code' => 'dz'],
            ['name' => 'Argentina', 'code' => 'ARG', 'iso_code' => 'ar'],
            ['name' => 'Austria', 'code' => 'AUT', 'iso_code' => 'at'],
            ['name' => 'Jordan', 'code' => 'JOR', 'iso_code' => 'jo'],
        ],
        TeamGroup::K->value => [
            ['name' => 'Colombia', 'code' => 'COL', 'iso_code' => 'co'],
            ['name' => 'Congo DR', 'code' => 'COD', 'iso_code' => 'cd'],
            ['name' => 'Portugal', 'code' => 'POR', 'iso_code' => 'pt'],
            ['name' => 'Uzbekistan', 'code' => 'UZB', 'iso_code' => 'uz'],
        ],
        TeamGroup::L->value => [
            ['name' => 'Croatia', 'code' => 'CRO', 'iso_code' => 'hr'],
            ['name' => 'England', 'code' => 'ENG', 'iso_code' => 'gb-eng'],
            ['name' => 'Ghana', 'code' => 'GHA', 'iso_code' => 'gh'],
            ['name' => 'Panama', 'code' => 'PAN', 'iso_code' => 'pa'],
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
