<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="Tournament",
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
 *      property="banner_img_id",
 *      type="integer",
 *     description="Баннер"
 *  ),
 *     @OA\Property(
 *      property="start_date",
 *      type="datetime",
 *     description="Дата начала"
 *  ),
 * @OA\Property(
 *      property="end_date",
 *      type="datetime",
 *     description="Дата конца"
 *  ),
 *
 * @OA\Property(
 *      property="status",
 *      type="integer",
 *     description="Статус"
 *  ),
 * @OA\Property(
 *      property="description",
 *      type="string",
 *     description="Описание"
 *  )
 *)
 */
class Tournaments extends Model
{
    use HasFactory;
}
