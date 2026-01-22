<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $table = 'movies';
    protected $guarded = [];
    public $timestamps = false;

    public function trans()
    {
        return $this->hasOne(MovieTrans::class, 'movie_id')->where('locale', 'vi');
    }

    public function genres()
    {
        return $this->belongsToMany(
            Genre::class,
            'movie_genre',
            'movie_id',
            'genre_id'
        );
    }

    public function countries()
    {
        return $this->belongsToMany(
            Country::class,
            'movie_country',
            'movie_id',
            'country_id'
        );
    }

    public function actors()
    {
        return $this->belongsToMany(
            Actor::class,
            'movie_actor',
            'movie_id',
            'actor_id'
        );
    }

    public function keywords()
    {
        return $this->belongsToMany(
            Keyword::class,
            'movie_keyword',
            'movie_id',
            'keyword_id'
        );
    }

    public function images()
    {
        return $this->hasMany(MovieImage::class, 'movie_id');
    }

    public function sources()
    {
        return $this->hasMany(MovieSource::class, 'movie_id');
    }

    public function source()
    {
        return $this->hasOne(MovieSource::class, 'movie_id');
    }
}
