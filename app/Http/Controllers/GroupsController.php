<?php

namespace App\Http\Controllers;

use App\Enums\StageCode;
use App\Enums\TeamGroup;
use App\Models\Fixture;
use App\Models\Stage;
use App\Models\Team;
use Illuminate\View\View;

class GroupsController extends Controller
{
    public function __invoke(): View
    {
        $groupStageIds = Stage::whereIn('code', [StageCode::GroupR1, StageCode::GroupR2, StageCode::GroupR3])
            ->pluck('id');

        $fixtures = Fixture::whereIn('stage_id', $groupStageIds)
            ->with(['homeTeam', 'awayTeam'])
            ->orderBy('kickoff_at', 'asc')
            ->get();

        $teamsByGroup = Team::all()->groupBy(fn ($t) => $t->group->value);

        $groups = collect(TeamGroup::cases())->map(function ($group) use ($fixtures, $teamsByGroup) {
            $groupFixtures = $fixtures->filter(fn ($f) => $f->homeTeam?->group === $group);

            $standings = ($teamsByGroup[$group->value] ?? collect())->map(function ($team) use ($groupFixtures) {
                $p = $w = $d = $l = $gf = $ga = $pts = 0;

                foreach ($groupFixtures as $fixture) {
                    if ($fixture->home_score === null) {
                        continue;
                    }

                    if ($fixture->home_team_id === $team->id) {
                        $p++;
                        $gf += $fixture->home_score;
                        $ga += $fixture->away_score;
                        if ($fixture->home_score > $fixture->away_score) {
                            $w++;
                            $pts += 3;
                        } elseif ($fixture->home_score === $fixture->away_score) {
                            $d++;
                            $pts++;
                        } else {
                            $l++;
                        }
                    } elseif ($fixture->away_team_id === $team->id) {
                        $p++;
                        $gf += $fixture->away_score;
                        $ga += $fixture->home_score;
                        if ($fixture->away_score > $fixture->home_score) {
                            $w++;
                            $pts += 3;
                        } elseif ($fixture->away_score === $fixture->home_score) {
                            $d++;
                            $pts++;
                        } else {
                            $l++;
                        }
                    }
                }

                return ['team' => $team, 'p' => $p, 'w' => $w, 'd' => $d, 'l' => $l, 'gf' => $gf, 'ga' => $ga, 'gd' => $gf - $ga, 'pts' => $pts];
            })->sort(function ($a, $b) {
                if ($a['pts'] !== $b['pts']) {
                    return $b['pts'] - $a['pts'];
                }
                if ($a['gd'] !== $b['gd']) {
                    return $b['gd'] - $a['gd'];
                }

                return $b['gf'] - $a['gf'];
            })->values();

            return ['group' => $group, 'standings' => $standings, 'fixtures' => $groupFixtures->values()];
        });

        return view('groups', compact('groups'));
    }
}
