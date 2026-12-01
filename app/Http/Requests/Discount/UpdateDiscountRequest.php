<?php

namespace App\Http\Requests\Discount;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDiscountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                 => ['sometimes', 'string', 'max:255'],
            'type'                 => ['sometimes', 'in:percent,fixed'],
            'value'                => ['sometimes', 'numeric', 'min:0'],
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
            'type.in'                => 'Тип скидки должен быть: percent или fixed.',
            'ends_at.after_or_equal' => 'Дата окончания не может быть раньше даты начала.',
        ];
    }
}