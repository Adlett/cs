<?php


namespace App\Http\Resources;

use App\Contracts\PlayerContract;
use App\Models\Files;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin Player
*/
class PlayerListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->{PlayerContract::FIELD_ID},
            'nickname' => $this->{PlayerContract::FIELD_NICKNAME},
            'avatar' => $this->avatarUrl(),
        ];
    }
}
