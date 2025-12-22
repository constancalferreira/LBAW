<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Import Eloquent relationship classes.
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /**
     * Get users that follow this auction.
     *
     * Defines a many-to-many relationship:
     * An auction can be followed by multiple users.
     */

    public function followers()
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

    public function category()
    {
        return $this->belongsTo(Category::class, 'id_category');
    }

    /**
     * Get the item that belong to the auction.
     *
     * Defines a one-to-one relationship:
     * An auction can only have one item.
     */

    public function item()
    {
        return $this->belongsTo(Item::class, 'id_item');
    }

    /**
     * Get the admins that manage this auction.
     *
     * Defines a many-to-many relationship:
     * an auction can be managed by multiple admins.
     */
    public function admins()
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

    public function bids()
    {
        return $this->hasMany(Bid::class, 'id_auction');
    }

    /**
     * Get the last bid from an auction
     * 
     * An auction can either have or not have a last bid
     */

    public function lastBid()
    {
        // If auction is closed, return the highest bid (even if user is deleted)
        if ($this->status === 'Closed') {
            return $this->bids()
                ->orderByDesc('amount')
                ->first();
        }
        // If auction is open, return the highest bid from a non-deleted user
        return $this->bids()
            ->whereHas('user', function($q) {
                $q->where('status', '<>', 'Deleted');
            })
            ->orderByDesc('amount')
            ->first();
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

    public function reports()
    {
        return $this->hasMany(Report::class, 'id_auction');
    }

    public function finalize()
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
    public function ensureEndedNotifications()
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
            ->filter(fn($id) => $id != $ownerId && (!$winningBid || $id != $winningBid->id_user));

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
