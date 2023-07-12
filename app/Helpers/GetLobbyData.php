<?php

namespace App\Helpers;

use App\Models\Invite;
use App\Models\Player;

class GetLobbyData
{

    public $data = null;



    public function __construct(public ?Player $currentPlayer = null)
    {
        if(!$this->currentPlayer){
            $this->currentPlayer = \Auth::user();
        }


        if(!$this->currentPlayer){
            $this->currentPlayer = Player::find(3);
        }
//        dd($this->currentPlayer);
//        $currentPlayer = \Auth::user();
        $currentPlayerId = $this->currentPlayer->id;

        $lobbyData = null;

        $ownLobbyInvites = Invite::where('status', StatusHelper::INVITE_STATUS_APPROVED)
            ->where('inviter_id', $currentPlayerId)->get();

        if ($ownLobbyInvites->count()) {
            $lobbyData = [];
            foreach ($ownLobbyInvites as $invite) {
                $lobbyData[] = [
                    'nickname' => $invite->player?->nickname,
                    'player_id' => $invite->player_id,
                    'country_id' => $invite->player?->country_id,
                    'avatar' => $invite->player?->avatarUrl(),
                    'is_creator' => false,
                ];
            }

            $lobbyData[] = [
                'nickname' => $currentPlayer->nickname,
                'player_id' => $currentPlayerId,
                'country_id' => $currentPlayer->country_id,
                'avatar' => $currentPlayer->avatarUrl(),
                'is_creator' => true,
            ];
        } else {
            $notMyLobbyInvite = Invite::where('status', StatusHelper::INVITE_STATUS_APPROVED)
                ->where('player_id', $currentPlayerId)->first();

            if ($notMyLobbyInvite) {
                $notMyLobbyAllInvites = Invite::where('status', StatusHelper::INVITE_STATUS_APPROVED)
                    ->where('inviter_id', $notMyLobbyInvite->inviter_id)->get();

                $lobbyData = [];
                foreach ($notMyLobbyAllInvites as $invite) {
                    $lobbyData[] = [
                        'nickname' => $invite->player?->nickname,
                        'player_id' => $invite->player_id,
                        'country_id' => $invite->player?->country_id,
                        'avatar' => $invite->player?->avatarUrl(),
                        'is_creator' => false,
                    ];
                }

                $lobbyData[] = [
                    'nickname' => $notMyLobbyInvite->inviter?->nickname,
                    'player_id' => $notMyLobbyInvite->inviter_id,
                    'country_id' => $notMyLobbyInvite->inviter?->country_id,
                    'avatar' => $notMyLobbyInvite->inviter?->avatarUrl(),
                    'is_creator' => true,
                ];
            }
        }
        $this->data = $lobbyData;
        return $lobbyData;
    }
}
