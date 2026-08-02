<?php
// app/Http/Requests/GradeStatusRequest.php

namespace App\Http\Requests\marks;

use Illuminate\Foundation\Http\FormRequest;

class GradeStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:submitted,approved,rejected'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ];
    }
    
    public function messages(): array
    {
        return [
            'status.required' => 'الحالة مطلوبة',
            'status.in' => 'الحالة غير صحيحة',
        ];
    }
}