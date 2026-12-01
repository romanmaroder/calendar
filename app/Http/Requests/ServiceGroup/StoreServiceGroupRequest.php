<?php

namespace App\Http\Requests\ServiceGroup;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Авторизация на уровне middleware (Sanctum / Jetstream и т.п.)
    }

    public function rules(): array
    {
        return [
            'name'       => ['required', 'string', 'max:255'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Укажите название группы.',
            'name.max'      => 'Название группы не должно превышать 255 символов.',
        ];
    }
}
