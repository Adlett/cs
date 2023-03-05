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

    public function getPlayersAttribute(){
//        return $this->belongsToMany(Player::class)->using(LeaguePlayers::class);
        return $this->hasManyThrough(Player::class, LeaguePlayers::class, 'player_id', 'id', 'id', 'league_id');
    }
}
