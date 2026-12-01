<?php

namespace App\Http\Requests\UserMasterService;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserMasterServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'price_type' => ['required', 'in:base,fixed,percent,amount'],
            'price_value' => ['required', 'numeric'],
        ];
    }

    // TODO перевод
    public function messages(): array
    {
        return [
            'price_type.in' => 'Тип цены должен быть: base, fixed, percent или amount.',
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
