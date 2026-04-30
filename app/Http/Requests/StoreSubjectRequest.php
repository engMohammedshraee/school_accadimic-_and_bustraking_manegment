<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // عدّل حسب نظام الصلاحيات لديك
    }

    public function rules(): array
    { 

        return [
            'subjects' => ['required', 'array', 'min:1'],
            'subjects.*.name' => [
                'required',
                'string',
                'max:50',
                'distinct',
                Rule::unique('subjects', 'name'),
            ],
            'subjects.*.description' => ['nullable', 'string'],
        ];
    }
    public function failedValidation(Validator $validator)
    {
         dd([
            'message' => 'فشل التحقق من صحة البيانات',
            'errors' => $validator->errors()->toArray(),
            'submitted_data' => $this->all()
        ]);
    }
    public function messages(): array
    {
        return [
            'required' => 'هذا الحقل مطلوب',
            'subjects.*.name.unique' => 'اسم المادة موجود بالفعل',
        ];
    }

}
