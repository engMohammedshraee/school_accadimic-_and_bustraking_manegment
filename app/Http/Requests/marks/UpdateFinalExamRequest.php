<?php
// app/Http/Requests/UpdateFinalExamRequest.php

namespace App\Http\Requests\marks;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFinalExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'score' => ['nullable', 'numeric', 'min:0', 'max:30'],
            'status' => ['nullable', 'string', 'in:draft,submitted,approved,rejected'],
        ];
    }
}