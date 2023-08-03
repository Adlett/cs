<?php

namespace App\Services;

use App\Events\MatchEvent;
use App\Helpers\GetLobbyData;
use App\Helpers\RemoteMatchHelper;
use App\Helpers\StatusHelper;
use App\Models\Invite;
use App\Models\Player;
use App\Models\TempMatch;
use App\Models\TempTeamPlayer;

class MatchService
{

    public function stopSearch(Player $player)
    {
        $tempTeamPlayer = TempTeamPlayer::where('player_id', $player->id)
            ->where('status', StatusHelper::TEMP_PLAYER_STATUS_SEARCH)
            ->first();
        if($tempTeamPlayer){
            $matchId = $tempTeamPlayer->temp_match_id;
            $tempTeamPlayer->delete();

            $service = new GetLobbyData($player);
            TempTeamPlayer::whereIn('player_id', $service->getOtherInvitePlayerIds())
                ->where('status', StatusHelper::TEMP_PLAYER_STATUS_SEARCH)
                ->delete();

            Invite::where('id', $service->getOtherInviteIds())->update(['status' => StatusHelper::INVITE_STATUS_APPROVED]);

            if(!TempTeamPlayer::where('temp_match_id', $matchId)->exists()){
                $match = TempMatch::find($matchId);
                if($match){
                    if(RemoteMatchHelper::cancel($match->remote_id)){
                        $match->delete();
                    }
                }
            }

            broadcast(new MatchEvent($player, $matchId, MatchEvent::TYPE_PLAYER_SEARCH_GAME_WITH_YOU))->toOthers();
        }
    }

}
