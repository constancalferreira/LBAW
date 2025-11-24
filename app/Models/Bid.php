<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Bid extends Model
{
    public $timestamps = false;
    protected $table = 'bid';
    protected $fillable = ["amount", "date"];

    /**
     * Get the auction that has this bid.
     *
     * Defines a one-to-many relationship:
     * a bid only belongs to one auction.
     */

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }

    /**
     * Get the user that made this bid.
     *
     * Defines a one-to-many relationship:
     * a bid only belongs to one user.
     */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
