<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class StoreStageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('stages', 'name')
                    ->where('school_id', Auth::user()->school_id)
            ],

            // 'code' => 'nullable|string|max:50',
            'notes' => 'nullable|string'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المرحلة بالعربية مطلوب',
            'name.unique' => 'اسم المرحلة  موجود مسبقاً',
            // 'name_en.required' => 'اسم المرحلة بالإنجليزية مطلوب',
            // 'name_en.unique' => 'اسم المرحلة بالإنجليزية موجود مسبقاً',
        ];
    }
}
