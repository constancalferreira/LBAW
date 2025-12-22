<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Jobs\PlaceAutoBid;

/**
 * @property int $id
 * @property numeric $amount
 * @property \Illuminate\Support\Carbon $date
 * @property int $id_auction
 * @property int $id_user
 * @property-read \App\Models\Auction $auction
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bid newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bid newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bid query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bid whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bid whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bid whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bid whereIdAuction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bid whereIdUser($value)
 * @mixin \Eloquent
 */
class Bid extends Model
{
    protected $table = 'bid';
    public $timestamps = false;

    protected $fillable = ["amount", "date", 'id_user', 'id_auction'];

    protected $casts = [
        'date' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::created(function (Bid $bid): void {
            $auctionId = (int) $bid->id_auction;
            dispatch(new PlaceAutoBid($auctionId));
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
