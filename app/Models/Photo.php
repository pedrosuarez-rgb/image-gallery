<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = ['title', 'path', 'album_id'];

    public function album()
    {
        return $this->belongsTo(Album::class);
    }
}