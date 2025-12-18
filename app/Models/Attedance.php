<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attedance extends Model
{
    protected $fillable = [
        'id_event',
        'id_member',
        'status',
        'deskripsi'
    ];

    public function event()
    {
        $this->belongsTo(Event::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
