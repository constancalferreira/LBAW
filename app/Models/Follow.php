<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id_user
 * @property int $id_auction
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Follow newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Follow newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Follow query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Follow whereIdAuction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Follow whereIdUser($value)
 * @mixin \Eloquent
 */
class Follow extends Model
{
    protected $table = 'follows';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_auction'
    ];
}
