<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AuctionEndingSoon  implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $auction;
    public $type;

    public function __construct(Auction $auction)
    {   
        $this->auction = $auction;
        $this->type = 'AuctionEndingSoon';
        $this->message = "Auction '{$auction->title}' will end in 5 minutes";
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->auction->id_user);
    }

    public function broadcastAs()
    {
        return 'auction.endingsoon'; 
    }
}