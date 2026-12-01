<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServicePriceScheduleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'service_id' => ['required'],
            'price' => ['required', 'numeric'],
            'discount_percent' => ['required', 'numeric'],
            'effective_from' => ['required', 'date'],
            'applied' => ['boolean'],
            'service' => ['required', 'exists:services'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
