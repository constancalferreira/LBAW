<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\CanResetPassword;

// Import Eloquent relationship classes.
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Http\Controllers\FileController;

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
        'creation_date',
        'credit',
        'rating',
        'address',
        'status',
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
     * @var list<string>
     */
    protected $casts = [
        'creation_date' => 'datetime',
        'credit' => 'decimal:2',
        'rating' => 'decimal:1',
    ];

    /**
     * A user has many auctions.
     */
    public function auctions(): HasMany
    {
        return $this->hasMany(Auction::class, 'id_user');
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

    /**
     * Get the admins that manage this user.
     *
     * Defines a many-to-many relationship:
     * a user can be managed my multiple admins.
     */ 
    
    public function admins()
    {
        return $this->belongsToMany(
            Admin::class,
            'control_user',
            'id_administrator',
            'id_user'
        );
    }
    /**
     * Get the bids that this user has placed.
     *
     * Defines a one-to-many relationship:
     * a user can place multiple bids.
     */
    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'id_user');
    }



    /**
     * Get user's profile image
     */
    public function getProfileImage() {
        return FileController::get('profile', $this->id);
    }


    /**
     * Get the reviews where this user is the receiver (the profile owner).
     */
    public function reviewsReceived(): HasMany
    {
        return $this->hasMany(Review::class, 'id_receiver');
    }

    /**
     * Get the reviews where this user is the sender.
     */
    public function reviewsSent(): HasMany
    {
        return $this->hasMany(Review::class, 'id_sender');
    }


}
