<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // مصفوفة الفصول
            'classrooms' => ['required', 'array', 'min:1'],
            'classrooms.*.name' => ['required', 'string', 'max:255'],
            'classrooms.*.stage_id' => ['required', 'exists:stages,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'classrooms.required' => 'يجب إضافة فصل واحد على الأقل.',
            'classrooms.array' => 'صيغة البيانات غير صحيحة.',
            'classrooms.*.name.required' => 'اسم الفصل مطلوب.',
            'classrooms.*.stage_id.required' => 'المرحلة مطلوبة.',
            'classrooms.*.stage_id.exists' => 'المرحلة المحددة غير صحيحة.',
        ];
    }
}
