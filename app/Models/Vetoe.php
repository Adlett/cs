<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Vetoe
 *
 * @OA\Schema (
 *     schema="Vetoe",
 *     required={"mode", "region_id"},
 *     @OA\Property(
 *      property="id",
 *      type="integer",
 *     readOnly=true,
 *     description="идентификатор"
 *  ),
 *     @OA\Property(
 *      property="team_id",
 *      type="integer",
 *     description="Команда"
 *  ),
 *     @OA\Property(
 *      property="player_id",
 *      type="integer",
 *     description="Игрок"
 *  ),
 *     @OA\Property(
 *      property="match_id",
 *      type="integer",
 *     description="Матч"
 *  ),
 * @OA\Property (
 *      property="map",
 *      type="string",
 *     description="Карта"
 *  ),
 * @OA\Property (
 *      property="ban_or_pick",
 *      type="string",
 *     description="Запрет или голосование ('ban', 'pick')",
 *     enum={"ban", "pick"}
 *  ),
 * )
 * @property int $id
 * @property int|null $team_id
 * @property int|null $player_id
 * @property int|null $match_id
 * @property string|null $map
 * @property string $ban_or_pick
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\VetoeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe query()
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereBanOrPick($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereMap($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereMatchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe wherePlayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereTeamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereUpdatedAt($value)
 * @property int|null $remote_id
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereRemoteId($value)
 * @mixin \Eloquent
 */
class Vetoe extends Model
{

    protected $fillable = [
        'match_id',
        'ban_or_pick',
        'map'

    ];
    use HasFactory;
}
