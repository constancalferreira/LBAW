<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Auction;
use App\Models\Bid;

class AuctionEnded implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $auction;
    public $type;
    public $winningBid;
    public $recipientId;

    public function __construct(Auction $auction, ?Bid $winningBid = null, ?int $recipientId = null)
    {   
        $this->auction = $auction;
        $this->winningBid = $winningBid;
        $this->recipientId = $recipientId ?? $auction->id_user;
        $this->type = 'AuctionEnded';

        if ($winningBid) {
            $this->message = "Auction '{$auction->title}' has ended. Winning bid: €" . $winningBid->amount;
        } else {
            $this->message = "Auction '{$auction->title}' has ended with no bids.";
        }
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->recipientId);
    }

    public function broadcastAs()
    {
        return 'auction.ended';
    }

    public function broadcastWith()
    {
        return [
            'message' => $this->message,
            'type' => $this->type,
            'auction_id' => $this->auction->id,
            'winning_bid' => $this->winningBid ? ['id' => $this->winningBid->id, 'amount' => $this->winningBid->amount] : null,
        ];
    }
}