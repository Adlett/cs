<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Team
 *
 * @OA\Schema (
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
 * )
 * @property int $id
 * @property string $name
 * @property int $country_id
 * @property int $avatar_img_id
 * @property int $banner_img_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $players
 * @method static \Database\Factories\TeamFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Team newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Team newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Team query()
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereAvatarImgId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereBannerImgId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Team extends Model
{
    use HasFactory;

    public function getPlayersAttribute()
    {
        return $this->hasMany(Player::class, 'team_id', 'id');
    }
}
