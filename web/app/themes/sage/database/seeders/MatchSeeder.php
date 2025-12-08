<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Country;
use App\Models\Competition;
use App\Models\Team;
use App\Models\Matches;

class MatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $italy = Country::create([
            'name' => 'Italy',
            'logo' => '/images/flags/it.svg',
        ]);

        $uk = Country::create([
            'name' => 'United Kingdom',
            'logo' => '/images/flags/us.svg',
        ]);

        $premierLeague = Competition::create([
            'name' => 'Premier League',
            'logo' => '/images/competitions/39.png',
        ]);

        $serieA = Competition::create([
            'name' => 'Serie A',
            'logo' => '/images/competitions/135.png',
        ]);

        $manUtd = Team::create([
            'competition_id' => $premierLeague->id,
            'country_id'     => $uk->id,
            'name'           => 'Manchester United',
            'logo'           => 'man-utd.png',
        ]);

        $manCity = Team::create([
            'competition_id' => $premierLeague->id,
            'country_id'     => $uk->id,
            'name'           => 'Manchester City',
            'logo'           => 'man-city.png',
        ]);

        $arsenal = Team::create([
            'competition_id' => $premierLeague->id,
            'country_id'     => $uk->id,
            'name'           => 'Arsenal',
            'logo'           => 'arsenal.png',
        ]);

        $chelsea = Team::create([
            'competition_id' => $premierLeague->id,
            'country_id'     => $uk->id,
            'name'           => 'Chelsea',
            'logo'           => 'chelsea.png',
        ]);

        Matches::create([
            'competition_id' => $premierLeague->id,
            'home_team_id'   => $manUtd->id,
            'away_team_id'   => $manCity->id,
            'status_id'      => 8, // End
            'match_time'     => time() - 86400, // Last day
            'home_scores'   => [2, 1, 0, 2, 5, 0, 0],
            'away_scores'   => [1, 1, 1, 1, 3, 0, 0],
        ]);

        Matches::create([
            'competition_id' => $premierLeague->id,
            'home_team_id'   => $arsenal->id,
            'away_team_id'   => $chelsea->id,
            'status_id'      => 1, // Not started
            'match_time'     => time() + 86400, // Next day
            'home_scores'   => [0, 0, 0, 0, -1, 0, 0],
            'away_scores'   => [0, 0, 0, 0, -1, 0, 0],
        ]);

        Matches::create([
            'competition_id' => $premierLeague->id,
            'home_team_id'   => $arsenal->id,
            'away_team_id'   => $chelsea->id,
            'status_id'      => 2, // First half
            'match_time'     => time(), // Now
            'home_scores'   => [0, 0, 0, 0, 0, 0, 0],
            'away_scores'   => [0, 0, 0, 0, 0, 0, 0],
        ]);
    }
}
