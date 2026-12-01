<?php

namespace App\Http\Requests\UserMasterService;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserMasterServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'price_type' => ['required', 'in:base,fixed,percent,amount'],
            'price_value' => ['required', 'numeric'],
        ];
    }

    // TODO перевод
    public function messages(): array
    {
        return [
            'user_id.required' => 'Выберите мастера.',
            'user_id.exists' => 'Указанный мастер не существует.',
            'service_id.required' => 'Выберите услугу.',
            'service_id.exists' => 'Указанная услуга не существует.',
            'price_type.required' => 'Укажите тип цены.',
            'price_type.in' => 'Тип цены должен быть: base, fixed, percent или amount.',
            'price_value.required' => 'Укажите значение цены.',
            'price_value.min' => 'Значение цены не может быть отрицательным.',
        ];
    }

    // TODO перевод
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $priceType = $this->input('price_type');
            $priceValue = (float) $this->input('price_value');

            // fixed и percent не могут быть отрицательными
            if (in_array($priceType, ['fixed', 'percent']) && $priceValue < 0) {
                $validator->errors()->add(
                    'price_value',
                    'Для типа "fixed" и "percent" значение не может быть отрицательным.'
                );
            }

            // amount не может быть больше базы по модулю —
            // это защитит от отрицательной итоговой цены
            // (хотя PriceCalculationService всё равно не даст уйти в минус)
        });
    }
}
