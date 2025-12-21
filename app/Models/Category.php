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
     * Get the admin that created this category.
     *
     * Defines a many-to-one relationship:
     * A category is created by one administrator.
     */
    public function administrator(): BelongsTo
    {
        return $this->belongsTo(Administrator::class, 'id_administrator');
    }
}
