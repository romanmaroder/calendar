<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMasterService extends Model
{
    use HasFactory;

    protected $table = 'user_master_services';

    protected $fillable = [
        'user_id',
        'service_id',
        'price_type',
        'price_value',
        'price',
    ];

    /**
     * Мастер (пользователь), оказывающий услугу.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Услуга, которую оказывает мастер.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    protected $casts = [
        'price_value' => 'decimal:2',
    ];
}
