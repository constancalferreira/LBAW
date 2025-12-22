<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $name
 * @property string $description
 * @property int $id_administrator
 * @property-read \App\Models\Administrator|null $admin
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Auction> $auctions
 * @property-read int|null $auctions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereIdAdministrator($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereName($value)
 * @mixin \Eloquent
 */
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
