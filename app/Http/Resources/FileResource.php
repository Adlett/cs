<?php

namespace App\Http\Resources;

use App\Models\Files;
use App\Modules\Files\Models\File;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin File
 */
class FileResource extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return static::getData($this->resource);
    }

    public static function getData(Files $model)
    {
        $storageNames = $model->getStorageNames();
        $array = [];
        foreach ($storageNames as $name => $storage){
            $array[$name] = Storage::disk('public')->url($storage . $model->file_name);
        }

        return array_merge([
            'id' => $model->id,
            'name' => $model->origin_name,
            'origin' => Storage::disk('public')->url($storage . $model->file_name)
        ], $array);
    }
}
