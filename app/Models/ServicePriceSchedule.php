<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicePriceSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'price',
        'effective_from',
        'applied',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'applied' => 'boolean',
        ];
    }
}
