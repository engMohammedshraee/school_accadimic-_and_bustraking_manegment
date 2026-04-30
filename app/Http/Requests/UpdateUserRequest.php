<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\UserType;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user');

        return [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $userId,
            'code' => 'sometimes|string|max:100|unique:users,code,' . $userId,
            'username' => 'nullable|string|max:100|unique:users,username,' . $userId,
            'user_type' => 'sometimes|in:' . implode(',', UserType::getValues()),
            'phone' => 'nullable|string|max:20',
            'password' => 'sometimes|string|min:8|confirmed'
        ];
    }
}
