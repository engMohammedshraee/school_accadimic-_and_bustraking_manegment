<?php

namespace App\Http\Requests\Fees;

use Illuminate\Foundation\Http\FormRequest;

class storeFeesRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'stage_id' => 'required|exists:stages,id',
            'grade_id' => 'required|exists:grades,id',
            'description' => 'nullable|string',
            'year' => 'required|date_format:Y',
        ];
    }
    public function messages()
    {
        return [
            'title' => 'العنوان مطلوب',
            'amount' => 'المبلغ مطلوب',
            'stage_id' => 'المرحلة مطلوبة',
            'grade_id' => 'الصف مطلوب',
            'year' => 'السنة مطلوبة'
        ];
    }
}
