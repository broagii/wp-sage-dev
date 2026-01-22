<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieTrans extends Model
{
    protected $table = 'movie_trans';
    protected $guarded = [];
    public $timestamps = false;

    public function movie()
    {
        return $this->belongsTo(Movie::class, 'movie_id');
    }
}
