<?php

namespace App\Http\Requests\Service;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'group_id'    => ['sometimes', 'integer', 'exists:service_groups,id'],
            'name'        => ['sometimes', 'string', 'max:255'],
            'price'       => ['sometimes', 'numeric', 'min:0'],
            'sort_order'  => ['sometimes', 'integer', 'min:0'],
            'description' => ['sometimes', 'nullable', 'string'],
            'is_active'   => ['sometimes', 'boolean'],
        ];
    }
//TODO перевод
    public function messages(): array
    {
        return [
            'group_id.exists' => 'Указанная группа не существует.',
            'price.min'       => 'Цена не может быть отрицательной.',
        ];
    }
}