<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auction extends Model
{
    protected $table = 'auction'; 
    protected $primaryKey = 'id';
    public $timestamps = false; 

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'start_price',
        'max_price',
        'status',
        'id_user',
        'id_item',
        'id_category',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'id_item');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'id_category');
    }

    public function bids()
    {
        return $this->hasMany(Bid::class, 'id_auction');
    }
}

