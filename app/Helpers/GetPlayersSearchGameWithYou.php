<?php

namespace App\Helpers;

use App\Models\Invite;
use App\Models\Player;
use App\Models\TempTeamPlayer;
use Illuminate\Support\Facades\Log;

class GetPlayersSearchGameWithYou
{

    public $data = null;



    public function __construct(public int $matchId)
    {
        $players = TempTeamPlayer::where('temp_match_id', $matchId)->with('player')->get();
        $result = [];
        foreach ($players as $tempPlayer) {
            $result[] = [
                'nickname' => $tempPlayer->player?->nickname,
                'country_id' => $tempPlayer->player?->country_id,
                'avatar' => $tempPlayer->player?->avatarUrl(),
                'player_id' => $tempPlayer->player_id,
            ];
        }
        $this->data = $result;
//        Log::error($this->data);
//        Log::error($this->currentPlayer);
        return $result;
    }
}
