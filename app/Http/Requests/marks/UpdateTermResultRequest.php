<?php
// app/Http/Requests/UpdateTermResultRequest.php

namespace App\Http\Requests\marks;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTermResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'coursework_score' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'final_exam_score' => ['nullable', 'numeric', 'min:0', 'max:30'],
            'total' => ['nullable', 'numeric'],
            'status' => ['nullable', 'string', 'in:passed,failed,supplement,postponed'],
            'is_approved' => ['nullable', 'boolean'],
        ];
    }
}