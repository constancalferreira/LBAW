<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $image_ref
 * @property string $date
 * @property int $id
 * @property int $id_item
 * @property-read mixed $url
 * @property-read \App\Models\Item $item
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereIdItem($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Image whereImageRef($value)
 * @mixin \Eloquent
 */
class Image extends Model
{
    public $timestamps = false;
    protected $table = 'image';

    protected $fillable = ["image_ref", "date"];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'id_item');
    }

    public function getUrlAttribute(): string
    {
        return asset('auction/' . $this->image_ref);
    }
}
