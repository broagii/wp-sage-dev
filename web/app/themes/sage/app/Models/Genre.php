<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $table = 'genres';
    protected $guarded = [];
    public $timestamps = false;

    public function trans()
    {
        return $this->hasOne(GenreTrans::class, 'genre_id')->where('locale', 'vi');
    }

    public function movies()
    {
        return $this->belongsToMany(
            Movie::class,
            'movie_genre',
            'genre_id',
            'movie_id'
        );
    }
}
