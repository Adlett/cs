<?php

namespace App\Helpers;

use App\Models\Invite;
use App\Models\Player;
use Encore\Admin\Controllers\LogController;
use Illuminate\Support\Facades\Log;

class GetLobbyData
{

    public $data = null;

    protected array $invitedPlayerIds = [];



    public function __construct(public ?Player $currentPlayer = null)
    {
        if(!$currentPlayer){
            $currentPlayer = \Auth::user();
        }


        if(!$currentPlayer){
            return $this->data;
        }
//        dd($this->currentPlayer);
//        $currentPlayer = \Auth::user();
        $currentPlayerId = $currentPlayer->id;

        $lobbyData = null;

        $ownLobbyInvites = Invite::where('status', StatusHelper::INVITE_STATUS_APPROVED)
            ->where('inviter_id', $currentPlayerId)->get();

        if ($ownLobbyInvites->count()) {
            $lobbyData = [];
            foreach ($ownLobbyInvites as $invite) {
                $this->invitedPlayerIds[] = $invite->player_id;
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
        Log::error($this->data);
        Log::error($this->currentPlayer);
        return $lobbyData;
    }

    /**
     * @return array
     */
    public function getInvitedPlayerIds(): array
    {
        return $this->invitedPlayerIds;
    }
}
