<?php


namespace App\Http\Resources;

use App\Models\Leagues;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin Leagues
 */
class LeaguesListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        $avatar = $this->avatar_url ? Storage::disk('public')->url($this->avatar_url) : null;
        $banner = $this->avatar_url ? Storage::disk('public')->url($this->banner_url) : null;
        return [
            'id' => $this->id,
            'avatar' => $avatar,
            'banner' => $banner,
            'mode' => $this->mode,
            'name' => $this->name,
            'restrictions' => $this->restrictions,
            'prize_fund' => $this->prize_fund,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'description' => $this->description,
            'organizer' => $this->organizer,
        ];
    }
}
