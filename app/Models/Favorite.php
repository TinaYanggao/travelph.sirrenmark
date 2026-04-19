<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = [
        'user_id',
        'spot_id',
        'name',
        'location',
        'type',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}