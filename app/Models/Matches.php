<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


/**
 * App\Models\Matches
 *
 * @OA\Schema (
 *     schema="Match",
 *     required={"mode", "region_id"},
 *     @OA\Property(
 *      property="id",
 *      type="integer",
 *     readOnly=true,
 *     description="идентификатор"
 *  ),
 *     @OA\Property(
 *      property="mode",
 *      type="integer",
 *     description="Режим"
 *  ),
 *     @OA\Property(
 *      property="region_id",
 *      type="integer",
 *     description="Регион"
 *  ),
 *     @OA\Property(
 *      property="format",
 *      type="integer",
 *     description="Формат"
 *  ),
 * @OA\Property (
 *      property="ip_address",
 *      type="string",
 *     description="IP адрес"
 *  ),
 * @OA\Property (
 *      property="team1_id",
 *      type="integer",
 *     description="Команда 1"
 *  ),
 * @OA\Property (
 *      property="team2_id",
 *      type="integer",
 *     description="Команда 2"
 *  ),
 *     @OA\Property(
 *      property="status",
 *      type="integer",
 *     description="Статус"
 *  ),
 * )
 * @property int $id
 * @property int $mode Режим
 * @property int $region_id Регион
 * @property int $format Формат
 * @property string|null $ip_address
 * @property int $status
 * @property int|null $team1_id teams.id
 * @property int|null $team2_id teams.id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\MatchesFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Matches newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Matches newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Matches query()
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereRegionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereTeam1Id($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereTeam2Id($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Matches extends Model
{
    use HasFactory;

    const MODE_5_VS_5 = 1;
    const MODE_1_VS_1 = 2;

    protected $fillable = ['mode', 'region_id', 'format', 'status'];
}
