<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Tournaments
 *
 * @OA\Schema (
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
 * @OA\Property (
 *      property="end_date",
 *      type="datetime",
 *     description="Дата конца"
 *  ),
 * @OA\Property (
 *      property="status",
 *      type="integer",
 *     description="Статус"
 *  ),
 * @OA\Property (
 *      property="description",
 *      type="string",
 *     description="Описание"
 *  )
 * )
 * @property int $id
 * @property string $name
 * @property int|null $banner_img_id files.id
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int|null $status
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\TournamentsFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments query()
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereBannerImgId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Tournaments extends Model
{
    use HasFactory;
}
