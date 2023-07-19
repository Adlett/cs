<?php

namespace App\Events;

use App\Helpers\GetLobbyData;
use App\Models\Invite;
use App\Models\Player;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PlayerEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    const TYPE_INVITE_CREATED = 'invite_created';
    const TYPE_MY_INVITE_PROCESSED = 'my_invite_processed';
    const TYPE_PLAYER_EXITED_FROM_LOBBY = 'player_exited_from_lobby';
    const TYPE_CREATOR_EXITED_FROM_LOBBY = 'creator_exited_from_lobby';

    const TYPE_LOBBY_DATA = 'lobby_data';
    const TYPE_START_SEARCH_MATCH = 'start_search_match';

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(
        public Player $player,
        public string $type,
        public bool $accepted = true,
        public ?Invite $invite = null,
        public $exitedPlayerId = null,
        public $searchMatchId = null,
    )
    {
        //
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PresenceChannel('player.' . $this->player->id);
    }

    public function broadcastAs()
    {
        return 'player.data';
    }

    public function broadcastWith()
    {
        return match ($this->type) {
//            self::TYPE_MY_INVITE_PROCESSED => [
//                'type' => $this->type,
//                'data' => [
//                    'invite_id' => $this->invite?->id,
//                    'accepted' => $this->accepted,
//                    'nickname' => $this->invite?->player?->nickname,
//                    'player_id' => $this->invite?->player_id,
//                    'avatar' => $this->invite?->player?->avatarUrl(),
//                ],
//            ],
            self::TYPE_INVITE_CREATED => [
                'type' => $this->type,
                'data' => [
                    'invite_id' => $this->invite?->id,
                    'inviter' => $this->invite?->inviter?->nickname,
                    'inviter_id' => $this->invite?->inviter_id,
                    'avatar' => $this->invite?->inviter?->avatarUrl(),
                ],
            ],
//            self::TYPE_PLAYER_EXITED_FROM_LOBBY, self::TYPE_CREATOR_EXITED_FROM_LOBBY => [
//                'type' => $this->type,
//                'data' => [
//                    'player_id' => $this->exitedPlayerId,
//                ],
//            ],
            self::TYPE_LOBBY_DATA => [
                'type' => $this->type,
            ] + (array) new GetLobbyData($this->player),
            self::TYPE_START_SEARCH_MATCH => [
                'type' => $this->type,
                'data' => [
                    'match_id' => $this->searchMatchId,
                ]
            ]
        };
    }
}
