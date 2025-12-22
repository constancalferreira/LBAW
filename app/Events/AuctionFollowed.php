<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Auction;

class AuctionFollowed implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $auction;
    public $followerId;
    public $followerName;
    public $recipientId;
    public $type;

    public function __construct(Auction $auction, int $followerId, string $followerName)
    {
        $this->auction = $auction;
        $this->followerId = $followerId;
        $this->followerName = $followerName;
        $this->recipientId = $auction->id_user;
        $this->message = "{$this->followerName} started following your auction: {$auction->title}";
        $this->type = 'AuctionFollow';
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->recipientId);
    }

    public function broadcastAs()
    {
        return 'auction.followed';
    }

    public function broadcastWith()
    {
        return [
            'message' => $this->message,
            'type' => $this->type,
            'auction_id' => $this->auction->id,
            'follower_id' => $this->followerId,
            'follower_name' => $this->followerName,
        ];
    }
}
