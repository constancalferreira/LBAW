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

    /** 
     * Scope para pesquisa 
     */
    public function scopeSearch($query, $term)
    {
        if (!$term) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('reason', 'ILIKE', "%{$term}%");

            $q->orWhereHas('creator', function ($q2) use ($term) {
                $q2->where('name', 'ILIKE', "%{$term}%")
                    ->orWhere('username', 'ILIKE', "%{$term}%");
            });
        });
    }
}
