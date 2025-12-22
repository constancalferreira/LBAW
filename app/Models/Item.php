<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Import Eloquent relationship classes.
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


/**
 * @property int $id
 * @property string $name
 * @property string $condition
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Attribute> $attributes
 * @property-read int|null $attributes_count
 * @property-read \App\Models\Auction|null $auction
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Image> $images
 * @property-read int|null $images_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Item newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Item newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Item query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Item whereCondition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Item whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Item whereName($value)
 * @mixin \Eloquent
 */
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
