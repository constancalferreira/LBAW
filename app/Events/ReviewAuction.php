<?php

namespace App\Events;

use App\Models\Review;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReviewAuction implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * @var string
     */
    public $message;
    /**
     * @var \App\Models\Review
     */
    public $review;
    public $type = 'ReviewAuction';
    public $recipientId;
    public $senderId;

    public function __construct(Review $review)
    {
        $this->review = $review;
        $this->recipientId = $review->id_receiver;
        $this->senderId = $review->id_sender;
        $this->message = "New review for: " . optional($review->auction)->title;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->recipientId);
    }

    public function broadcastAs(): string
    {
        return 'review.created';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => $this->message,
            'type' => $this->type,
            'review_id' => $this->review->id,
            'auction_id' => $this->review->id_auction,
            'sender_id' => $this->senderId,
            'rating' => $this->review->rating,
            'title' => $this->review->title,
        ];
    }
}