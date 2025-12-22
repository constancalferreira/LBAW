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

    /**
     * @var string
     */
    public $message;
    /**
     * @var \App\Models\Auction
     */
    public $auction;
    public $type = 'AuctionEnded';
    /**
     * @var null|\App\Models\Bid
     */
    public $winningBid;
    public $recipientId;

    public function __construct(Auction $auction, ?Bid $winningBid = null, ?int $recipientId = null)
    {   
        $this->auction = $auction;
        $this->winningBid = $winningBid;
        $this->recipientId = $recipientId ?? $auction->id_user;

        if ($winningBid instanceof \App\Models\Bid) {
            $this->message = "Auction '{$auction->title}' has ended. Winning bid: €" . $winningBid->amount;
        } else {
            $this->message = "Auction '{$auction->title}' has ended with no bids.";
        }
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->recipientId);
    }

    public function broadcastAs(): string
    {
        return 'auction.ended';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => $this->message,
            'type' => $this->type,
            'auction_id' => $this->auction->id,
            'winning_bid' => $this->winningBid ? ['id' => $this->winningBid->id, 'amount' => $this->winningBid->amount] : null,
        ];
    }
}