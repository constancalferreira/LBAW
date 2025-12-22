<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Auction;

class AuctionCanceled implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $auction;
    public $type;
    public $recipientId;

    /**
     * Create a new event instance.
     */
    public function __construct(Auction $auction, int $recipientId = null)
    {
        $this->auction = $auction;
        $this->recipientId = $recipientId ?? $auction->id_user;
        $this->type = 'AuctionCanceled';
        $this->message = "Auction '{$auction->title}' has been canceled.";
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->recipientId);
    }

    public function broadcastAs()
    {
        return 'auction.canceled';
    }

    public function broadcastWith()
    {
        return [
            'message' => $this->message,
            'type' => $this->type,
            'auction_id' => $this->auction->id,
        ];
    }
}
