<?php

namespace App\Http\Requests\Student;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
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
        // dd($this->all());

        $student_id = $this->route('student');
        //  dd($student_id);


        $student = Student::where('id', $student_id)->first();
        // dd($student);

        if (!$student) {
            abort(404, 'Student not found with ID: ' . $student_id);
        }
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'username' => 'nullable|string|unique:users,username,' . $student->user_id,
            'password' => 'nullable|string|min:6',
            'birthdate' => 'required|string',
            'gender' => 'required|string|in:male,female',
            'phone' => 'nullable|string|max:20|min:9',
            'parent_ids' => 'required|array|exists:guardians,id',
            'country' => 'required|string',
            'address' => 'required|string|max:500',
            'blood_id' => 'nullable|integer|exists:blood_groups,id',
            'photo' => 'nullable|image|max:2048',
            'stage_id' => 'required|integer|exists:stages,id',
            'grade_id' => 'required|integer|exists:grades,id',
            'section_id' => 'nullable|integer|exists:sections,id',
            'year_admitted' => 'nullable|date',

        ];
    }
}
