<?php

namespace App\Events;

use App\Models\Invite;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InviteProcessed //implements ShouldBroadcastNow
{
    //use Dispatchable, InteractsWithSockets, SerializesModels;


    public Invite $invite;
    public bool $accepted;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Invite $invite, $accepted = true)
    {
        $this->invite = $invite;
        $this->accepted = $accepted;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('invite.' . $this->invite->id);
    }

    public function broadcastAs()
    {
        return 'invite.processed';
    }

    public function broadcastWith()
    {
        $invite = $this->invite;
        return [
            'id' => $invite->id,
            'accepted' => $this->accepted,
        ];
    }
}
