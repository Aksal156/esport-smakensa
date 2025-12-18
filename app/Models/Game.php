<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    public function role()
    {
        return $this->hasMany(GameRole::class);
    }

    public function member()
    {
        return $this->hasMany(Member::class);
    }

    public function event()
    {
        return $this->hasMany(Event::class);
    }

    public function achievement()
    {
        return $this->hasMany(Achievement::class);
    }
}
