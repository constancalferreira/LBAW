<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Bid;

class AuctionWinned implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $bid;
    public $type;

    public function __construct(Bid $bid)
    {   
        $this->bid = $bid;
        $this->message = "Auction won: {$bid->auction->title}";
        $this->type = 'AuctionWon';
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->bid->auction->id_user);
    }

    public function broadcastAs()
    {
        return 'auction.winned';
    }
}
