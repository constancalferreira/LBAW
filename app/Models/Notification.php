<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property \Illuminate\Support\Carbon $date
 * @property bool $is_read
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AuctionNotification> $auctionNotifications
 * @property-read int|null $auction_notifications_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereIsRead($value)
 * @mixin \Eloquent
 */
class Notification extends Model
{
    // Nome da tabela (opcional se seguir a convenção Laravel)
    protected $table = 'notification';

    // Chave primária (opcional se seguir a convenção Laravel)
    protected $primaryKey = 'id';

    // Campos que podem ser preenchidos via mass assignment
    protected $fillable = [
        'date',
        'is_read'
    ];

    // Desabilitar timestamps automáticos (created_at, updated_at), já que sua tabela não tem
    public $timestamps = false;

    // Casts para tipos nativos
    protected $casts = [
        'date' => 'datetime',
        'is_read' => 'boolean',
    ];

    /**
     * Relacionamento com AuctionNotification (se quiser usar depois)
     */
    public function auctionNotifications(): HasMany
    {
        return $this->hasMany(AuctionNotification::class, 'id_notification', 'id');
    }
}
