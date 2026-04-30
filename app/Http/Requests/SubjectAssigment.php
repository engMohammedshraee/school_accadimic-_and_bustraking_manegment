<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class SubjectAssigment extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // مصفوفة الفصول
            'subjectAssignments' => ['required', 'array', 'min:1'],
            'subjectAssignments.*.subject_id' => ['required', 'exists:subjects,id'],
            'subjectAssignments.*.grade_id' => ['required', 'exists:grades,id'],
            'subjectAssignments.*.section_id' => ['required', 'exists:sections,id'],
            'subjectAssignments.*.teacher_id' => ['required', 'exists:teachers,id'],
            'subjectAssignments.*.weekly_hours' => ['required', 'integer', 'min:0'],
        ];
    }
    public function failedValidation(Validator $validator)
    {
        dd([
            'message' => 'فشل التحقق من صحة البيانات',
            'errors' => $validator->errors()->toArray(),
            'notification' => $this->all()
        ]);
    }
    public function messages(): array
    {
        return [
            'required' => 'هذا الحقل مطلوب',
            'exists' => 'القيمة المحددة غير موجودة في النظام',
            'integer' => 'يجب أن يكون هذا الحقل رقماً صحيحاً',
            'min' => 'يجب أن تكون القيمة على الأقل :min',
        ];
    }
}
