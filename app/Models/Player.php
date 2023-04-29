<?php

namespace App\Models;

use App\Contracts\PlayerContract;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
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
 *      property="name",
 *      type="string",
 *     description="Имя"
 *  ),
 *     @OA\Property(
 *      property="surname",
 *      type="string",
 *     description="Фамилия"
 *  ),
 *     @OA\Property(
 *      property="birth_date",
 *      type="date",
 *     description="Дата рождения"
 *  ),
 *     @OA\Property(
 *      property="sex",
 *      type="integer",
 *     description="Пол"
 *  ),
 *     @OA\Property(
 *      property="avatar_id",
 *      type="integer",
 *     description="Аватар"
 *  ),
 *
 *)
 */
class Player extends \Illuminate\Foundation\Auth\User
{
    use HasFactory, HasApiTokens;

    const SEX_MAN = 1;
    const SEX_WOMAN = 2;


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
        PlayerContract::FIELD_UPDATED_AT,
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

    public function getTopPlace()
    {
        $data = Player::query()->select(DB::raw('row_number() over (ORDER BY rating asc) as num, id'))->get()->mapWithKeys(function($item){
            return [$item->id => $item->num];
        });
        return $data[$this->id];
    }

    public static function sexList()
    {
        return [
            self::SEX_MAN => 'Мужской',
            self::SEX_WOMAN => 'Женский',
        ];
    }
}
