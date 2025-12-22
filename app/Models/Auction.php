<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Administrator;
// Import Eloquent relationship classes.
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
/**
 * @property int $id
 * @property string $title
 * @property string $description
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 * @property numeric $start_price
 * @property numeric|null $max_price
 * @property string $status
 * @property int $id_user
 * @property int $id_item
 * @property int $id_category
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string|null $tsvectors
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Administrator> $admins
 * @property-read int|null $admins_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AutoBid> $autoBids
 * @property-read int|null $auto_bids_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Bid> $bids
 * @property-read int|null $bids_count
 * @property-read \App\Models\Category $category
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $followers
 * @property-read int|null $followers_count
 * @property-read \App\Models\Item $item
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AuctionNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Report> $reports
 * @property-read int|null $reports_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Review> $reviews
 * @property-read int|null $reviews_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereIdCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereIdItem($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereIdUser($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereMaxPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereStartPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction whereTsvectors($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Auction withoutTrashed()
 * @mixin \Eloquent
 */
class Auction extends Model
{
    use SoftDeletes;
    protected $table = 'auction';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * Only these fields may be filled using methods like create() or update().
     * This protects against mass-assignment vulnerabilities.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'start_price',
        'max_price',
        'status',
        'id_user',
        'id_item',
        'id_category',
    ];


    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'status' => 'string',
    ];

    /**
     * Get the users that own an auction.
     *
     * Defines a one-to-many relationship:
     * an auction only belongs to one user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /**
     * Get users that follow this auction.
     *
     * Defines a many-to-many relationship:
     * An auction can be followed by multiple users.
     */

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'id_auction', 'id_user');
    }

    public function isFollowedBy(User $user): bool
    {
        return $this->followers()->where('id_user', $user->id)->exists();
    }

    /**
     * Get the users that own an auction.
     *
     * Defines a one-to-many relationship:
     * an auction only belongs to one user.
     */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_category');
    }

    /**
     * Get the item that belong to the auction.
     *
     * Defines a one-to-one relationship:
     * An auction can only have one item.
     */

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'id_item');
    }

    /**
     * Get the admins that manage this auction.
     *
     * Defines a many-to-many relationship:
     * an auction can be managed by multiple admins.
     * 
     * @return BelongsToMany<Administrator, Auction, Pivot, 'pivot'>
     */
    public function admins(): BelongsToMany
    {
        return $this->belongsToMany(
            Administrator::class,
            'manage_auction',    // tabela pivot correta
            'id_auction',        // FK do auction na tabela pivot
            'id_administrator'   // FK do administrador na tabela pivot
        );
    }


    /**
     * Get the reviews owned by the auction.
     *
     * Defines a one-to-many relationship:
     * An auction can have multiple reviews.
     */

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'id_auction');
    }

    /**
     * Get the autobids for this auction.
     *
     * Defines a one-to-many relationship:
     * An auction can have multiple autobids.
     */

    public function autoBids(): HasMany
    {
        return $this->hasMany(AutoBid::class, 'id_auction');
    }

    /**
     * Get the bids for this auction.
     *
     * Defines a one-to-many relationship:
     * An auction can have multiple bids.
     */

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'id_auction');
    }

    /**
     * Get the last bid from an auction
     * 
     * An auction can either have or not have a last bid
     * 
     * @return \App\Models\Bid|null
     */
    public function lastBid(): ?Bid
    {
        // If auction is closed, return the highest bid (even if user is deleted)
        if ($this->getAttribute('status') === 'Closed') {
            /** @var \App\Models\Bid|null $bid */
            $bid = $this->bids()
                ->orderByDesc('amount')
                ->first();
            return $bid;
        }
        // If auction is open, return the highest bid from a non-deleted user
        /** @var \App\Models\Bid|null $bid */
        $bid = $this->bids()
            ->whereHas('user', function ($q): void {
                $q->where('status', '<>', 'Deleted');
            })
            ->orderByDesc('amount')
            ->first();

        return $bid;
    }

    /**
     * Get the notifications for this auction.
     *
     * Defines a one-to-many relationship:
     * An auction can produce multiple notifications.
     */

    public function notifications(): HasMany
    {
        return $this->hasMany(AuctionNotification::class, 'id_auction');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'id_auction');
    }

    public function finalize(): void
    {
        if ($this->status === 'Open') {
            $this->status = 'Closed';
        }

        $this->ensureEndedNotifications();
    }

    /**
     * Ensure end-of-auction notifications and broadcasts exist.
     * This method is idempotent; if notifications already exist it returns silently.
     */
    public function ensureEndedNotifications(): void
    {
        $exists = \DB::table('auction_notification')
            ->where('id_auction', $this->id)
            ->whereIn('type', ['AuctionEnded', 'AuctionWon'])
            ->exists();

        if ($exists) {
            \Log::info('End notifications already exist for auction', ['auction_id' => $this->id]);
            return;
        }

        $winningBid = $this->bids()->orderBy('amount', 'desc')->first();
        $ownerId = $this->id_user;

        $this->sendEndNotification($ownerId, $winningBid);

        if ($winningBid) {
            $winnerId = $winningBid->id_user;

            $winnerNotifId = \DB::table('notification')->insertGetId([
                'date' => now(),
                'is_read' => false
            ]);

            \DB::table('auction_notification')->insert([
                'id_notification' => $winnerNotifId,
                'id_auction' => $this->id,
                'id_receiver' => $winnerId,
                'type' => 'AuctionWon'
            ]);

            event(new \App\Events\AuctionWinned($winningBid, $winnerId));
        }

        $followerIds = $this->followers()->pluck('id')->toArray();
        $bidderIds = $this->bids()->pluck('id_user')->toArray();

        $others = collect(array_merge($followerIds, $bidderIds))
            ->unique()
            ->filter(fn($id): bool => $id != $ownerId && (!$winningBid || $id != $winningBid->id_user));

        foreach ($others as $recipientId) {
            $this->sendEndNotification($recipientId, $winningBid);
        }
    }

    /**
     * Persist a single AuctionEnded notification and broadcast to recipient.
     */
    protected function sendEndNotification($recipientId, $winningBid)
    {
        $notificationId = \DB::table('notification')->insertGetId([
            'date' => now(),
            'is_read' => false
        ]);

        \DB::table('auction_notification')->insert([
            'id_notification' => $notificationId,
            'id_auction' => $this->id,
            'id_receiver' => $recipientId,
            'type' => 'AuctionEnded'
        ]);

        event(new \App\Events\AuctionEnded($this, $winningBid, $recipientId));
    }

    public function currentBid()
    {
        return $this->bids()->max('amount');
    }
}
