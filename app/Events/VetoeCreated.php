<?php

namespace App\Events;

use App\Models\Vetoe;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VetoeCreated //implements ShouldBroadcastNow
{
    //use Dispatchable, InteractsWithSockets, SerializesModels;


    public Vetoe $vetoe;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Vetoe $vetoe)
    {
        $this->vetoe = $vetoe;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('match.vetoes.' . $this->vetoe->match_id);
    }

    public function broadcastAs()
    {
        return 'vetoe.created';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->vetoe->id,
            'map' => $this->vetoe->map,
            'ban_or_pick' => $this->vetoe->ban_or_pick,
        ];
    }
}
