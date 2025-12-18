<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'judl',
        'nama_event',
        'id_game',
        'rank',
        'year'
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}
