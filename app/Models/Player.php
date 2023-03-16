<?php

namespace App\Models;

use App\Contracts\PlayerContract;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

/**
 * @OA\Schema(
 *     schema="Player",
 *     @OA\Property(
 *      property="id",
 *      type="integer",
 *     readOnly=true,
 *     description="идентификатор"
 *  ),
 *     @OA\Property(
 *      property="nickname",
 *      type="string",
 *     description="Ник"
 *  ),
 *     @OA\Property(
 *      property="rating",
 *      type="integer",
 *     description="MMR"
 *  ),
 *     @OA\Property(
 *      property="win_rate",
 *      type="float",
 *     description="Процент побед"
 *  ),
 * @OA\Property(
 *      property="country_id",
 *      type="integer",
 *     description="Страна"
 *  ),
 *
 * @OA\Property(
 *      property="city_id",
 *      type="integer",
 *     description="Город"
 *  ),
 * @OA\Property(
 *      property="steam_id",
 *      type="string",
 *     description="Steam ID"
 *  ),
 *     @OA\Property(
 *      property="team_id",
 *      type="integer",
 *     description="Команда"
 *  ),
 *     @OA\Property(
 *      property="leagues",
 *     ref="#components/schemas/League"
 *  )
 *)
 */
class Player extends \Illuminate\Foundation\Auth\User
{
    use HasFactory, HasApiTokens;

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
