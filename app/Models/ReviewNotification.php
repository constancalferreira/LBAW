<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewNotification extends Model
{
    public $timestamps = false;

    protected $fillable = ["type"]
}
