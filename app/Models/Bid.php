<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Bid extends Model
{
    protected $table = 'bid';
    public $timestamps = false;

    protected $fillable = ["amount", "date", 'id_user', 'id_auction'];

    protected $casts = [
        'date' => 'datetime',
    ];

    protected static function booted()
    {
        static::created(function ($bid) {
            dispatch(new \App\Jobs\PlaceAutoBid($bid->id_auction));
        });
    }

    /**
     * Get the auction that has this bid.
     *
     * Defines a one-to-many relationship:
     * a bid only belongs to one auction.
     */

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class, 'id_auction');
    }

    /**
     * Get the user that made this bid.
     *
     * Defines a one-to-many relationship:
     * a bid only belongs to one user.
     */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

}
