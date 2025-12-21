<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Http\Controllers\FileController;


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

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'control_user',
            'id_administrator',
            'id_user'
        );
    }

    public function auctions()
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
