<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $fillable = [
        'id_user',
        'nama',
        'position',
        'foto',
        'no_telp',
    ];

    public function user()
    {
       return $this->belongsTo(User::class);
    }
}
