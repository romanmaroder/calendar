<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'value',
        'service_id',
        'group_id',
        'user_id',
        'starts_at',
        'ends_at',
        'min_price',
        'max_discount_amount',
        'is_stackable',
        'is_active',
    ];

    // Связи — все nullable, поэтому используем стандартные методы
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(ServiceGroup::class, 'group_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Скоуп: только активные скидки, попадающие в период действия.
     * Проверяем is_active + даты starts_at/ends_at.
     */
    public function scopeActiveAndValid(Builder $query, ?Carbon $at = null): Builder
    {
        $at = $at ?? Carbon::now();

        return $query->where('is_active', true)
            ->where(function ($q) use ($at) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $at);
            })
            ->where(function ($q) use ($at) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $at);
            });
    }


    protected $casts = [
        'value'               => 'decimal:2',
        'min_price'           => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'is_stackable'        => 'boolean',
        'is_active'           => 'boolean',
        'starts_at'           => 'datetime',
        'ends_at'             => 'datetime',
    ];
}
