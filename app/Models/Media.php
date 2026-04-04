<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = ['url', 'public_id', 'name'];

    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
