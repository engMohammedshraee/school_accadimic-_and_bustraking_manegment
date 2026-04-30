<?php

namespace App\Http\Requests\FeesInvoice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreFeesInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // يمكنك تغيير هذا حسب نظام الصلاحيات
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'invoice_date' => [
                'required',
                'date',
                'date_format:Y-m-d',
                'before_or_equal:today' // يمكن إزالة هذا إذا كنت تريد تاريخ مستقبلي
            ],
            
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')->where(function ($query) {
                    // يمكنك إضافة شروط إضافية مثل: ->where('active', 1)
                })
            ],
            
            'grade_id' => [
                'required',
                'integer',
                Rule::exists('grades', 'id'),
                // التحقق أن الصف تابع للمرحلة الصحيحة
                Rule::exists('grades', 'id')->where(function ($query) {
                    $query->where('stage_id', $this->stage_id);
                })
            ],
            
            'stage_id' => [
                'required',
                'integer',
                Rule::exists('stages', 'id')
            ],
            
            'fees' => [
                'required',
                'array',
                'min:1',
                'max:20' // تحديد أقصى عدد للرسوم في نفس الوقت
            ],
            
            'fees.*.fee_id' => [
                'required',
                'integer',
                Rule::exists('fees', 'id')->where(function ($query) {
                    // التحقق أن الرسوم تتبع الصف الصحيح
                    $query->where('grade_id', $this->grade_id);
                })
            ],
            
            'fees.*.amount' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99', // حسب هيكل قاعدة البيانات
                'regex:/^\d+(\.\d{1,2})?$/' // تأكد من صيغة الرقم العشري
            ],
            
            'fees.*.description' => [
                'nullable',
                'string',
                'max:500'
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
            'invoice_date.required' => 'تاريخ الفاتورة مطلوب',
            'invoice_date.date' => 'تاريخ الفاتورة يجب أن يكون تاريخاً صالحاً',
            'invoice_date.date_format' => 'صيغة التاريخ يجب أن تكون YYYY-MM-DD',
            'invoice_date.before_or_equal' => 'تاريخ الفاتورة لا يمكن أن يكون في المستقبل',
            
            'student_id.required' => 'معرف الطالب مطلوب',
            'student_id.integer' => 'معرف الطالب يجب أن يكون رقماً',
            'student_id.exists' => 'الطالب غير موجود أو غير نشط',
            
            'grade_id.required' => 'معرف الصف مطلوب',
            'grade_id.integer' => 'معرف الصف يجب أن يكون رقماً',
            'grade_id.exists' => 'الصف غير موجود',
            
            'stage_id.required' => 'معرف المرحلة مطلوب',
            'stage_id.integer' => 'معرف المرحلة يجب أن يكون رقماً',
            'stage_id.exists' => 'المرحلة غير موجودة',
            
            'fees.required' => 'يجب إضافة على الأقل رسوم واحدة',
            'fees.array' => 'الرسوم يجب أن تكون مصفوفة',
            'fees.min' => 'يجب إضافة على الأقل رسوم واحدة',
            'fees.max' => 'لا يمكن إضافة أكثر من 20 رسوم في نفس الوقت',
            
            'fees.*.fee_id.required' => 'نوع الرسوم مطلوب',
            'fees.*.fee_id.integer' => 'نوع الرسوم يجب أن يكون رقماً',
            'fees.*.fee_id.exists' => 'نوع الرسوم غير موجود أو لا ينتمي للصف المحدد',
            
            'fees.*.amount.required' => 'مبلغ الرسوم مطلوب',
            'fees.*.amount.numeric' => 'المبلغ يجب أن يكون رقماً',
            'fees.*.amount.min' => 'المبلغ يجب أن يكون أكبر من أو يساوي صفر',
            'fees.*.amount.max' => 'المبلغ كبير جداً',
            'fees.*.amount.regex' => 'صيغة المبلغ غير صحيحة (يجب أن يكون به فرق عشري مثل 100.00)',
            
            'fees.*.description.string' => 'البيان يجب أن يكون نصاً',
            'fees.*.description.max' => 'البيان يجب ألا يتجاوز 500 حرف'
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
    //         'invoice_date' => 'تاريخ الفاتورة',
    //         'student_id' => 'الطالب',
    //         'grade_id' => 'الصف',
    //         'stage_id' => 'المرحلة',
    //         'fees' => 'الرسوم',
    //         'fees.*.fee_id' => 'نوع الرسوم',
    //         'fees.*.amount' => 'مبلغ الرسوم',
    //         'fees.*.description' => 'بيان الرسوم'
    //     ];
    // }

    /**
     * Prepare the data for validation.
     */
    // protected function prepareForValidation(): void
    // {
    //     // تحويل القيم إذا لزم الأمر
    //     $this->merge([
    //         'invoice_date' => $this->invoice_date ?: now()->format('Y-m-d'),
    //         'student_id' => (int) $this->student_id,
    //         'grade_id' => (int) $this->grade_id,
    //         'stage_id' => (int) $this->stage_id,
    //     ]);
        
    //     // تنظيف بيانات الرسوم
    //     if ($this->has('fees') && is_array($this->fees)) {
    //         $cleanedFees = [];
            
    //         foreach ($this->fees as $index => $fee) {
    //             if (empty($fee['fee_id']) || empty($fee['amount'])) {
    //                 continue; // تخطي الرسوم الفارغة
    //             }
                
    //             $cleanedFees[] = [
    //                 'fee_id' => (int) $fee['fee_id'],
    //                 'amount' => (float) $fee['amount'],
    //                 'description' => trim($fee['description'] ?? '')
    //             ];
    //         }
            
    //         $this->merge(['fees' => $cleanedFees]);
    //     }
    // }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    // protected function failedValidation(Validator $validator)
    // {
    //     throw new HttpResponseException(
    //         response()->json([
    //             'success' => false,
    //             'message' => 'فشل التحقق من البيانات',
    //             'errors' => $validator->errors()->toArray(),
    //             'data' => $this->all()
    //         ], 422)
    //     );
    // }

    /**
     * Validate with custom logic after the main validation.
     */
    // public function withValidator($validator)
    // {
    //     $validator->after(function ($validator) {
    //         // التحقق من أن الطالب ينتمي للصف والمرحلة المحددة
    //         if ($this->student_id && $this->grade_id && $this->stage_id) {
    //             $student = \App\Models\Student::find($this->student_id);
                
    //             if ($student) {
    //                 if ($student->grade_id != $this->grade_id) {
    //                     $validator->errors()->add(
    //                         'grade_id', 
    //                         'الطالب لا ينتمي للصف المحدد'
    //                     );
    //                 }
                    
    //                 if ($student->stage_id != $this->stage_id) {
    //                     $validator->errors()->add(
    //                         'stage_id', 
    //                         'الطالب لا ينتمي للمرحلة المحددة'
    //                     );
    //                 }
    //             }
    //         }
            
    //         // التحقق من عدم وجود تكرار في أنواع الرسوم
    //         if ($this->fees && count($this->fees) > 0) {
    //             $feeIds = array_column($this->fees, 'fee_id');
    //             $duplicates = array_diff_assoc($feeIds, array_unique($feeIds));
                
    //             if (!empty($duplicates)) {
    //                 $validator->errors()->add(
    //                     'fees', 
    //                     'لا يمكن إضافة نفس نوع الرسوم أكثر من مرة'
    //                 );
    //             }
                
    //             // التحقق من أن المبلغ لا يتجاوز الحد المسموح في الرسوم
    //             foreach ($this->fees as $index => $fee) {
    //                 if (!empty($fee['fee_id'])) {
    //                     $feeModel = \App\Models\Fee::find($fee['fee_id']);
                        
    //                     if ($feeModel && $fee['amount'] > $feeModel->amount * 2) {
    //                         $validator->errors()->add(
    //                             "fees.{$index}.amount",
    //                             "المبلغ ({$fee['amount']}) يتجاوز الحد المسموح ({$feeModel->amount})"
    //                         );
    //                     }
    //                 }
    //             }
    //         }
    //     });
    // }
}