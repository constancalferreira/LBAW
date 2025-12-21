<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


/**
 * @property-read \App\Models\Review|null $review
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewNotification query()
 * @mixin \Eloquent
 */
class ReviewNotification extends Model
{
    public $timestamps = false;

    protected $fillable = ["type"];

    /**
     * Get the user that receives the notification.
     *
     * Defines a one-to-many relationship:
     * the notification belongs to one user.
     */ 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the review that originates this notification.
     *
     * Defines a one-to-one relationship:
     * A review originates one notification.
     */

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }

}
