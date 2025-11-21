<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Import Eloquent relationship classes.
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Auction extends Model
{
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
        'max_price'
    ];


    /**
     * Get the users that own an auction.
     *
     * Defines a one-to-many relationship:
     * an auction only belongs to one user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

     /**
     * Get users that follow this auction.
     *
     * Defines a many-to-many relationship:
     * An auction can be followed by multiple users.
     */ 

    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'id_user','id_auction');
    }

    /**
     * Get the users that own an auction.
     *
     * Defines a one-to-many relationship:
     * an auction only belongs to one user.
     */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the item that belong to the auction.
     *
     * Defines a one-to-one relationship:
     * An auction can only have one item.
     */

    public function item()
    {
        return $this->hasOne(Item::class);
    }

    /**
     * Get the admins that manage this auction.
     *
     * Defines a many-to-many relationship:
     * an auction can be managed by multiple admins.
     */ 
    public function admins()
    {
        return $this->belongsToMany(Admin::class);
    }

    /**
     * Get the reviews owned by the auction.
     *
     * Defines a one-to-many relationship:
     * An auction can have multiple reviews.
     */

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the autobids for this auction.
     *
     * Defines a one-to-many relationship:
     * An auction can have multiple autobids.
     */

    public function autoBids(): HasMany
    {
        return $this->hasMany(AutoBid::class);
    }

    /**
     * Get the bids for this auction.
     *
     * Defines a one-to-many relationship:
     * An auction can have multiple bids.
     */

    public function Bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    /**
     * Get the notifications for this auction.
     *
     * Defines a one-to-many relationship:
     * An auction can produce multiple notifications.
     */

    public function Notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }













}
