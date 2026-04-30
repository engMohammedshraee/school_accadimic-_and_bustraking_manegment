<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // عدل حسب صلاحياتك
    }

    public function rules(): array
    {
        return [
            // 'school_id'     => ['required', 'exists:schools,id'],
            'name'          => ['required', 'string', 'max:255','unique:users,name'],
            'email'         => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'string', 'min:8'],
            'specilaiz'     => ['required', 'string', 'max:255'],
            'expirt_years'  => ['nullable', 'integer', 'min:0'],
            'degree'        => ['required', 'in:Dib,Bic,master,dr'],
        ];
    }
}
