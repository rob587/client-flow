<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NuovoMessaggio implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public TicketMessage $messaggio) {}

    public function broadcastOn(): array
    {
        return [
            new Channel("ticket.{$this->messaggio->ticket_id}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'nuovo.messaggio';
    }

    public function broadcastWith(): array
    {
        return [
            'id'         => $this->messaggio->id,
            'messaggio'  => $this->messaggio->messaggio,
            'ticket_id'  => $this->messaggio->ticket_id,
            'user'       => [
                'id'   => $this->messaggio->user->id,
                'name' => $this->messaggio->user->name,
            ],
            'created_at' => $this->messaggio->created_at,
        ];
    }
}
