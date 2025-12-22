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

    /**
     * @var string
     */
    public $message;
    /**
     * @var \App\Events\Auction
     */
    public $auction;
    public $type = 'AuctionEndingSoon';

    public function __construct(Auction $auction)
    {   
        $this->auction = $auction;
        $this->message = "Auction '{$auction->title}' will end in 5 minutes";
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->auction->id_user);
    }

    public function broadcastAs(): string
    {
        return 'auction.endingsoon'; 
    }
}