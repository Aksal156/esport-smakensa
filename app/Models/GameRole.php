<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameRole extends Model
{
    protected $fillable = [
        'id_game',
        'name'
    ];

    public function game()
    {
       return $this->belongsTo(Game::class);
    }

    public function members()
    {
       return $this->hasMany(Member::class);
    }
}
