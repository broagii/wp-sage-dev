<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Matches extends Model
{
    protected $table = 'matches';

    use HasUuids;

    protected $fillable = [
        'competition_id',
        'home_team_id',
        'away_team_id',
        'status_id',
        'match_time',
        'home_scores',
        'away_scores',
    ];

    protected $casts = [
        'home_scores' => 'array',
        'away_scores' => 'array',
        'match_time' => 'datetime',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function hometeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayteam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }
}