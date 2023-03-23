<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="Team",
 *     required={"name"},
 *     @OA\Property(
 *      property="id",
 *      type="integer",
 *     readOnly=true,
 *     description="идентификатор"
 *  ),
 *     @OA\Property(
 *      property="name",
 *      type="string",
 *     description="Наименование"
 *  ),
 *     @OA\Property(
 *      property="avatar_img_id",
 *      type="integer",
 *     description="Аватар"
 *  ),
 *     @OA\Property(
 *      property="banner_img_id",
 *      type="integer",
 *     description="Баннер"
 *  ),
 *     @OA\Property(
 *      property="country_id",
 *      type="integer",
 *     description="Страна"
 *  ),
 *     @OA\Property(
 *      property="players",
 *     type="array",
 *     readOnly=true,
 *     @OA\Items(
 *          ref="#components/schemas/Player"
 *     )
 *  )
 *)
 */
class Team extends Model
{
    use HasFactory;

    public function getPlayersAttribute()
    {
        return $this->hasMany(Player::class, 'team_id', 'id');
    }
}
