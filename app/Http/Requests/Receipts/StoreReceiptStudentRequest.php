<?php

namespace App\Http\Requests\Receipts;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreReceiptStudentRequest extends FormRequest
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
                'date',
                'date_format:Y-m-d',
                'before_or_equal:today'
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
            
            'credit' => [
                'nullable',
                'numeric',
                'min:0',
                'max:99999999.99',
                // 'regex:/^\d+(\.\d{1,2})?$/',
                // 'required_without:debit',
                // function ($attribute, $value, $fail) {
                //     if (!empty($value) && !empty($this->debit)) {
                //         $fail('لا يمكن إدخال قيم في كل من المدين والدائن في نفس الوقت.');
                //     }
                // }
            ],
            
            'description' => [
                'required',
                'string',
                'min:3',
                'max:1000'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date.required' => 'تاريخ السند مطلوب',
            'date.date' => 'تاريخ السند يجب أن يكون تاريخاً صالحاً',
            'date.date_format' => 'صيغة التاريخ يجب أن تكون YYYY-MM-DD',
            'date.before_or_equal' => 'تاريخ السند لا يمكن أن يكون في المستقبل',
            
            'student_id.required' => 'معرف الطالب مطلوب',
            'student_id.integer' => 'معرف الطالب يجب أن يكون رقماً',
            'student_id.exists' => 'الطالب غير موجود أو غير نشط',
            
            'debit.numeric' => 'قيمة المدين يجب أن تكون رقماً',
            'debit.min' => 'قيمة المدين يجب أن تكون أكبر من أو تساوي صفر',
            'debit.max' => 'قيمة المدين كبيرة جداً',
            'debit.regex' => 'صيغة المدين غير صحيحة (يجب أن يكون به فرق عشري مثل 100.00)',
            'debit.required_without' => 'يجب إدخال قيمة المدين أو الدائن',
            
            'credit.numeric' => 'قيمة الدائن يجب أن تكون رقماً',
            'credit.min' => 'قيمة الدائن يجب أن تكون أكبر من أو تساوي صفر',
            'credit.max' => 'قيمة الدائن كبيرة جداً',
            'credit.regex' => 'صيغة الدائن غير صحيحة (يجب أن يكون به فرق عشري مثل 100.00)',
            'credit.required_without' => 'يجب إدخال قيمة المدين أو الدائن',
            
            'description.required' => 'وصف السند مطلوب',
            'description.string' => 'وصف السند يجب أن يكون نصاً',
            'description.min' => 'وصف السند يجب أن يكون على الأقل 3 أحرف',
            'description.max' => 'وصف السند يجب ألا يتجاوز 1000 حرف'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    // public function attributes(): array
    // {
    //     return [
    //         'date' => 'التاريخ',
    //         'student_id' => 'الطالب',
    //         'debit' => 'المدين',
    //         'credit' => 'الدائن',
    //         'description' => 'الوصف'
    //     ];
    // }

    // /**
    //  * Prepare the data for validation.
    //  */
    // protected function prepareForValidation(): void
    // {
    //     $this->merge([
    //         'date' => $this->date ?: now()->format('Y-m-d'),
    //         'student_id' => (int) $this->student_id,
    //         'debit' => $this->debit ? (float) $this->debit : null,
    //         'credit' => $this->credit ? (float) $this->credit : null,
    //         'description' => trim($this->description)
    //     ]);
    // }

    // /**
    //  * Handle a failed validation attempt.
    //  *
    //  * @param  \Illuminate\Contracts\Validation\Validator  $validator
    //  * @return void
    //  *
    //  * @throws \Illuminate\Http\Exceptions\HttpResponseException
    //  */
    // protected function failedValidation(Validator $validator)
    // {
    //     throw new HttpResponseException(
    //         response()->json([
    //             'success' => false,
    //             'message' => 'فشل التحقق من بيانات السند',
    //             'errors' => $validator->errors()->toArray(),
    //             'data' => $this->all()
    //         ], 422)
    //     );
    // }

    // /**
    //  * Validate with custom logic after the main validation.
    //  */
    // public function withValidator($validator)
    // {
    //     $validator->after(function ($validator) {
    //         // التحقق من أن أحد الحقلين (debit أو credit) مملوء
    //         if (empty($this->debit) && empty($this->credit)) {
    //             $validator->errors()->add('debit', 'يجب إدخال قيمة في المدين أو الدائن');
    //             $validator->errors()->add('credit', 'يجب إدخال قيمة في المدين أو الدائن');
    //         }
            
    //         // التحقق من أن الطالب لديه رصيد كافي في حالة credit
    //         if (!empty($this->credit)) {
    //             $studentBalance = $this->calculateStudentBalance($this->student_id);
                
    //             if ($studentBalance < $this->credit) {
    //                 $validator->errors()->add('credit', 'رصيد الطالب غير كافي. الرصيد الحالي: ' . $studentBalance . ' ر.س');
    //             }
    //         }
            
    //         // التحقق من عدم تكرار السند لنفس الطالب في نفس اليوم
    //         if ($this->date && $this->student_id) {
    //             $existingReceipt = \App\Models\ReceiptStudent::where('student_id', $this->student_id)
    //                 ->whereDate('date', $this->date)
    //                 ->where('description', $this->description)
    //                 ->first();
                    
    //             if ($existingReceipt) {
    //                 $validator->errors()->add('date', 'يوجد سند مماثل لنفس الطالب في نفس التاريخ');
    //             }
    //         }
    //     });
    // }

    // /**
    //  * Calculate student current balance.
    //  */
    // private function calculateStudentBalance($studentId)
    // {
    //     // حساب الرصيد الحالي للطالب
    //     $totalDebit = \App\Models\ReceiptStudent::where('student_id', $studentId)
    //         ->sum('debit');
            
    //     $totalCredit = \App\Models\ReceiptStudent::where('student_id', $studentId)
    //         ->sum('credit');
            
    //     return $totalDebit - $totalCredit;
    // }
}