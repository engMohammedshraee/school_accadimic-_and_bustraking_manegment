<?php
// app/Http/Requests/UpdateMonthlyGradeRequest.php

namespace App\Http\Requests\marks;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMonthlyGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'written' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'oral' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'homework' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'attendance' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'total' => ['nullable', 'numeric'],
            'status' => ['nullable', 'string', 'in:draft,submitted,approved,rejected'],
        ];
    }
}