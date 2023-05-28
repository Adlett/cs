<?php


namespace App\Http\Resources;

use App\Models\TempMatch;
use App\Models\TempTeamPlayer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

/**
 * @mixin TempMatch
 */
class MatchListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        $currentPlayerId = 0;
        if(Auth::check()){
            $currentPlayerId = Auth::user()->id;
        }

        $playerExists = TempTeamPlayer::where('temp_match_id', $this->id)->where('player_id', $currentPlayerId)->exists();

        return [
            'map' => $this->map_id,
            'owner' => $this->ownerPlayer->nickname ?? '',
            'mode' => $this->mode,
            'name' => $this->name,
            'region_id' => null,
            'created_at' => $this->created_at,
            'has_password' => !$playerExists && $this->password !== null,
        ];
    }
}
