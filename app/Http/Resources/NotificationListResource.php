<?php


namespace App\Http\Resources;

use App\Models\Friendship;
use App\Models\Map;
use App\Models\TempMatch;
use App\Models\Vetoe;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Friendship
 */
class NotificationListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        $currentPlayerId = \Auth::user()->id;
        $result = [
            'info' => [
                'mode' => $this->mode,
                'format' => $this->format,
                'name' => $this->name,
                'ip' => $this->server_ip,
                'port' => $this->server_port,
                'ping' => 175,//todo
            ],
            'team1' => [],
            'team2' => [],
            'maps' => [],
        ];

        $currentTeamId = null;
        $teamType = null;

        foreach ($this->team1->players as $player) {
            if ($player->player_id == $currentPlayerId && $player->is_captain) {
                $currentTeamId = $player->temp_team_id;
                $teamType = 'team1';
            }
            $result['team1'][] = [
                'player_id' => $player->player_id,
                'nickname' => $player->player?->nickname,
                'avatar' => $player->player?->avatarUrl(),
                'country_id' => $player->player?->country_id,
            ];
        }

        foreach ($this->team2->players as $player) {
            if ($player->player_id == $currentPlayerId && $player->is_captain) {
                $currentTeamId = $player->temp_team_id;
                $teamType = 'team2';
            }
            $result['team2'][] = [
                'player_id' => $player->player_id,
                'nickname' => $player->player?->nickname,
                'avatar' => $player->player?->avatarUrl(),
                'country_id' => $player->player?->country_id,
            ];
        }

        $allMaps = Map::getModels();

        foreach ($allMaps as $map) {
            $result['maps'][] = [
                'name' => $map->name,
                'display_name' => $map->display_name,
                'veto' => Vetoe::where('match_id', $this->id)->where('map', $map->name)->value('ban_or_pick'),
            ];
        }

        /*
         * если формат предназначен для голосования (best of 5 or best of 3) и если текущий пользователь капитан одной из команд
         * */
        if ($currentTeamId && ($this->format == TempMatch::FORMAT_BEST_OF_3 || $this->format == TempMatch::FORMAT_BEST_OF_5)) {
            $vetoes = Vetoe::where('match_id', $this->id)->orderBy('id', 'desc')->get();

            $vetoesCount = $vetoes->count();
            if ($vetoesCount < 6 && (($vetoesCount == 0 && $teamType == 'team1') || $vetoes->first()->team_id != $currentTeamId)) {
                if ($this->format == TempMatch::FORMAT_BEST_OF_5) {
                    if ($vetoesCount > 1) {
                        $pickType = 'pick';
                    } else {
                        $pickType = 'ban';
                    }
                } else {
                    if ($vetoesCount < 2) {
                        $pickType = 'ban';
                    } elseif($vetoesCount < 4) {
                        $pickType = 'pick';
                    } else {
                        $pickType = 'ban';
                    }
                }

                $result['veto'] = [
                    'player_id' => $currentPlayerId,
                    'type' => $pickType,
                ];
            }
        }


        return $result;
    }
}
