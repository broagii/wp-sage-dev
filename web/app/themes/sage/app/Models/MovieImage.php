<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieImage extends Model
{
    protected $table = 'movie_images';
    protected $guarded = [];
    public $timestamps = false;

    public function movie()
    {
        return $this->belongsTo(Movie::class, 'movie_id');
    }
}
