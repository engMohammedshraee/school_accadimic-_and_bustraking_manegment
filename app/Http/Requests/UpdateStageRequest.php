<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $stageId = $this->route('stage');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('stages', 'name')
                    ->where('school_id', Auth::user()->school_id)
                    ->ignore($stageId)
            ],

            'code' => 'nullable|string|max:50',
            'notes' => 'nullable|string'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المرحلة بالعربية مطلوب',
            'name.unique' => 'اسم المرحلة بالعربية موجود مسبقاً',
        ];
    }
}
