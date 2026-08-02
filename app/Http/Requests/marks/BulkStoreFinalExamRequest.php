<?php
// app/Http/Requests/BulkStoreFinalExamRequest.php

namespace App\Http\Requests\marks;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreFinalExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'exams' => ['required', 'array', 'min:1'],
            'exams.*.student_id' => ['required', 'exists:students,id'],
            'exams.*.subject_assignment_id' => ['required', 'exists:subject_assignments,id'],
            'exams.*.school_id' => ['required', 'exists:schools,id'],
            'exams.*.academic_year' => ['required', 'string'],
            'exams.*.term_id' => ['required', 'integer', 'in:1,2'],
            'exams.*.score' => ['required', 'numeric', 'min:0', 'max:30'],
            'exams.*.status' => ['nullable', 'string', 'in:draft,submitted,approved,rejected'],
        ];
    }
}