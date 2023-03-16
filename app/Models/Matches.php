<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


/**
 * @OA\Schema(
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
 * @OA\Property(
 *      property="ip_address",
 *      type="string",
 *     description="IP адрес"
 *  ),
 *
 * @OA\Property(
 *      property="team1_id",
 *      type="integer",
 *     description="Команда 1"
 *  ),
 * @OA\Property(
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
 *
 */
class Matches extends Model
{
    use HasFactory;

    const MODE_5_VS_5 = 1;
    const MODE_1_VS_1 = 2;

    protected $fillable = ['mode', 'region_id', 'format', 'status'];
}
