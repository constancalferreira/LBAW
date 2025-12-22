<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends Model
{
    use HasFactory;

    protected $table = 'user_notification';
    protected $primaryKey = 'id_notification';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_notification', 'id_user', 'id_actor', 'type', 'meta'];

    protected $casts = [
        'meta' => 'array',
    ];

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'id_notification', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_actor', 'id');
    }

    public function auction()
    {
        if (isset($this->meta['auction_id'])) {
            return \App\Models\Auction::find($this->meta['auction_id']);
        }
        return null;
    }
}