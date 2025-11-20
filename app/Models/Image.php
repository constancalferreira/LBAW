<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Image extends Model
{
    public $timestamps = false;

    protected $fillable = ["image", "date"];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
