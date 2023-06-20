<?php

namespace App\Events;

use App\Models\Invite;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InviteCreated //implements ShouldBroadcastNow
{
    //use Dispatchable, InteractsWithSockets, SerializesModels;


    public Invite $invite;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Invite $invite)
    {
        $this->invite = $invite;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('my_invites.' . $this->invite->player_id);
    }

    public function broadcastAs()
    {
        return 'invite.created';
    }

    public function broadcastWith()
    {
        $invite = $this->invite;
        return [
            'id' => $invite->id,
            'inviter' => data_get($invite, 'inviter.nickname'),
            'inviter_id' => $invite->inviter_id,
        ];
    }
}
