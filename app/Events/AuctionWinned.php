<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Bid;

class AuctionWinned implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * @var string
     */
    public $message;
    /**
     * @var \App\Models\Bid
     */
    public $bid;
    public $type = 'AuctionWon';
    public $recipientId;

    public function __construct(Bid $bid, ?int $recipientId = null)
    {   
        $this->bid = $bid;
        $this->recipientId = $recipientId ?? $bid->id_user; 
        $this->message = "Auction won: {$bid->auction->title}";
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->recipientId);
    }

    public function broadcastAs(): string
    {
        return 'auction.winned';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => $this->message,
            'type' => $this->type,
            'auction_id' => $this->bid->id_auction,
            'bid_id' => $this->bid->id,
            'amount' => $this->bid->amount,
        ];
    }
}
