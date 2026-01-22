<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $table = 'countries';
    protected $guarded = [];
    public $timestamps = false;

    public function trans()
    {
        return $this->hasOne(CountryTrans::class, 'country_id')->where('locale', 'vi');
    }

    public function movies()
    {
        return $this->belongsToMany(
            Movie::class,
            'movie_country',
            'country_id',
            'movie_id'
        );
    }
}
