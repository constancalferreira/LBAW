<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Import Eloquent relationship classes.
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Item extends Model
{
    // Disable default created_at and updated_at timestamps for this model.
    public $timestamps = false;

    /**
     * Attributes that are mass assignable.
     *
     * This allows safely using methods like create() or make()
     * with only these fields (protects against mass-assignment vulnerabilities).
     */
    protected $table = 'item';
    protected $fillable = ['name', 'condition'];

    /**
     * Get the auction that this item belongs to.
     *
     * Defines an one-to-one relationship:
     * an item is associated with one auction
     */
    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }

    /**
     * Get the images that belong to this item.
     *
     * Defines a one-to-many relationship:
     * An item can have multiple images(max.10).
     */

    public function images(): HasMany
    {
        return $this->hasMany(Image::class, 'id_item');
    }

    /**
     * Get the attributes that belong to this item.
     *
     * Defines a one-to-many relationship:
     * An item can have multiple attributes(max.10).
     */

    public function attributes(): HasMany
    {
        return $this->hasMany(Attribute::class, 'id_item');
    }



}
