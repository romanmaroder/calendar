<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'name',
        'price',
        'sort_order',
        'description',
        'is_active',
    ];


    /**
     * Услуга принадлежит группе (Маникюр, Педикюр и т.д.).
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(ServiceGroup::class, 'group_id');
    }

    /**
     * Индивидуальные цены мастеров для этой услуги.
     */
    public function masterServices(): BelongsTo
    {
        return $this->belongsTo(UserMasterService::class, 'service_id');
    }


    /**
     * История изменения цен.
     */
    public function priceHistories(): BelongsTo
    {
        return $this->belongsTo(ServicePriceHistory::class, 'service_id');
    }


    /**
     * Скидки, привязанные к этой услуге.
     */
    public function discounts(): BelongsTo
    {
        return $this->belongsTo(Discount::class, 'service_id');
    }


    /**
     * Скоуп: только активные услуги.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Скоуп: сортировка внутри группы.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('name', 'asc');
    }

    protected function casts(): array
    {
        return [
            'price'       => 'decimal:2',
            'sort_order'  => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
