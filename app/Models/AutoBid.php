<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


/**
 * @property int $id
 * @property numeric $max_amount
 * @property numeric $step
 * @property \Illuminate\Support\Carbon $date
 * @property int $id_auction
 * @property int $id_user
 * @property-read \App\Models\Auction|null $auction
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBid newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBid newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBid query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBid whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBid whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBid whereIdAuction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBid whereIdUser($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBid whereMaxAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBid whereStep($value)
 * @mixin \Eloquent
 */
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
