<?php
// app/Http/Requests/StoreMonthlyGradeRequest.php

namespace App\Http\Requests\marks;

use Illuminate\Foundation\Http\FormRequest;

class StoreMonthlyGradeRequest extends FormRequest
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
            'month_number' => ['required', 'integer', 'min:1', 'max:12'],
            'written' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'oral' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'homework' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'attendance' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'total' => ['nullable', 'numeric'],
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
            'month_number.required' => 'رقم الشهر مطلوب',
            'written.max' => 'درجة الكتابي لا تتعدى 50',
            'oral.max' => 'درجة الشفهي لا تتعدى 20',
            'homework.max' => 'درجة الواجب لا تتعدى 20',
            'attendance.max' => 'درجة الحضور لا تتعدى 10',
        ];
    }
}