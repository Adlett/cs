<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leagues extends Model
{

    use HasFactory;
    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    protected function getPlayersAttribute()
    {
        return $this->hasManyThrough(
            Player::class,
            LeaguePlayers::class,
            'league_id',
            'id',
            'id',
            'player_id',
        )->get()->toArray();
    }

}
