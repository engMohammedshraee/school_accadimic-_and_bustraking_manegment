<?php

namespace App\Http\Requests\ProcessingFees;

use Illuminate\Foundation\Http\FormRequest;

class storeProcessingfeesRequest extends FormRequest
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
            'student_id' => 'required|integer',
            'stage_id' => 'required|integer',
            'grade_id' => 'required|integer',
            'amount' => 'required|numeric',
            'description' => 'nullable|string',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'student_id.required' => 'The student ID is required.',
            'student_id.integer' => 'The student ID must be an integer.',
            'stage_id.required' => 'The stage ID is required.',
            'stage_id.integer' => 'The stage ID must be an integer.',
            'grade_id.required' => 'The grade ID is required.',
            'grade_id.integer' => 'The grade ID must be an integer.',
            'amount.required' => 'The amount is required.',
            'amount.numeric' => 'The amount must be a number.',
            'description.string' => 'The description must be a string.',
        ];
    }
}
