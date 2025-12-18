<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'nama',
        'id_game',
        'tipe',
        'mulai',
        'selesai',
        'status'
    ];

    protected $casts = [
        'mulai' => 'date',
        'selesai' => 'date'
    ];
}
