<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Review extends Model
{
    protected $table = 'review';
    public $timestamps = false;

    protected $fillable = ["title", "comment", "rating", "id_sender", "id_receiver", "id_auction"];

    /**
     * Get the auction that belongs to this review.
     *
     * Defines a one-to-many relationship:
     * A review belongs to one auction.
     */

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class, 'id_auction');
    }

    /**
     * Get the user that sent this review.
     *
     * Defines a one-to-many relationship:
     * A review is sent by one person.
     */

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, "id_sender"); 
    }

    /**
     * Get the user that received this review.
     *
     * Defines a one-to-many relationship:
     * A review is received by one person.
     */

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, "id_receiver");
    }


    /**
     * Get the review notification originated by this review.
     *
     * Defines a one-to-one relationship:
     * A review sends one review notification.
     */

    public function review()
    {
        return $this->hasOne(ReviewNotification::class);
    }


}
