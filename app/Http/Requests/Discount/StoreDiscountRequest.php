<?php

namespace App\Http\Requests\Discount;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                 => ['required', 'string', 'max:255'],
            'type'                 => ['required', 'in:percent,fixed'],
            'value'                => ['required', 'numeric', 'min:0'],
            'service_id'           => ['sometimes', 'nullable', 'integer', 'exists:services,id'],
            'group_id'             => ['sometimes', 'nullable', 'integer', 'exists:service_groups,id'],
            'user_id'              => ['sometimes', 'nullable', 'integer', 'exists:users,id'],
            'starts_at'            => ['sometimes', 'nullable', 'date'],
            'ends_at'              => ['sometimes', 'nullable', 'date', 'after_or_equal:starts_at'],
            'min_price'            => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'max_discount_amount'  => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'is_stackable'         => ['sometimes', 'boolean'],
            'is_active'            => ['sometimes', 'boolean'],
        ];
    }
//TODO перевод
    public function messages(): array
    {
        return [
            'name.required'       => 'Укажите название скидки.',
            'type.required'       => 'Укажите тип скидки.',
            'type.in'             => 'Тип скидки должен быть: percent или fixed.',
            'value.required'      => 'Укажите значение скидки.',
            'value.min'           => 'Значение скидки не может быть отрицательным.',
            'ends_at.after_or_equal' => 'Дата окончания не может быть раньше даты начала.',
        ];
    }
}
