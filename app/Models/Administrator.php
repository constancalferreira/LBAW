<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Http\Controllers\FileController;

/**
 * @property int $id
 * @property string $name
 * @property string $password
 * @property string $email
 * @property string $username
 * @property string|null $picture
 * @property string $creation_date
 * @property string $role
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Auction> $auctions
 * @property-read int|null $auctions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Category> $categories
 * @property-read int|null $categories_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Auction> $managedAuctions
 * @property-read int|null $managed_auctions_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Administrator newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Administrator newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Administrator query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Administrator whereCreationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Administrator whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Administrator whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Administrator whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Administrator wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Administrator wherePicture($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Administrator whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Administrator whereUsername($value)
 * @mixin \Eloquent
 */
class Administrator extends Authenticatable
{
    protected $table = 'administrator';
    use HasFactory, Notifiable;
    
    public $timestamps = false;
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'picture',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // Ensures password is always hashed automatically when set.
            'password' => 'hashed',
        ];
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'id_administrator');
    }

    public function managedAuctions(): BelongsToMany
    {
        return $this->belongsToMany(
            Auction::class,
            'manage_auction',    // Pivot table
            'id_administrator',
            'id_auction'
        );
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'control_user',
            'id_administrator',
            'id_user'
        );
    }

    public function auctions(): BelongsToMany
    {
        return $this->belongsToMany(
            Auction::class,
            'manage_auction',
            'id_administrator',  // FK do administrador na tabela pivot
            'id_auction'         // FK do auction na tabela pivot
        );
    }

    public function getProfileImage()
    {
        return FileController::get('profile', $this->id, 'admin');
    }

}
