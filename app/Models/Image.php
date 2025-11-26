<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Image extends Model
{
    public $timestamps = false;
    protected $table = 'image';

    protected $fillable = ["image_ref", "date"];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'id_item');
    }

    public function getUrlAttribute()
    {
        return asset('auction/' . $this->image_ref);
    }
}
