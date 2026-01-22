<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieSource extends Model
{
    protected $table = 'movie_sources';
    protected $guarded = [];
    public $timestamps = false;

    public function movie()
    {
        return $this->belongsTo(Movie::class, 'movie_id');
    }
}
