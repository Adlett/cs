<?php

namespace App\Helpers;

use App\Models\Invite;
use App\Models\Player;
use Illuminate\Support\Facades\Log;

class GetLobbyData
{

    public $data = null;

    protected array $invitedPlayerIds = [];
    protected array $inviteIdsCreatedByPlayer = [];
    protected array $otherInviteIds = [];//приглашения других участников лобби
    protected array $otherInvitePlayerIds = [];//другие участники лобби


    public function __construct(public ?Player $player = null)
    {
        if (!$player) {
            $player = \Auth::user();
        }


        if (!$player) {
            return $this->data;
        }
//        dd($this->currentPlayer);
//        $currentPlayer = \Auth::user();
        $playerId = $player->id;

        $lobbyData = null;

        $ownLobbyInvites = Invite::where(function($q){
            $q->where('status', StatusHelper::INVITE_STATUS_APPROVED)
                ->orWhere('status', StatusHelper::INVITE_STATUS_SEARCH_MATCH);
        })
            ->where('inviter_id', $playerId)->get();

        if ($ownLobbyInvites->count()) {
            $lobbyData = [];
            foreach ($ownLobbyInvites as $invite) {
                $this->invitedPlayerIds[] = $invite->player_id;
                $this->inviteIdsCreatedByPlayer = $invite->id;
                $lobbyData[] = [
                    'nickname' => $invite->player?->nickname,
                    'player_id' => $invite->player_id,
                    'country_id' => $invite->player?->country_id,
                    'avatar' => $invite->player?->avatarUrl(),
                    'is_creator' => false,
                ];
                $this->otherInviteIds[] = $invite->id;
                $this->otherInvitePlayerIds[] = $invite->player_id;
            }

            $lobbyData[] = [
                'nickname' => $player->nickname,
                'player_id' => $playerId,
                'country_id' => $player->country_id,
                'avatar' => $player->avatarUrl(),
                'is_creator' => true,
            ];
        } else {
            $notMyLobbyInvite = Invite::where(function($q){
                $q->where('status', StatusHelper::INVITE_STATUS_APPROVED)
                    ->orWhere('status', StatusHelper::INVITE_STATUS_SEARCH_MATCH);
            })
                ->where('player_id', $playerId)->first();

            if ($notMyLobbyInvite) {
                $notMyLobbyAllInvites = Invite::where(function($q){
                    $q->where('status', StatusHelper::INVITE_STATUS_APPROVED)
                        ->orWhere('status', StatusHelper::INVITE_STATUS_SEARCH_MATCH);
                })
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
                    $this->otherInviteIds[] = $invite->id;
                    $this->otherInvitePlayerIds[] = $invite->player_id;
                }

                $lobbyData[] = [
                    'nickname' => $notMyLobbyInvite->inviter?->nickname,
                    'player_id' => $notMyLobbyInvite->inviter_id,
                    'country_id' => $notMyLobbyInvite->inviter?->country_id,
                    'avatar' => $notMyLobbyInvite->inviter?->avatarUrl(),
                    'is_creator' => true,
                ];
                $this->otherInviteIds[] = $notMyLobbyInvite->id;
                $this->otherInvitePlayerIds[] = $notMyLobbyInvite->player_id;
            }
        }
        $this->data = $lobbyData;
//        Log::error($this->data);
//        Log::error($this->player);
        return $lobbyData;
    }

    /**
     * @return array
     */
    public function getInvitedPlayerIds(): array
    {
        return $this->invitedPlayerIds;
    }

    /**
     * @return array
     */
    public function getInviteIdsCreatedByPlayer(): array
    {
        return $this->inviteIdsCreatedByPlayer;
    }

    /**
     * @return array
     */
    public function getOtherInviteIds(): array
    {
        return $this->otherInviteIds;
    }
}
