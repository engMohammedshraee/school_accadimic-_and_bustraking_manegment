<?php
// app/Http/Requests/StoreTermResultRequest.php

namespace App\Http\Requests\marks;

use Illuminate\Foundation\Http\FormRequest;

class StoreTermResultRequest extends FormRequest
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
            'coursework_score' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'final_exam_score' => ['nullable', 'numeric', 'min:0', 'max:30'],
            'total' => ['nullable', 'numeric'],
            'status' => ['nullable', 'string', 'in:passed,failed,supplement,postponed'],
            'is_approved' => ['nullable', 'boolean'],
        ];
    }
}