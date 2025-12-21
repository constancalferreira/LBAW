<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;


class AutoBid extends Model
{
    public $timestamps = false;

    protected $table = 'auto_bid';  

    protected $fillable = [
        'max_amount',
        'step',
        'id_user',
        'id_auction',
        'date',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];
    
    /**
     * Get the auction that has this autoBid.
     *
     * Defines a one-to-many relationship:
     * an autoBid only belongs to one auction.
     */

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }

    /**
     * Get the user that made this autoBid.
     *
     * Defines a one-to-many relationship:
     * an autoBid only belongs to one user.
     */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }


}
