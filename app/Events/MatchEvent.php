<?php

namespace App\Events;

use App\Models\Player;
use App\Models\TempMatch;
use App\Models\TempTeamPlayer;
use App\Models\Vetoe;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MatchEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    const TYPE_GAME_ACCEPTED = 'game_accepted';
    const TYPE_GAME_FOUND = 'game_found';
    const TYPE_PLAYER_ENTER_INTO_ROOM = 'player_enter_into_room';
    const TYPE_PLAYER_EXITED_FROM_ROOM = 'player_exited_from_room';
    const TYPE_PLAYER_DROPPED = 'player_dropped';
    const TYPE_VOTE_CREATED = 'vote_created';
    const TYPE_MY_TURN_TO_VOTE = 'my_turn_to_vote';
    const TYPE_PLAYER_SEARCH_GAME_WITH_YOU = 'player_search_game_with_you';
    const TYPE_GAME_IS_READY = 'game_is_ready';

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(
        public Player  $player,
        public int     $matchId,
        public string  $type,
        public ?string $side = null,
        public ?Vetoe  $vetoe = null,
        public ?string $pickType = null,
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
        return new PrivateChannel('match.' . $this->matchId);
    }

    public function broadcastAs()
    {
        return 'match.data';
    }

    public function broadcastWith()
    {
        return match ($this->type) {
             self::TYPE_PLAYER_EXITED_FROM_ROOM, self::TYPE_PLAYER_DROPPED => [
                'type' => $this->type,
                'data' => [
                    'match_id' => $this->matchId,
                    'player_id' => $this->player->id,
                ],
            ],
            self::TYPE_GAME_ACCEPTED => [
                'type' => $this->type,
                'data' => [
                    'match_id' => $this->matchId,
                    'player_id' => $this->player?->id,
                    'avatar' => $this->player?->avatarUrl(),
                ],
            ],
            self::TYPE_GAME_FOUND => [
                'type' => $this->type,
                'data' => [
                    'match_id' => $this->matchId,
                ],
            ],
            self::TYPE_PLAYER_ENTER_INTO_ROOM => [
                'type' => $this->type,
                'data' => [
                    'match_id' => $this->matchId,
                    'nickname' => $this->player?->nickname,
                    'player_id' => $this->player?->id,
                    'side' => $this->side,
                    'avatar' => $this->player?->avatarUrl(),
                ],
            ],
            self::TYPE_VOTE_CREATED => [
                'type' => $this->type,
                'data' => [
                    'vetoe_id' => $this->vetoe->id,
                    'map' => $this->vetoe->map,
                    'ban_or_pick' => $this->vetoe->ban_or_pick,
                ],
            ],
            self::TYPE_MY_TURN_TO_VOTE => [
                'type' => $this->type,
                'data' => [
                    'ban_or_pick' => $this->pickType,
                    'player_id' => $this->player->id,
                ],
            ],
            self::TYPE_PLAYER_SEARCH_GAME_WITH_YOU => [
                'type' => $this->type,
                'data' => $this->getOtherPlayers(),
            ],
            self::TYPE_GAME_IS_READY => [
                'type' => $this->type,
                'data' => $this->getMatchServerData(),
            ]
        };
    }

    private function getOtherPlayers(): array
    {
        $players = TempTeamPlayer::where('temp_match_id', $this->matchId)->with('player')->get();
        $result = [];
        foreach ($players as $tempPlayer) {
            $result[] = [
                'nickname' => $tempPlayer->player?->nickname,
                'country_id' => $tempPlayer->player?->country_id,
                'avatar' => $tempPlayer->player?->avatarUrl(),
            ];
        }
        return $result;
    }

    private function getMatchServerData():array
    {
        $match = TempMatch::find($this->matchId);
        return [
            'ip' => $match?->server_ip,
            'port' => $match?->server_port,
        ];
    }
}
