<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attribute extends Model
{
    public $timestamps = false;
    protected $table = 'attribute';

    protected $fillable = ["id_item", "title", "description"];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'id_item');
    }
}
