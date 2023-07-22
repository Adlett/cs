<?php

namespace App\Helpers;

use App\Models\Invite;
use App\Models\Player;
use App\Models\TempTeamPlayer;

class GetCurrentData
{
    public $data;
    public function __construct()
    {
        /* @var $player Player */
        $currentPlayer = \Auth::user();
        $currentPlayerId = $currentPlayer->id;

        $invite = Invite::where('player_id', $currentPlayerId)->where('status', StatusHelper::INVITE_STATUS_NEW)->first();

        $inviteInfo = null;
        if ($invite) {
            $inviteInfo = [
                'id' => $invite->id,
                'inviter' => $invite->inviter?->nickname,
                'inviter_id' => $invite->inviter_id,
                'avatar' => $invite->inviter?->avatarUrl(),
            ];
        }


        $searchInfo = null;

        $searchMatchPlayer = TempTeamPlayer::where('player_id', '=', $currentPlayerId)
            ->where('status', '=', StatusHelper::MATCH_STATUS_SEARCH)
            ->first();

//        Log::error(RemoteTeamHelper::create($searchMatchPlayer->team));

        $acceptGame = false;
        if ($searchMatchPlayer) {
            $searchInfo = ['start_time' => $searchMatchPlayer->created_at];

            $service = new GetPlayersSearchGameWithYou($searchMatchPlayer->temp_match_id);
            $searchMatchPlayer['players'] = $service->data;
//            $otherPlayers = TempTeamPlayer::where('temp_match_id', $searchMatchPlayer->temp_match_id)->with('player')->get();
//            foreach ($otherPlayers as $player) {
//                $searchInfo['players'][] = data_get($player, 'player.nickname');
//            }

            $acceptGame = data_get($searchMatchPlayer, 'tempMatch.status') == StatusHelper::MATCH_STATUS_WAIT_ACCEPT_GAME;
        }

        $myInvites = Invite::where('inviter_id', $currentPlayerId)->where('status', StatusHelper::INVITE_STATUS_NEW)->get();

        $myInvites2 = null;

        if ($myInvites->count()) {
            $myInvites2 = $myInvites->map(function ($item) {

                return [
                    'invite_id' => $item->id,
                    'player_id' => $item->player_id,
                    'status' => $item->status,
                ];

//                return [$item->player_id => $item->status];
            });
        }
        $this->data = [
            'search' => $searchInfo,
            'received_invites' => $inviteInfo,
            'accept_game' => $acceptGame,
            'accept_game_id' => data_get($searchMatchPlayer, 'temp_match_id'),
            'sent_invites' => $myInvites2,
            'lobby_data' => ((array)new GetLobbyData())['data'],
        ];

        return $this->data;
    }

}
