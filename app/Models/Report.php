<?php

namespace App\Models;

use App\Models\Auction;
use App\Models\User;
use App\Models\Administrator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $reason
 * @property \Illuminate\Support\Carbon $date
 * @property string $status
 * @property int|null $id_analyser
 * @property int $id_creator
 * @property int $id_auction
 * @property-read \App\Models\Administrator|null $analyser
 * @property-read \App\Models\Auction $auction
 * @property-read \App\Models\User $creator
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Report newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Report newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Report query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Report search($term)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Report whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Report whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Report whereIdAnalyser($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Report whereIdAuction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Report whereIdCreator($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Report whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Report whereStatus($value)
 * @mixin \Eloquent
 */
class Report extends Model
{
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
    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class, 'id_auction', 'id');
    }

    /**
     * Relacionamento com User que criou o report
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_creator', 'id');
    }

    /**
     * Relacionamento com Administrator que analisou o report
     */
    public function analyser(): BelongsTo
    {
        return $this->belongsTo(Administrator::class, 'id_analyser', 'id');
    }

    /** 
     * Scope para pesquisa 
     * 
     * @param  \Illuminate\Database\Eloquent\Builder<Report> $query
     * @param  string|null $term
     * @return \Illuminate\Database\Eloquent\Builder<Report>
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (!$term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('reason', 'ILIKE', "%{$term}%");

            $q->orWhereHas('creator', function (Builder $q2) use ($term): void {
                $q2->where('name', 'ILIKE', "%{$term}%")
                    ->orWhere('username', 'ILIKE', "%{$term}%");
            });
        });
    }
}
