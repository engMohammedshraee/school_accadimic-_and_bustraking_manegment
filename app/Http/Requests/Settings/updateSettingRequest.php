<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class updateSettingRequest extends FormRequest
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
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255'],
        // 'password' => ['nullable', 'string', 'min:8', 'max:255'], // غيرت إلى nullable
        'phone' => ['required', 'string', 'max:20'],
        'addres' => ['required', 'string', 'max:500'],
        'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        'latitude' => ['nullable', 'numeric', 'between:-90,90'],
        'logo_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,svg', 'max:2048'],
        'current_session' => ['nullable', 'string', 'max:20'],
        // 'academic_year'=> ['nul', 'string', 'max:20'],
        'start_first_term' => ['required', 'date'],
        'end_first_term' => ['required', 'date', 'after_or_equal:start_first_term'],
        'start_second_term' => ['required', 'date', 'after_or_equal:end_first_term'],
        'end_second_term' => ['required', 'date', 'after_or_equal:start_second_term'],
        'status' => ['nullable', 'in:active,inactive,suspended'],
    ];
    }

    /**
     * Custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The school name is required.',
            'name.string' => 'The school name must be a string.',
            'name.max' => 'The school name may not be greater than :max characters.',

            'email.required' => 'The email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'The email may not be greater than :max characters.',

            // 'password.min' => 'The password must be at least :min characters.',

            'phone.max' => 'The phone number may not be greater than :max characters.',

            'addres.string' => 'The address must be a valid string.',
            'addres.max' => 'The address may not be greater than :max characters.',

            'longitude.numeric' => 'The longitude must be a number.',
            'longitude.between' => 'The longitude must be between -180 and 180.',

            'latitude.numeric' => 'The latitude must be a number.',
            'latitude.between' => 'The latitude must be between -90 and 90.',

            'logo_image.image' => 'The logo must be an image.',
            'logo_image.mimes' => 'The logo must be a file of type: :values.',
            'logo_image.max' => 'The logo may not be greater than :max kilobytes.',

            'start_first_term.date' => 'The start date of the first term must be a valid date.',
            'end_first_term.date' => 'The end date of the first term must be a valid date.',
            'end_first_term.after_or_equal' => 'The end date of the first term must be a date after or equal to the start date.',
            'start_second_term.date' => 'The start date of the second term must be a valid date.',
            'start_second_term.after_or_equal' => 'The start date of the second term must be a date after or equal to the end of the first term.',
            'end_second_term.date' => 'The end date of the second term must be a valid date.',
            'end_second_term.after_or_equal' => 'The end date of the second term must be a date after or equal to the start of the second term.',

            'status.in' => 'The status must be one of: active, inactive, suspended.',
        ];
    }
 

    /**
     * Human-friendly attribute names.
     *
     * @return array<string, string>
     */
   
}
