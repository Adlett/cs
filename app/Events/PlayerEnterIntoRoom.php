<?php

namespace App\Events;

use App\Models\Player;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PlayerEnterIntoRoom //implements ShouldBroadcastNow
{
    //use Dispatchable, InteractsWithSockets, SerializesModels;


    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(public int $matchId, public Player $player, public string $side)
    {
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('player.entered_in_room.' . $this->matchId);
    }

    public function broadcastAs()
    {
        return 'player.entered_in_room';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->matchId,
            'nickname' => $this->player->nickname,
            'player_id' => $this->player->id,
            'side' => $this->side,
        ];
    }
}
