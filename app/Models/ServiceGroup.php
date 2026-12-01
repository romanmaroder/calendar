<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Группа содержит множество услуг.
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'group_id');
    }

    /**
     * Группа может иметь скидки, привязанные к ней.
     */
    public function discounts(): HasMany
    {
        return $this->hasMany(Discount::class, 'group_id');
    }

    /**
     * Скоуп: сортировка по sort_order (по умолчанию).
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('name', 'asc');
    }
}
