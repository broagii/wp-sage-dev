<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keyword extends Model
{
    protected $table = 'keywords';
    protected $guarded = [];
    public $timestamps = false;

    public function trans()
    {
        return $this->hasOne(KeywordTrans::class, 'keyword_id')->where('locale', 'vi');
    }

    public function movies()
    {
        return $this->belongsToMany(
            Movie::class,
            'movie_keyword',
            'keyword_id',
            'movie_id'
        );
    }
}
