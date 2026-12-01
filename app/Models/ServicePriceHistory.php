<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicePriceHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'price',
        'changed_at',
        'changed_by',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service');
    }
}
