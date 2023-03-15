<?php

namespace App\Models;

use App\Contracts\PlayerContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $table = 'players';

    protected $fillable = [
        PlayerContract::FIELD_NICKNAME,
        PlayerContract::FIELD_RATING,
        PlayerContract::FIELD_WIN_RATE,
        PlayerContract::FIELD_COUNTRY_ID,
        PlayerContract::FIELD_CITY_ID,
        PlayerContract::FIELD_STEAM_ID,
    ];

    protected $hidden = [
        PlayerContract::FIELD_USER_ID,
        'laravel_through_key'
    ];

    public function getLeaguesAttribute()
    {
        return $this->hasManyThrough(
            Leagues::class,
            LeaguePlayers::class,
            'player_id',
            'id',
            'id',
            'league_id',
        )->get()->toArray();
    }
}
