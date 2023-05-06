<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


/**
 * App\Models\Leagues
 *
 * @OA\Schema (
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
 * @OA\Property (
 *      property="avatar_img_id",
 *      type="integer",
 *     description="ссылка на аватар"
 *  ),
 * @OA\Property (
 *      property="mode",
 *      type="integer",
 *     description="режим (5vs5)"
 *  ),
 * @OA\Property (
 *      property="prize_fund",
 *      type="integer",
 *     description="призовой фонд"
 *  ),
 * @OA\Property (
 *      property="start_date",
 *      type="date",
 *     description="дата начала"
 *  ),
 * @OA\Property (
 *      property="end_date",
 *      type="date",
 *     description="дата окнчания"
 *  ),
 * @OA\Property (
 *      property="restrictions",
 *      type="integer",
 *     description="ограничения"
 *  ),
 * @OA\Property (
 *      property="status",
 *      type="integer",
 *     description="Статус"
 *  ),
 * @OA\Property (
 *      property="description",
 *      type="string",
 *     description="описание"
 *  ),
 * @OA\Property (
 *      property="organizer",
 *      type="string",
 *     description="организатор"
 *  ),
 * @OA\Property (
 *      property="players",
 *     type="array",
 *     readOnly=true,
 *     @OA\Items(
 *          ref="#components/schemas/Player"
 *     )
 *  )
 * )
 * @property int $id
 * @property string $name
 * @property int|null $banner_img_id files.id
 * @property int|null $avatar_img_id files.id
 * @property int|null $mode Режим
 * @property int|null $prize_fund Призовой фонд
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int|null $restrictions Ограничения
 * @property int|null $status
 * @property string|null $description
 * @property string|null $organizer Организатор
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\LeaguesFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues query()
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereAvatarImgId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereBannerImgId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereOrganizer($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues wherePrizeFund($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereRestrictions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereUpdatedAt($value)
 * @mixin \Eloquent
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
