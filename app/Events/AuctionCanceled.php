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

    /**
     * @var string
     */
    public $message;
    /**
     * @var \App\Models\Auction
     */
    public $auction;
    public $type = 'AuctionCanceled';
    public $recipientId;

    /**
     * Create a new event instance.
     */
    public function __construct(Auction $auction, int $recipientId = null)
    {
        $this->auction = $auction;
        $this->recipientId = $recipientId ?? $auction->id_user;
        $this->message = "Auction '{$auction->title}' has been canceled.";
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->recipientId);
    }

    public function broadcastAs(): string
    {
        return 'auction.canceled';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => $this->message,
            'type' => $this->type,
            'auction_id' => $this->auction->id,
        ];
    }
}
