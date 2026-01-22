<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GenreTrans extends Model
{
    protected $table = 'genre_trans';
    protected $guarded = [];
    public $timestamps = false;

    public function genre()
    {
        return $this->belongsTo(Genre::class, 'genre_id');
    }
}
