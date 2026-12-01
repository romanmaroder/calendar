<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientAvailability extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'day_of_week',
        'booking_lead_weeks',
        'start_time',
        'end_time',
    ];
    protected $appends = ['day_name'];

    /**
     * Клиент, к которому относится расписание.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }


    /**
     * Человекочитаемое название дня недели.
     * Используется в ресурсах и на фронтенде.
     */
    public function getDayNameAttribute(): string
    {
        $days = [
            1 => 'Понедельник',
            2 => 'Вторник',
            3 => 'Среда',
            4 => 'Четверг',
            5 => 'Пятница',
            6 => 'Суббота',
            7 => 'Воскресенье',
        ];

        return $days[$this->day_of_week] ?? 'Неизвестно';
    }

    protected $casts = [
        'day_of_week'         => 'integer',
        'booking_lead_weeks'  => 'integer',
        'start_time'          => 'datetime:H:i',
        'end_time'            => 'datetime:H:i',
    ];
}
