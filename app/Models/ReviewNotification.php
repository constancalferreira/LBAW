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
    protected $table = 'review_notification';
    protected $primaryKey = 'id_notification';
    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['id_notification', 'id_review', 'id_receiver', 'type'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_receiver', 'id');
    }

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class, 'id_review', 'id');
    }

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'id_notification', 'id');
    }
}

