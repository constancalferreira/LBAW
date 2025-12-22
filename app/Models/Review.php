<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property string $title
 * @property string|null $comment
 * @property int $rating
 * @property int|null $id_auction
 * @property int|null $id_sender
 * @property int $id_receiver
 * @property-read \App\Models\Auction|null $auction
 * @property-read \App\Models\User $receiver
 * @property-read \App\Models\ReviewNotification|null $review
 * @property-read \App\Models\User|null $sender
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereIdAuction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereIdReceiver($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereIdSender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereTitle($value)
 * @mixin \Eloquent
 */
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

    public function review(): HasOne
    {
        return $this->hasOne(ReviewNotification::class);
    }


}
