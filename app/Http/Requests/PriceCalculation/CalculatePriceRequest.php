<?php

namespace App\Http\Requests\PriceCalculation;

use Illuminate\Foundation\Http\FormRequest;

class CalculatePriceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_id'      => ['required', 'integer', 'exists:services,id'],
            'user_id'         => ['sometimes', 'nullable', 'integer', 'exists:users,id'],
            'apply_discounts' => ['sometimes', 'boolean'],
        ];
    }

    //TODO перевод
    public function messages(): array
    {
        return [
            'service_id.required' => 'Укажите ID услуги.',
            'service_id.exists'   => 'Указанная услуга не существует.',
            'user_id.exists'      => 'Указанный мастер не существует.',
        ];
    }
}