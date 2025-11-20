<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Import Eloquent relationship classes.
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // Disable default created_at and updated_at timestamps for this model.
    public $timestamps  = false;

    /**
     * The attributes that are mass assignable.
     *
     * Only these fields may be filled using methods like create() or update().
     * This protects against mass-assignment vulnerabilities.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'picture',
        'address'
    ];

    /**
     * The attributes that should be hidden when serializing the model
     * (e.g., to arrays or JSON).
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to a specific type.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // Ensures password is always hashed automatically when set.
            'password' => 'hashed',
        ];
    }

    /**
     * Get the auctions owned by this user.
     *
     * Defines a one-to-many relationship:
     * a user can have multiple auctions.
     */
    public function auctions(): HasMany
    {
        return $this->hasMany(Auction::class);
    }

    /**
     * Get the review notifications that belong to this user.
     *
     * Defines a one-to-many relationship:
     * a user can have multiple review notifications.
     */

    public function reviewNotifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'id_receiver');
    }

    /**
     * Get the auction notifications that belong to this user.
     *
     * Defines a one-to-many relationship:
     * a user can have multiple auctions notifications.
     */ 

    public function auctionNotifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'id_receiver');
    }

    /**
     * Get the reviews that belong to this user.
     *
     * Defines a one-to-many relationship:
     * a user can have multiple reviews.
     */ 

    public function sentReviews(): HasMany
    {
        return $this->hasMany(Review::class, "id_sender");
    }

    public function receivedReviews(): HasMany
    {
        return $this->hasMany(Review::class, "id_receiver");
    }

    /**
     * Get the auctions that this user follows.
     *
     * Defines a many-to-many relationship:
     * a user can follow multiple auctions.
     */ 

    public function followAuctions()
    {
        return $this->belongsToMany(Auction::class, 'follows','id_user','id_auction');
    }


    /**
     * Get the autobids that belong to this user.
     *
     * Defines a one-to-many relationship:
     * a user can make multiple auto-bids.
     */ 

    public function autoBids(): HasMany
    {
        return $this->hasMany(AutoBid::class);
    }


    

    





}
