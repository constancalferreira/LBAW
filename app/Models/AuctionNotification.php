<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id_notification
 * @property int $id_auction
 * @property int $id_receiver
 * @property string $type
 * @property-read \App\Models\Auction $auction
 * @property-read \App\Models\Notification $notification
 * @property-read \App\Models\User $receiver
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuctionNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuctionNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuctionNotification query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuctionNotification whereIdAuction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuctionNotification whereIdNotification($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuctionNotification whereIdReceiver($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuctionNotification whereType($value)
 * @mixin \Eloquent
 */
class AuctionNotification extends Model
{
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
    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'id_notification', 'id');
    }

    /**
     * Relacionamento com Auction
     */
    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class, 'id_auction', 'id');
    }

    /**
     * Relacionamento com User (receiver)
     */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_receiver', 'id');
    }
}
