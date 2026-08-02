<?php
// app/Http/Requests/StoreFinalExamRequest.php

namespace App\Http\Requests\marks;

use Illuminate\Foundation\Http\FormRequest;

class StoreFinalExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'subject_assignment_id' => ['required', 'exists:subject_assignments,id'],
            'school_id' => ['required', 'exists:schools,id'],
            'academic_year' => ['required', 'string'],
            'term_id' => ['required', 'integer', 'in:1,2'],
            'score' => ['required', 'numeric', 'min:0', 'max:30'],
            'status' => ['nullable', 'string', 'in:draft,submitted,approved,rejected'],
        ];
    }
    
    public function messages(): array
    {
        return [
            'student_id.required' => 'الطالب مطلوب',
            'subject_assignment_id.required' => 'المادة مطلوبة',
            'school_id.required' => 'المدرسة مطلوبة',
            'academic_year.required' => 'السنة الدراسية مطلوبة',
            'term_id.required' => 'الترم مطلوب',
            'score.required' => 'درجة الامتحان النهائي مطلوبة',
            'score.max' => 'درجة الامتحان النهائي لا تتعدى 30',
        ];
    }
}