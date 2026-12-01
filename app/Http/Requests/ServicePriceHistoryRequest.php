<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServicePriceHistoryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'service_id' => ['required'],
            'price' => ['required'],
            'changed_at' => ['required'],
            'changed_by' => ['required'],
            'service' => ['required'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
