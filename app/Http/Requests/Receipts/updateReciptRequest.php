<?php

namespace App\Http\Requests\Receipts;

use Illuminate\Foundation\Http\FormRequest;

class updateReciptRequest extends FormRequest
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
            'date' => [
                'required',
                // 'date',
                // 'date_format:Y-m-d',
                // 'before_or_equal:today'
            ],
            
            'student_id' => [
                'required',
                'integer',
                'exists:students,id',
                // Rule::exists('students', 'id')->where(function ($query) {
                //     // يمكن إضافة شروط إضافية مثل التحقق من أن الطالب نشط
                //     // $query->where('status', 'active');
                // })
            ],
            
            'debit' => [
                'nullable',
                'numeric',
                'min:0',
                'max:99999999.99',
                'regex:/^\d+(\.\d{1,2})?$/',
                // 'required_without:credit',
                // function ($attribute, $value, $fail) {
                //     if (!empty($value) && !empty($this->credit)) {
                //         $fail('لا يمكن إدخال قيم في كل من المدين والدائن في نفس الوقت.');
                //     }
                // }
            ],
            
            // 'credit' => [
            //     'nullable',
            //     'numeric',
            //     'min:0',
            //     'max:99999999.99',
            //     // 'regex:/^\d+(\.\d{1,2})?$/',
            //     // 'required_without:debit',
            //     // function ($attribute, $value, $fail) {
            //     //     if (!empty($value) && !empty($this->debit)) {
            //     //         $fail('لا يمكن إدخال قيم في كل من المدين والدائن في نفس الوقت.');
            //     //     }
            //     // }
            // ],
            
            'description' => [
                'required',
                'string',
                'min:3',
                'max:1000'
            ]
        ];
    }
}
