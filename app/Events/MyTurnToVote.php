<?php

namespace App\Events;

use App\Models\Player;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MyTurnToVote //implements ShouldBroadcastNow
{
    //use Dispatchable, InteractsWithSockets, SerializesModels;


    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(public int $playerId, public string $pickType)
    {
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('my.turn_to_vote.' . $this->playerId);
    }

    public function broadcastAs()
    {
        return 'vetoe.my_turn';
    }

    public function broadcastWith()
    {
        return [
            'ban_or_pick' => $this->pickType,
            'player_id' => $this->playerId,
        ];
    }
}
