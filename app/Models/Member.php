<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'id_user',
        'nis',
        'nama',
        'kelas',
        'foto',
        'id_game',
        'id_role_game',
        'ign',
        'id_account_game',
        'status',
        'joined_at'
    ];

    protected $casts = [
        'joined_at' => 'date'
    ];
}
