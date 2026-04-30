<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // عدّل لاحقاً بالصلاحيات
    }

    public function rules(): array
    {
        return [
            'name'          => 'required|string|max:255',
            'grade_id'      => 'required|exists:grades,id',
            'supervisor_id' => 'nullable|exists:teachers,id',
        ];
    }
}
