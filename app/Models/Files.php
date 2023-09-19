<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Files
 *
 * @property int $id
 * @property int $type file, image etc.
 * @property string $file_name название файла в системе
 * @property string|null $origin_name Наименование файла на утройстве клиента
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Files newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Files newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Files query()
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereOriginName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Files extends Model
{
    const THUMBNAIL_DIR = 'thumbnails/';
    const ORIGIN_DIR = 'images/';

    const TYPE_IMAGE = 1;

    use HasFactory;

    public function getStorageNames()
    {
        return [
            'origin' => self::ORIGIN_DIR,
            'thumbnail' => self::THUMBNAIL_DIR,
        ];
    }
}
