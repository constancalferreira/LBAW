<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = 'report';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'reason',
        'date',
        'status',
        'id_analyser',
        'id_creator',
        'id_auction'
    ];

    protected $casts = [
        'date' => 'datetime',
        'status' => 'string'
    ];

    /**
     * Relacionamento com Auction
     */
    public function auction()
    {
        return $this->belongsTo(Auction::class, 'id_auction', 'id');
    }

    /**
     * Relacionamento com User que criou o report
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'id_creator', 'id');
    }

    /**
     * Relacionamento com Administrator que analisou o report
     */
    public function analyser()
    {
        return $this->belongsTo(Administrator::class, 'id_analyser', 'id');
    }
}
