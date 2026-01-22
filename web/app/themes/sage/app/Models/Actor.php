<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actor extends Model
{
    protected $table = 'actors';
    protected $guarded = [];
    public $timestamps = false;

    public function trans()
    {
        return $this->hasOne(ActorTrans::class, 'actor_id')->where('locale', 'vi');
    }

    public function movies()
    {
        return $this->belongsToMany(
            Movie::class,
            'movie_actor',
            'actor_id',
            'movie_id'
        );
    }
}
