<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    public $timestamps = false;

    protected $fillable = ["title", "description"];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
