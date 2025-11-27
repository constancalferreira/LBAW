<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuctionNotification extends Model
{
    use HasFactory;

    // Nome da tabela
    protected $table = 'auction_notification';

    // Chave primária (usando a mesma da notification)
    protected $primaryKey = 'id_notification';

    // Indica que a chave primária não é auto-increment (porque é a mesma da notification)
    public $incrementing = false;

    // Mass assignable
    protected $fillable = [
        'id_notification',
        'id_auction',
        'id_receiver',
        'type'
    ];

    public $timestamps = false;

    /**
     * Relacionamento com Notification
     */
    public function notification()
    {
        return $this->belongsTo(Notification::class, 'id_notification', 'id');
    }

    /**
     * Relacionamento com Auction
     */
    public function auction()
    {
        return $this->belongsTo(Auction::class, 'id_auction', 'id');
    }

    /**
     * Relacionamento com User (receiver)
     */
    public function receiver()
    {
        return $this->belongsTo(User::class, 'id_receiver', 'id');
    }
}
