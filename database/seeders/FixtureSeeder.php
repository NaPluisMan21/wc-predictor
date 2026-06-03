<?php

namespace Database\Seeders;

use App\Enums\StageCode;
use App\Models\Fixture;
use App\Models\Stage;
use App\Models\Team;
use Illuminate\Database\Seeder;

class FixtureSeeder extends Seeder
{
    public function run(): void
    {
        $stages = Stage::all()->keyBy(fn ($s) => $s->code->value);
        $teams = Team::all()->keyBy('code');

        foreach ($this->fixtures() as $data) {
            Fixture::create([
                'stage_id' => $stages[$data['stage']->value]->id,
                'home_team_id' => isset($data['home']) ? $teams[$data['home']]->id : null,
                'away_team_id' => isset($data['away']) ? $teams[$data['away']]->id : null,
                'kickoff_at' => $data['kickoff'],
            ]);
        }
    }

    private function fixtures(): array
    {
        return [
            // Group stage - Round 1
            ['stage' => StageCode::GroupR1, 'home' => 'MEX', 'away' => 'RSA', 'kickoff' => '2026-06-11T19:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'KOR', 'away' => 'CZE', 'kickoff' => '2026-06-12T02:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'CAN', 'away' => 'BIH', 'kickoff' => '2026-06-12T19:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'USA', 'away' => 'PAR', 'kickoff' => '2026-06-13T01:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'HAI', 'away' => 'SCO', 'kickoff' => '2026-06-14T01:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'AUS', 'away' => 'TUR', 'kickoff' => '2026-06-14T04:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'BRA', 'away' => 'MAR', 'kickoff' => '2026-06-13T22:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'QAT', 'away' => 'SUI', 'kickoff' => '2026-06-13T19:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'CIV', 'away' => 'ECU', 'kickoff' => '2026-06-14T23:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'GER', 'away' => 'CUW', 'kickoff' => '2026-06-14T17:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'NED', 'away' => 'JPN', 'kickoff' => '2026-06-14T20:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'SWE', 'away' => 'TUN', 'kickoff' => '2026-06-15T02:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'KSA', 'away' => 'URU', 'kickoff' => '2026-06-15T22:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'ESP', 'away' => 'CPV', 'kickoff' => '2026-06-15T16:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'IRN', 'away' => 'NZL', 'kickoff' => '2026-06-16T01:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'BEL', 'away' => 'EGY', 'kickoff' => '2026-06-15T19:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'FRA', 'away' => 'SEN', 'kickoff' => '2026-06-16T19:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'IRQ', 'away' => 'NOR', 'kickoff' => '2026-06-16T22:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'ARG', 'away' => 'ALG', 'kickoff' => '2026-06-17T01:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'AUT', 'away' => 'JOR', 'kickoff' => '2026-06-17T04:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'GHA', 'away' => 'PAN', 'kickoff' => '2026-06-17T23:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'ENG', 'away' => 'CRO', 'kickoff' => '2026-06-17T20:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'POR', 'away' => 'COD', 'kickoff' => '2026-06-17T17:00:00Z'],
            ['stage' => StageCode::GroupR1, 'home' => 'UZB', 'away' => 'COL', 'kickoff' => '2026-06-18T02:00:00Z'],

            // Group stage - Round 2
            ['stage' => StageCode::GroupR2, 'home' => 'CZE', 'away' => 'RSA', 'kickoff' => '2026-06-18T16:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'SUI', 'away' => 'BIH', 'kickoff' => '2026-06-18T19:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'CAN', 'away' => 'QAT', 'kickoff' => '2026-06-18T22:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'MEX', 'away' => 'KOR', 'kickoff' => '2026-06-19T01:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'BRA', 'away' => 'HAI', 'kickoff' => '2026-06-20T00:30:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'SCO', 'away' => 'MAR', 'kickoff' => '2026-06-19T22:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'TUR', 'away' => 'PAR', 'kickoff' => '2026-06-20T03:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'USA', 'away' => 'AUS', 'kickoff' => '2026-06-19T19:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'GER', 'away' => 'CIV', 'kickoff' => '2026-06-20T20:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'ECU', 'away' => 'CUW', 'kickoff' => '2026-06-21T00:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'NED', 'away' => 'SWE', 'kickoff' => '2026-06-20T17:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'TUN', 'away' => 'JPN', 'kickoff' => '2026-06-21T04:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'URU', 'away' => 'CPV', 'kickoff' => '2026-06-21T22:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'ESP', 'away' => 'KSA', 'kickoff' => '2026-06-21T16:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'BEL', 'away' => 'IRN', 'kickoff' => '2026-06-21T19:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'NZL', 'away' => 'EGY', 'kickoff' => '2026-06-22T01:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'NOR', 'away' => 'SEN', 'kickoff' => '2026-06-23T00:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'FRA', 'away' => 'IRQ', 'kickoff' => '2026-06-22T21:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'ARG', 'away' => 'AUT', 'kickoff' => '2026-06-22T17:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'JOR', 'away' => 'ALG', 'kickoff' => '2026-06-23T03:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'ENG', 'away' => 'GHA', 'kickoff' => '2026-06-23T20:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'PAN', 'away' => 'CRO', 'kickoff' => '2026-06-23T23:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'POR', 'away' => 'UZB', 'kickoff' => '2026-06-23T17:00:00Z'],
            ['stage' => StageCode::GroupR2, 'home' => 'COL', 'away' => 'COD', 'kickoff' => '2026-06-24T02:00:00Z'],

            // Group stage - Round 3
            ['stage' => StageCode::GroupR3, 'home' => 'SCO', 'away' => 'BRA', 'kickoff' => '2026-06-24T22:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'MAR', 'away' => 'HAI', 'kickoff' => '2026-06-24T22:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'SUI', 'away' => 'CAN', 'kickoff' => '2026-06-24T19:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'BIH', 'away' => 'QAT', 'kickoff' => '2026-06-24T19:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'CZE', 'away' => 'MEX', 'kickoff' => '2026-06-25T01:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'RSA', 'away' => 'KOR', 'kickoff' => '2026-06-25T01:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'CUW', 'away' => 'CIV', 'kickoff' => '2026-06-25T20:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'ECU', 'away' => 'GER', 'kickoff' => '2026-06-25T20:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'JPN', 'away' => 'SWE', 'kickoff' => '2026-06-25T23:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'TUN', 'away' => 'NED', 'kickoff' => '2026-06-25T23:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'TUR', 'away' => 'USA', 'kickoff' => '2026-06-26T02:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'PAR', 'away' => 'AUS', 'kickoff' => '2026-06-26T02:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'NOR', 'away' => 'FRA', 'kickoff' => '2026-06-26T19:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'SEN', 'away' => 'IRQ', 'kickoff' => '2026-06-26T19:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'EGY', 'away' => 'IRN', 'kickoff' => '2026-06-27T03:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'NZL', 'away' => 'BEL', 'kickoff' => '2026-06-27T03:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'CPV', 'away' => 'KSA', 'kickoff' => '2026-06-27T00:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'URU', 'away' => 'ESP', 'kickoff' => '2026-06-27T00:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'PAN', 'away' => 'ENG', 'kickoff' => '2026-06-27T21:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'CRO', 'away' => 'GHA', 'kickoff' => '2026-06-27T21:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'ALG', 'away' => 'AUT', 'kickoff' => '2026-06-28T02:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'JOR', 'away' => 'ARG', 'kickoff' => '2026-06-28T02:00:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'COL', 'away' => 'POR', 'kickoff' => '2026-06-27T23:30:00Z'],
            ['stage' => StageCode::GroupR3, 'home' => 'COD', 'away' => 'UZB', 'kickoff' => '2026-06-27T23:30:00Z'],

            // Round of 32
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-06-28T19:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-06-29T20:30:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-06-30T01:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-06-29T17:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-06-30T21:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-06-30T17:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-07-01T01:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-07-01T16:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-07-02T00:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-07-01T20:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-07-02T23:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-07-02T19:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-07-03T03:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-07-03T22:00:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-07-04T01:30:00Z'],
            ['stage' => StageCode::RoundOf32, 'kickoff' => '2026-07-03T18:00:00Z'],

            // Round of 16
            ['stage' => StageCode::RoundOf16, 'kickoff' => '2026-07-04T21:00:00Z'],
            ['stage' => StageCode::RoundOf16, 'kickoff' => '2026-07-04T17:00:00Z'],
            ['stage' => StageCode::RoundOf16, 'kickoff' => '2026-07-05T20:00:00Z'],
            ['stage' => StageCode::RoundOf16, 'kickoff' => '2026-07-06T00:00:00Z'],
            ['stage' => StageCode::RoundOf16, 'kickoff' => '2026-07-06T19:00:00Z'],
            ['stage' => StageCode::RoundOf16, 'kickoff' => '2026-07-07T00:00:00Z'],
            ['stage' => StageCode::RoundOf16, 'kickoff' => '2026-07-07T16:00:00Z'],
            ['stage' => StageCode::RoundOf16, 'kickoff' => '2026-07-07T20:00:00Z'],

            // Quarter-Finals
            ['stage' => StageCode::QuarterFinals, 'kickoff' => '2026-07-09T20:00:00Z'],
            ['stage' => StageCode::QuarterFinals, 'kickoff' => '2026-07-10T19:00:00Z'],
            ['stage' => StageCode::QuarterFinals, 'kickoff' => '2026-07-11T21:00:00Z'],
            ['stage' => StageCode::QuarterFinals, 'kickoff' => '2026-07-12T01:00:00Z'],

            // Semi-Finals
            ['stage' => StageCode::SemiFinals, 'kickoff' => '2026-07-14T19:00:00Z'],
            ['stage' => StageCode::SemiFinals, 'kickoff' => '2026-07-15T19:00:00Z'],

            // Bronze Final
            ['stage' => StageCode::BronzeFinal, 'kickoff' => '2026-07-18T21:00:00Z'],

            // Final
            ['stage' => StageCode::Final, 'kickoff' => '2026-07-19T19:00:00Z'],
        ];
    }
}
