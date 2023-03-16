<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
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
 * @OA\Property(
 *      property="map",
 *      type="string",
 *     description="Карта"
 *  ),
 *
 * @OA\Property(
 *      property="ban_or_pick",
 *      type="string",
 *     description="Запрет или голосование ('BAN', 'PICK')",
 *     enum={"BAN", "PICK"}
 *  ),
 * )
 *
 */
class Vetoe extends Model
{
    use HasFactory;
}
