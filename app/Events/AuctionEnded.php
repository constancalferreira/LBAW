<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Auction;
use App\Models\Bid;

class AuctionEnded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $auction;
    public $type;
    public $winningBid;

    public function __construct(Auction $auction, $winningBid = null)
    {   
        $this->auction = $auction;
        $this->winningBid = $winningBid;
        $this->type = 'AuctionEnded';

        if ($winningBid) {
            $this->message = "Auction '{$auction->title}' has ended. Winning bid: €" . $winningBid->amount;
        } else {
            $this->message = "Auction '{$auction->title}' has ended with no bids.";
        }
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->auction->id_user);
    }

    public function broadcastAs()
    {
        return 'auction.ended';
    }
}