<?php

namespace App\Http\Requests\Expenses;

use Illuminate\Foundation\Http\FormRequest;

class storeExpensesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
        // return auth()->check(); // Allow authenticated users
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'date' => 'required|date',
            'student_id' => 'required|integer|exists:students,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
            'stage_id' => 'required|integer|exists:stages,id',
            'grade_id' => 'required|integer|exists:grades,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'date.required' => 'The date field is required.',
            'date.date' => 'The date must be a valid date.',
            'student_id.required' => 'Student ID is required.',
            'student_id.integer' => 'Student ID must be an integer.',
            'student_id.exists' => 'Selected student does not exist.',
            'amount.required' => 'Amount is required.',
            'amount.numeric' => 'Amount must be a number.',
            'amount.min' => 'Amount must be greater than zero.',
            'description.string' => 'Description must be a string.',
            'description.max' => 'Description may not be greater than 255 characters.',
            'stage_id.required' => 'Stage ID is required.',
            'stage_id.integer' => 'Stage ID must be an integer.',
            'stage_id.exists' => 'Selected stage does not exist.',
            'grade_id.required' => 'Grade ID is required.',
            'grade_id.integer' => 'Grade ID must be an integer.',
            'grade_id.exists' => 'Selected grade does not exist.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // You can modify the request data here if needed
    }
}
