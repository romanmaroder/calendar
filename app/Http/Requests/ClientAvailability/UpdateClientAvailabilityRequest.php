<?php

namespace App\Http\Requests\ClientAvailability;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientAvailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'day_of_week'        => ['sometimes', 'integer', 'min:1', 'max:7'],
            'booking_lead_weeks' => ['sometimes', 'integer', 'min:0', 'max:52'],
            'start_time'         => ['sometimes', 'date_format:H:i'],
            'end_time'           => ['sometimes', 'nullable', 'date_format:H:i', 'after:start_time'],
        ];
    }
//TODO перевод
    public function messages(): array
    {
        return [
            'day_of_week.min'  => 'День недели: от 1 (Пн) до 7 (Вс).',
            'day_of_week.max'  => 'День недели: от 1 (Пн) до 7 (Вс).',
            'end_time.after'   => 'Время окончания должно быть позже времени начала.',
        ];
    }
}