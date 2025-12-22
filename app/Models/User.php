<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\CanResetPassword;

// Import Eloquent relationship classes.
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Http\Controllers\FileController;

/**
 * @property int $id
 * @property string $name
 * @property string $password
 * @property string $email
 * @property string $username
 * @property string|null $picture
 * @property \Illuminate\Support\Carbon $creation_date
 * @property numeric $credit
 * @property numeric|null $rating
 * @property string|null $address
 * @property string $status
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Administrator> $admins
 * @property-read int|null $admins_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Auction> $auctions
 * @property-read int|null $auctions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AutoBid> $autoBids
 * @property-read int|null $auto_bids_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Bid> $bids
 * @property-read int|null $bids_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Auction> $follows
 * @property-read int|null $follows_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Review> $reviewsReceived
 * @property-read int|null $reviews_received_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Review> $reviewsSent
 * @property-read int|null $reviews_sent_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCredit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePicture($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 * @mixin \Eloquent
 */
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
     * @var array<string, string>
     */
    protected $casts = [
        'creation_date' => 'datetime',
        'credit' => 'decimal:2',
        'rating' => 'decimal:1',
    ];

    /**
     * A user has many auctions.
     *
     * @return HasMany<Auction, User>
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
     * 
     * @return BelongsToMany<Auction, User>
     */
    public function follows(): BelongsToMany
    {
        return $this->belongsToMany(Auction::class, 'follows', 'id_user', 'id_auction');
    }


    /**
     * Get the autobids that belong to this user.
     *
     * Defines a one-to-many relationship:
     * a user can make multiple auto-bids.
     * 
     * @return HasMany<AutoBid, User>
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
     * 
     * @return BelongsToMany<Administrator, User>
     */
    public function admins(): BelongsToMany
    {
        return $this->belongsToMany(
            Administrator::class,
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
     * 
     * @return HasMany<Bid, User>
     */
    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'id_user');
    }



    /**
     * Get user's profile image
     * 
     * @return string|null
     */
    public function getProfileImage()
    {
        return FileController::get('profile', $this->id);
    }


    /**
     * Get the reviews where this user is the receiver (the profile owner).
     * 
     * @return HasMany<Review, User>
     */
    public function reviewsReceived(): HasMany
    {
        return $this->hasMany(Review::class, 'id_receiver');
    }

    /**
     * Get the reviews where this user is the sender.
     * 
     * @return HasMany<Review, User>
     */
    public function reviewsSent(): HasMany
    {
        return $this->hasMany(Review::class, 'id_sender');
    }
}
