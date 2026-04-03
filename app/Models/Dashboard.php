<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dashboard extends Model
{
    protected $fillable = [
        'user_id',
        'app',
        'name',
        'widgets',
    ];

    protected $casts = [
        'widgets' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
