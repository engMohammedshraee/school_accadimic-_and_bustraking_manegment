<?php

namespace App\Http\Requests\ProcessingFees;

use Illuminate\Foundation\Http\FormRequest;

class updateProcessingfeesRequest extends FormRequest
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
            'student_id' => 'required|integer|exists:students,id',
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
            'amount.required' => 'The amount is required.',
            'amount.numeric' => 'The amount must be a number.',
            // 'date.required' => 'The date is required.',
            // 'date.date' => 'The date must be a valid date.',
            'description.string' => 'The description must be a string.',
        ];
    }
}
