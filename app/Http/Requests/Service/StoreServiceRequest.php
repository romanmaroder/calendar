<?php

namespace App\Http\Requests\Service;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'group_id'    => ['required', 'integer', 'exists:service_groups,id'],
            'name'        => ['required', 'string', 'max:255'],
            'price'       => ['required', 'numeric', 'min:0'],
            'sort_order'  => ['sometimes', 'integer', 'min:0'],
            'description' => ['sometimes', 'nullable', 'string'],
            'is_active'   => ['sometimes', 'boolean'],
        ];
    }

    //TODO перевод
    public function messages(): array
    {
        return [
            'group_id.required' => 'Выберите группу для услуги.',
            'group_id.exists'   => 'Указанная группа не существует.',
            'name.required'     => 'Укажите название услуги.',
            'price.required'    => 'Укажите цену услуги.',
            'price.min'         => 'Цена не может быть отрицательной.',
        ];
    }
}
