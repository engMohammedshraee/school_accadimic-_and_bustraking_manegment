<?php

namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\SchoolStatus;

class CreateSchoolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:schools,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'status' => 'sometimes|in:' . implode(',', SchoolStatus::getValues())
        ];
    }
}
