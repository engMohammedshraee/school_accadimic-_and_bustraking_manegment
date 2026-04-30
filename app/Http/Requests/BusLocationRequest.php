<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BusLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bus_id' => 'required|integer|exists:buses,id',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180'
        ];
    }

    public function messages(): array
    {
        return [
            'bus_id.required' => 'معرف الحافلة مطلوب',
            'bus_id.exists' => 'الحافلة غير موجودة',
            'latitude.required' => 'خط العرض مطلوب',
            'longitude.required' => 'خط الطول مطلوب',
            'latitude.between' => 'خط العرض يجب أن يكون بين -90 و 90',
            'longitude.between' => 'خط الطول يجب أن يكون بين -180 و 180'
        ];
    }
}
