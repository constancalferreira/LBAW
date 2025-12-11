<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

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
    public function auctionNotifications()
    {
        return $this->hasMany(AuctionNotification::class, 'id_notification', 'id');
    }
}
