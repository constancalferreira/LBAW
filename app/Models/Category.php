<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



class Category extends Model
{
    public $timestamps = false;
    protected $table = 'category';
    protected $fillable = ["name", "description", "id_administrator"];

    /**
     * Get the auction that have this category.
     *
     * Defines a one-to-many relationship:
     * A category can have multiple auctions.
     */
    public function auctions(): HasMany
    {
        return $this->hasMany(Auction::class, 'id_category');
    }

    /**
     * Get the admin that created this auction.
     *
     * Defines a one-to-many relationship:
     * A category can only be created by one admin.
     */

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}
