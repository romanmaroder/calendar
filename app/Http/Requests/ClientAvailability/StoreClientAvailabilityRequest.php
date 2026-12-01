<?php

namespace App\Http\Requests\ClientAvailability;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientAvailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id'          => ['required', 'integer', 'exists:clients,id'],
            'day_of_week'        => ['required', 'integer', 'min:1', 'max:7'],
            'booking_lead_weeks' => ['sometimes', 'integer', 'min:0', 'max:52'],
            'start_time'         => ['required', 'date_format:H:i'],
            'end_time'           => ['sometimes', 'nullable', 'date_format:H:i', 'after:start_time'],
        ];
    }
//TODO перевод
    public function messages(): array
    {
        return [
            'client_id.required'     => 'Выберите клиента.',
            'client_id.exists'       => 'Указанный клиент не существует.',
            'day_of_week.required'   => 'Укажите день недели.',
            'day_of_week.min'        => 'День недели: от 1 (Пн) до 7 (Вс).',
            'day_of_week.max'        => 'День недели: от 1 (Пн) до 7 (Вс).',
            'start_time.required'    => 'Укажите время начала.',
            'start_time.date_format'  => 'Время должно быть в формате ЧЧ:ММ.',
            'end_time.date_format'    => 'Время должно быть в формате ЧЧ:ММ.',
            'end_time.after'         => 'Время окончания должно быть позже времени начала.',
        ];
    }
}
