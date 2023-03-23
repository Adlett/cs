<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


/**
 * @OA\Schema(
 *     schema="League",
 *     @OA\Property(
 *      property="id",
 *      type="integer",
 *     readOnly=true,
 *     description="идентификатор"
 *  ),
 *     @OA\Property(
 *      property="name",
 *      type="string",
 *     description="Название"
 *  ),
 *     @OA\Property(
 *      property="banner_img_id",
 *      type="integer",
 *     description="ссылка на баннер"
 *  ),
 * @OA\Property(
 *      property="avatar_img_id",
 *      type="integer",
 *     description="ссылка на аватар"
 *  ),
 * @OA\Property(
 *      property="mode",
 *      type="integer",
 *     description="режим (5vs5)"
 *  ),
 * @OA\Property(
 *      property="prize_fund",
 *      type="integer",
 *     description="призовой фонд"
 *  ),
 * @OA\Property(
 *      property="start_date",
 *      type="date",
 *     description="дата начала"
 *  ),
 * @OA\Property(
 *      property="end_date",
 *      type="date",
 *     description="дата окнчания"
 *  ),
 * @OA\Property(
 *      property="restrictions",
 *      type="integer",
 *     description="ограничения"
 *  ),
 * @OA\Property(
 *      property="status",
 *      type="integer",
 *     description="Статус"
 *  ),
 * @OA\Property(
 *      property="description",
 *      type="string",
 *     description="описание"
 *  ),
 * @OA\Property(
 *      property="organizer",
 *      type="string",
 *     description="организатор"
 *  ),
 * @OA\Property(
 *      property="players",
 *     type="array",
 *     readOnly=true,
 *     @OA\Items(
 *          ref="#components/schemas/Player"
 *     )
 *  )
 * )
 *
 */
class Leagues extends Model
{

    use HasFactory;
    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    protected $fillable = ['name'];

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
