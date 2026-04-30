<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\UserType;

class CreateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'code' => 'required|string|max:100|unique:users,code',
            'username' => 'nullable|string|max:100|unique:users,username',
            'user_type' => 'required|in:' . implode(',', UserType::getValues()),
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'school_id' => 'required|exists:schools,id'
        ];
    }

    public function messages(): array
    {
        return [
            'user_type.in' => 'نوع المستخدم يجب أن يكون: ' . implode(', ', UserType::getValues()),
        ];
    }
}
