<?php
namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Bid;

class BidPlaced implements ShouldBroadcast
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
    public $type = 'BidSurpassed';

    public function __construct(Bid $bid)
    {
        $this->bid = $bid;
        $this->message = "New bid of {$bid->amount}€ on your auction: {$bid->auction->title}";
    }

    public function broadcastOn()
    {
        // Broadcast to the private channel of the auction owner
        return new PrivateChannel('user.' . $this->bid->auction->id_user);
    }

    public function broadcastAs(): string
    {
        return 'bid.placed';
    }
}
